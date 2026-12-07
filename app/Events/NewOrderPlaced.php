<?php

namespace App\Events;

use App\Models\Order;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Queue\SerializesModels;
use Illuminate\Foundation\Events\Dispatchable;

class NewOrderPlaced implements ShouldBroadcast
{
    use Dispatchable, SerializesModels;

    public function __construct(public Order $order) {}

    /**
     * PrivateChannel — hanya user yang lolos otorisasi di
     * routes/channels.php (channel('admin-orders', ...)) yang
     * bisa subscribe. Public Channel sebelumnya membocorkan data
     * pesanan (nama customer, total, metode bayar) ke siapa saja
     * yang tahu nama channel, tanpa perlu login sama sekali.
     */
    public function broadcastOn(): PrivateChannel
    {
        return new PrivateChannel('admin-orders');
    }

    public function broadcastAs(): string
    {
        return 'new-order';
    }

    public function broadcastWith(): array
    {
        return [
            'id'             => $this->order->id,
            'order_number'   => $this->order->order_number,
            'table'          => $this->order->table->name,
            'total'          => $this->order->total,
            'items_count'    => $this->order->items->count(),
            'customer'       => $this->order->customer_name,
            'payment_method' => $this->order->payment_method,
            'payment_status' => $this->order->payment_status,
            'created_at'     => $this->order->created_at->format('H:i'),
        ];
    }
}