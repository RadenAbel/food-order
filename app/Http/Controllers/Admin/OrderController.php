<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use Barryvdh\DomPDF\Facade\Pdf;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $orders = Order::with(['table', 'items.menuItem'])
            ->when($request->status, fn($q, $s) => $q->where('status', $s))
            ->when($request->date,   fn($q, $d) => $q->whereDate('created_at', $d))
            ->orderByDesc('created_at')
            ->paginate(20);

        $stats = [
            'pending'    => Order::where('status', 'pending')->count(),
            'processing' => Order::whereIn('status', ['confirmed', 'processing'])->count(),
            'ready'      => Order::where('status', 'ready')->count(),
            'today_revenue' => Order::whereDate('created_at', today())
                                    ->where('payment_status', 'paid')
                                    ->sum('total'),
        ];

        return view('admin.orders.index', compact('orders', 'stats'));
    }

    public function show(Order $order)
    {
        $order->load(['items.menuItem', 'table']);
        return view('admin.orders.show', compact('order'));
    }

    public function updateStatus(Order $order, Request $request)
    {
        $request->validate(['status' => 'required|in:confirmed,processing,ready,served,completed,cancelled']);

        $order->update(['status' => $request->status]);

        \App\Events\OrderStatusUpdated::dispatch($order);

        return response()->json(['success' => true, 'status_label' => $order->status_label]);
    }

    public function print(Order $order)
    {
        $order->load(['items.menuItem', 'table']);
        $pdf = Pdf::loadView('admin.orders.receipt', compact('order'))
                  ->setPaper([0, 0, 226.77, 500], 'portrait');

        return $pdf->stream("struk-{$order->order_number}.pdf");
    }

    public function confirmPayment(Order $order)
    {
        // Konfirmasi manual hanya untuk pembayaran kasir.
        // Catatan: pastikan route ini hanya bisa diakses role kasir/admin
        // lewat middleware di routes — endpoint ini mengubah status
        // pembayaran jadi 'paid' secara langsung tanpa verifikasi gateway.
        abort_unless($order->payment_method === 'cash', 403);

        // Cegah konfirmasi ganda — kalau sudah paid, jangan dispatch event lagi
        if ($order->payment_status === 'paid') {
            return response()->json(['success' => false, 'message' => 'Pesanan ini sudah dikonfirmasi sebelumnya.'], 409);
        }

        $order->update([
            'payment_status' => 'paid',
            'paid_at'        => now(),
            'status'         => 'confirmed',
        ]);

        \App\Events\PaymentConfirmed::dispatch($order);

        return response()->json(['success' => true]);
    }
}