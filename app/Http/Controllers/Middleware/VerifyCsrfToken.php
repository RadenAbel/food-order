<?php

namespace App\Http\Middleware;

use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken as Middleware;

class VerifyCsrfToken extends Middleware
{
    /**
     * URI yang tidak perlu diverifikasi CSRF.
     *
     * @var array<int, string>
     */
    protected $except = [
        'payment/callback',        // callback dari sistem Anda
        'midtrans/notification',
        'api/orders/status-batch',
    ];
}