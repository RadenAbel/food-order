<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'order_number', 'table_id', 'customer_name', 'notes',
        'status', 'subtotal', 'tax', 'total',
        'payment_method', 'payment_status', 'payment_token',
        'payment_transaction_id', 'paid_at'
    ];
 
    protected $casts = ['paid_at' => 'datetime'];
 
    public function table()
    {
        return $this->belongsTo(Table::class);
    }
 
    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }
 
    public function isPaid(): bool
    {
        return $this->payment_status === 'paid';
    }
 
    public function canBeCancelled(): bool
    {
        return in_array($this->status, ['pending', 'confirmed']);
    }
 
    // Generate nomor order unik: ORD-20240101-0001
    public static function generateOrderNumber(): string
    {
        $date = now()->format('Ymd');
        $last = static::where('order_number', 'like', "ORD-{$date}-%")
                      ->lockForUpdate()
                      ->count();
        return sprintf('ORD-%s-%04d', $date, $last + 1);
    }
 
    public function getStatusLabelAttribute(): string
    {
        return match($this->status) {
            'pending'     => 'Menunggu Konfirmasi',
            'confirmed'   => 'Dikonfirmasi',
            'processing'  => 'Sedang Diproses',
            'ready'       => 'Siap Disajikan',
            'served'      => 'Sudah Disajikan',
            'completed'   => 'Selesai',
            'cancelled'   => 'Dibatalkan',
            default       => $this->status,
        };
    }
 
    public function getStatusColorAttribute(): string
    {
        return match($this->status) {
            'pending'    => 'orange',
            'confirmed'  => 'blue',
            'processing' => 'yellow',
            'ready'      => 'teal',
            'served'     => 'green',
            'completed'  => 'gray',
            'cancelled'  => 'red',
            default      => 'gray',
        };
    }
}
