<?php

use Illuminate\Support\Facades\Route;

Route::middleware('throttle:api')->group(function () {

    /**
     * Cek status order milik customer sendiri lewat order_number.
     * Tidak butuh auth karena customer tidak punya akun, tapi
     * order_number sudah cukup acak (tanggal + urutan) sehingga
     * tidak mudah ditebak/enumerate dibanding integer id polos.
     */
    Route::get('/orders/{orderNumber}/status', function ($orderNumber) {
        $order = \App\Models\Order::with('items')
            ->where('order_number', $orderNumber)
            ->first();

        if (!$order) {
            return response()->json(null, 404);
        }

        return response()->json([
            'id'             => $order->id,
            'order_number'   => $order->order_number,
            'status'         => $order->status,
            'payment_status' => $order->payment_status,
            'total'          => $order->total,
            'items_count'    => $order->items->count(),
            'items_summary'  => $order->items->count() . ' item',
            'created_at'     => $order->created_at,
        ]);
    })->middleware('throttle:30,1'); // batasi tambahan, cegah enumerasi order_number
});