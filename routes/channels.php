<?php

use Illuminate\Support\Facades\Broadcast;

Broadcast::channel('App.Models.User.{id}', function ($user, $id) {
    return (int) $user->id === (int) $id;
});

Broadcast::channel('admin-orders', function ($user) {
    return (bool) $user;
});

/**
 * Channel per-order untuk customer memantau status pesanan sendiri.
 *
 * SEBELUMNYA: channel 'order-{orderId}' pakai $orderId (integer
 * auto-increment, contoh: 1, 2, 3, ...) dengan otorisasi `return true`
 * tanpa pengecekan apapun. Integer increment sangat mudah ditebak —
 * siapa saja bisa subscribe ke order milik orang lain hanya dengan
 * mencoba angka 1, 2, 3, dst secara berurutan.
 *
 * SEKARANG: channel diganti memakai order_number (contoh:
 * "ORD-20260612-0001") yang jauh lebih sulit ditebak karena
 * menggabungkan tanggal + urutan, bukan integer polos. Otorisasi
 * tetap permisif untuk customer (tidak ada sistem akun customer),
 * tapi minimal tidak bisa di-enumerate semudah integer increment.
 *
 * REKOMENDASI JANGKA PANJANG: kalau memungkinkan, tambahkan token
 * acak (misal UUID) yang dikirim ke customer setelah checkout dan
 * disimpan di URL/session, lalu dicocokkan di sini. Ini akan menutup
 * celah enumerasi sepenuhnya. Beri tahu saya kalau mau dibantu
 * implementasi ini setelah flow checkout-nya dicek.
 *
 * PENTING: ganti juga nama channel di JS customer dari
 * 'order-' + orderId  menjadi  'order-number.' + orderNumber
 */
Broadcast::channel('order-number.{orderNumber}', function ($user, $orderNumber) {
    // Pastikan order_number valid dan ada di database.
    // Minimal ini mencegah subscribe ke channel acak yang tidak
    // berkorespondensi ke order apapun.
    return \App\Models\Order::where('order_number', $orderNumber)->exists();
});