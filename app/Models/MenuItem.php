<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class MenuItem extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'category_id', 'name', 'description', 'price',
        'image', 'is_available', 'is_featured', 'stock', 'sort_order'
    ];

    protected $casts = ['price' => 'float'];

    /**
     * withTrashed() harus dipanggil di awal sebelum newQueryWithoutScopes()
     * karena withTrashed() adalah method dari SoftDeletes trait,
     * bukan dari Builder biasa.
     */
    public function resolveRouteBinding($value, $field = null)
    {
        return $this->withTrashed()
            ->withoutGlobalScopes()
            ->where($field ?? $this->getRouteKeyName(), $value)
            ->firstOrFail();
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function getFormattedPriceAttribute(): string
    {
        return 'Rp ' . number_format($this->price, 0, ',', '.');
    }

    public function orderItems()
    {
        return $this->hasMany(\App\Models\OrderItem::class);
    }

    public function decrementStock(int $qty): void
    {
        if ($this->stock !== null) {
            // lockForUpdate() mengunci row ini di database sampai transaksi
            // selesai (commit/rollback). Request lain yang juga mencoba
            // lockForUpdate() pada row yang sama akan ANTRI (blocking),
            // bukan langsung baca nilai stok lama. Ini mencegah 2 request
            // bersamaan sama-sama membaca stok sisa 1, lalu sama-sama
            // lolos validasi dan checkout — padahal stoknya cuma cukup
            // untuk salah satu.
            //
            // Method ini WAJIB dipanggil di dalam DB::transaction(),
            // kalau tidak, lock akan langsung lepas setelah query ini
            // selesai dan tidak melindungi apa-apa.
            $fresh = static::lockForUpdate()->find($this->id);

            if ($fresh->stock < $qty) {
                throw new \Exception("Stok '{$fresh->name}' tidak cukup. Sisa: {$fresh->stock}");
            }

            $newStock = max(0, $fresh->stock - $qty);
            $fresh->update([
                'stock'        => $newStock,
                'is_available' => $newStock > 0 ? $fresh->is_available : false,
            ]);

            // Sinkronkan instance saat ini juga, supaya kode pemanggil
            // yang masih pegang $this->stock (misal untuk response JSON)
            // tidak melihat nilai basi.
            $this->stock = $newStock;
            $this->is_available = $fresh->is_available;

            \Illuminate\Support\Facades\Cache::forget('menu_categories_active');
        }
    }
}