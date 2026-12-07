<?php

namespace App\Http\Controllers;

use App\Models\{Order, MenuItem};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\URL;

class OrderController extends Controller
{
    public function store(Request $request)
    {
        $validator = \Validator::make($request->all(), [
            'table_id'             => 'required|exists:tables,id',
            'customer_name'        => 'nullable|string|max:100',
            'notes'                => 'nullable|string|max:500',
            'payment_method'       => 'required|in:cash,ewallet,qris',
            'items'                => 'required|array|min:1',
            'items.*.menu_item_id' => 'required|exists:menu_items,id',
            'items.*.quantity'     => 'required|integer|min:1|max:100',
            'items.*.notes'        => 'nullable|string|max:200',
        ], [
            'items.*.quantity.max' => 'Batas maksimal pemesanan 1 menu adalah 100 porsi.',
            'items.*.quantity.min' => 'Jumlah pesanan minimal 1 porsi.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first(),
            ], 422);
        }

        try {
            $order = DB::transaction(function () use ($request) {
                $subtotal = 0;
                $itemsData = [];

                foreach ($request->items as $item) {
                    $menuItem = MenuItem::findOrFail($item['menu_item_id']);

                    if (!$menuItem->is_available) {
                        throw new \Exception("Menu '{$menuItem->name}' sudah tidak tersedia. Silakan refresh halaman.");
                    }

                    // Catatan: pengecekan stok di sini HANYA fast-fail untuk
                    // kasus yang sudah jelas dari awal (misal stok memang 0
                    // saat dibaca). Ini BUKAN validasi final — nilai $menuItem
                    // bisa basi kalau ada request lain yang checkout di waktu
                    // yang hampir sama. Validasi yang sebenarnya menentukan
                    // (dan anti race condition) terjadi di decrementStock()
                    // di bawah, yang mengunci row sebelum membaca ulang &
                    // mengurangi stok.
                    if ($menuItem->stock !== null && $menuItem->stock < $item['quantity']) {
                        throw new \Exception("Stok '{$menuItem->name}' tidak cukup. Sisa: {$menuItem->stock}");
                    }

                    $lineTotal = $menuItem->price * $item['quantity'];
                    $subtotal += $lineTotal;

                    $itemsData[] = [
                        'menu_item_id' => $menuItem->id,
                        'quantity'     => $item['quantity'],
                        'price'        => $menuItem->price,
                        'subtotal'     => $lineTotal,
                        'notes'        => $item['notes'] ?? null,
                    ];

                    // decrementStock() akan throw Exception kalau, setelah
                    // mengunci row, ternyata stok riil tidak cukup (misal
                    // habis diambil request lain barusan). Exception ini
                    // otomatis membatalkan seluruh transaksi DB::transaction()
                    // di bawah — order tidak akan tersimpan separuh jalan.
                    $menuItem->decrementStock($item['quantity']);
                }

                $tax   = $request->payment_method === 'cash' ? 0 : $subtotal * 0.10;
                $total = $subtotal + $tax;

                $order = Order::create([
                    'order_number'   => Order::generateOrderNumber(),
                    'table_id'       => $request->table_id,
                    'customer_name'  => $request->customer_name,
                    'notes'          => $request->notes,
                    'subtotal'       => $subtotal,
                    'tax'            => $tax,
                    'total'          => $total,
                    'payment_method' => $request->payment_method,
                    'payment_status' => 'unpaid',
                    'status'         => 'pending',
                ]);

                $order->items()->createMany($itemsData);

                return $order;
            });
        } catch (\Exception $e) {
            // Tangkap SEMUA exception dari proses di atas (stok habis,
            // menu tidak tersedia, dll) dan balas sebagai JSON yang rapi.
            // Tanpa try-catch ini, exception akan lolos ke Laravel error
            // handler global dan balas dengan HALAMAN HTML — yang gagal
            // di-parse oleh res.json() di frontend (muncul sebagai error
            // "Unexpected token '<'... is not valid JSON").
            //
            // 409 Conflict dipakai (bukan 422) karena ini bukan input
            // yang salah dari awal, tapi KONDISI yang berubah saat
            // diproses (race condition stok) — lebih semantik dan
            // memudahkan frontend membedakan dari error validasi biasa.
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 409);
        }

        \App\Events\NewOrderPlaced::dispatch($order);

        // Generate signed URL yang valid 24 jam. Tanpa signature yang
        // benar, middleware 'signed' di route akan menolak akses
        // (403). Ini mencegah siapa saja yang sekadar tahu/menebak
        // order_number untuk melihat data order milik customer lain
        // (nama, isi pesanan, total) — sebelumnya halaman ini bisa
        // diakses bebas oleh siapa pun yang tahu URL-nya.
        $successUrl = URL::temporarySignedRoute(
            'order.success',
            now()->addHours(24),
            ['orderNumber' => $order->order_number]
        );

        if (in_array($request->payment_method, ['ewallet', 'qris'])) {
            try {
                $snapToken = app(\App\Services\MidtransService::class)->createSnapToken($order);
                $order->update(['payment_token' => $snapToken]);

                return response()->json([
                    'success'    => true,
                    'snap_token' => $snapToken,
                    'order_id'   => $order->id,
                    'client_key' => config('midtrans.client_key'),
                    'redirect'   => $successUrl, // dipakai JS setelah snap.pay sukses
                ]);
            } catch (\Exception $e) {
                return response()->json([
                    'success' => false,
                    'message' => 'Gagal menghubungi payment gateway: ' . $e->getMessage(),
                ], 500);
            }
        }

        return response()->json([
            'success'      => true,
            'order_number' => $order->order_number,
            'redirect'     => $successUrl,
        ]);
    }

    public function success($orderNumber)
    {
        // Middleware 'signed' di route sudah memvalidasi signature
        // sebelum method ini dipanggil. Kalau signature tidak valid
        // atau expired, request ditolak otomatis (403) sebelum
        // sampai ke sini.
        $order = Order::with(['items.menuItem', 'table'])
                      ->where('order_number', $orderNumber)
                      ->firstOrFail();

        return view('customer.order-success', compact('order'));
    }
}