<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class PaymentController extends Controller
{
    public function callback(Request $request)
    {
        $serverKey = config('midtrans.server_key');
        $data      = $request->all();

        // Validasi field wajib ADA sebelum dipakai.
        // Sebelumnya field-field ini diakses langsung tanpa isset(),
        // sehingga payload tidak lengkap (sengaja atau tidak) akan
        // memicu PHP warning/error mentah, bukan response JSON yang jelas.
        $required = ['order_id', 'status_code', 'gross_amount', 'transaction_status'];
        foreach ($required as $field) {
            if (!isset($data[$field])) {
                Log::warning('Midtrans callback payload tidak lengkap', $data);
                return response()->json(['message' => 'Payload tidak lengkap'], 400);
            }
        }

        $signatureKey = hash('sha512',
            $data['order_id']     .
            $data['status_code']  .
            $data['gross_amount'] .
            $serverKey
        );

        // hash_equals() membandingkan dalam waktu konstan, tidak peduli
        // di mana letak karakter yang berbeda. Perbandingan !== biasa
        // berhenti di karakter pertama yang tidak cocok, sehingga
        // response time bisa dipakai attacker untuk menebak signature
        // byte demi byte (timing attack).
        if (!hash_equals($signatureKey, $data['signature_key'] ?? '')) {
            Log::warning('Midtrans invalid signature', $data);
            return response()->json(['message' => 'Invalid signature'], 403);
        }

        $order = Order::where('order_number', $data['order_id'])->first();
        if (!$order) {
            return response()->json(['message' => 'Order not found'], 404);
        }

        $txStatus = $data['transaction_status'];

        // Cegah proses ulang kalau order sudah paid (webhook bisa
        // terkirim lebih dari sekali oleh Midtrans / retry mechanism)
        if ($order->payment_status === 'paid') {
            return response()->json(['message' => 'Already processed']);
        }

        if (in_array($txStatus, ['capture', 'settlement'])) {
            $order->update([
                'payment_status'         => 'paid',
                'payment_transaction_id' => $data['transaction_id'] ?? null,
                'paid_at'                => now(),
                'status'                 => 'confirmed',
            ]);

            \App\Events\PaymentConfirmed::dispatch($order->load('table'));

        } elseif (in_array($txStatus, ['cancel', 'deny', 'expire'])) {
            $order->update([
                'payment_status' => 'unpaid',
                'status'         => 'cancelled',
            ]);
        }

        return response()->json(['message' => 'OK']);
    }
}