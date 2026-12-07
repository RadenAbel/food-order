<?php

namespace App\Services;
 
use App\Models\Order;
use Midtrans\Config;
use Midtrans\Snap;
use Midtrans\Notification;
 
class MidtransService
{
    public function __construct()
    {
        Config::$serverKey      = config('midtrans.server_key');
        Config::$isProduction   = config('midtrans.is_production');
        Config::$isSanitized    = config('midtrans.is_sanitized');
        Config::$is3ds          = config('midtrans.is_3ds');
    }
 
    public function createSnapToken(Order $order): string
    {
        $params = [
            'transaction_details' => [
                'order_id'     => $order->order_number,
                'gross_amount' => (int) $order->total,
            ],
            'customer_details' => [
                'first_name' => $order->customer_name ?? 'Customer',
                'email'      => 'customer@foodorder.com',
            ],
            'item_details' => $order->items->map(function ($item) {
                return [
                    'id'       => $item->menu_item_id,
                    'price'    => (int) $item->price,
                    'quantity' => $item->quantity,
                    'name'     => $item->menuItem->name,
                ];
            })->toArray(),
            'enabled_payments' => $order->payment_method === 'qris'
                ? ['other_qris']
                : ['gopay', 'shopeepay', 'dana', 'ovo'],
        ];
 
        return Snap::getSnapToken($params);
    }
 
    public function handleCallback(array $data): ?Notification
    {
        try {
            $notification = new Notification();
 
            // Verifikasi signature key
            $signatureKey = hash('sha512',
                $data['order_id']      .
                $data['status_code']   .
                $data['gross_amount']  .
                config('midtrans.server_key')
            );
 
            if ($signatureKey !== $data['signature_key']) {
                return null;
            }
 
            return $notification;
        } catch (\Exception $e) {
            \Log::error('Midtrans callback error: ' . $e->getMessage());
            return null;
        }
    }
}