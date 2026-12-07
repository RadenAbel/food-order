<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class Table extends Model
{
    protected $fillable = ['name', 'number', 'capacity', 'status', 'qr_code'];
 
    public function orders()
    {
        return $this->hasMany(Order::class);
    }
 
    public function activeOrders()
    {
        return $this->hasMany(Order::class)
            ->whereNotIn('status', ['completed', 'cancelled']);
    }
 
    public function getMenuUrl(): string
    {
        return url('/menu?table=' . $this->number);
    }
 
    public function generateQrCode(): void
    {
        $url = $this->getMenuUrl();

        // Pastikan folder ada
        $dir = storage_path('app/public/qrcodes');
        if (!file_exists($dir)) {
            mkdir($dir, 0755, true);
        }

        $filename = 'table-' . $this->number . '.svg';
        $fullPath = $dir . '/' . $filename;

        \SimpleSoftwareIO\QrCode\Facades\QrCode::format('svg')
            ->size(300)
            ->errorCorrection('H')
            ->generate($url, $fullPath);

        $this->update(['qr_code' => 'qrcodes/' . $filename]);
    }
}
