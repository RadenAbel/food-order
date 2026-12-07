<?php

namespace App\Events;

use App\Models\Order;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Queue\SerializesModels;
use Illuminate\Foundation\Events\Dispatchable;

class PaymentConfirmed implements ShouldBroadcast
{
    use Dispatchable, SerializesModels;

    public function __construct(public Order $order) {}

    public function broadcastOn(): PrivateChannel
    {
        return new PrivateChannel('admin-orders');
    }

    public function broadcastAs(): string
    {
        return 'payment-confirmed';
    }

    public function broadcastWith(): array
    {
        return [
            'id'             => $this->order->id,
            'order_number'   => $this->order->order_number,
            'table'          => $this->order->table->name,
            'total'          => $this->order->total,
            'payment_method' => $this->order->payment_method,
        ];
    }
}