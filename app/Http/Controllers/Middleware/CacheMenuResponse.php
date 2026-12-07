<?php

namespace App\Http\Middleware;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class CacheMenuResponse
{
    /**
     * Cache full response halaman menu customer selama 30 detik.
     * Cocok untuk halaman menu yang dibuka berulang oleh banyak
     * customer berbeda meja dalam waktu singkat (jam makan siang dll),
     * tapi datanya tidak perlu real-time per detik.
     *
     * Catatan: skip cache untuk method selain GET, dan skip kalau
     * ada query string unik yang membuat halaman beda per request
     * (misal ?table=) supaya tidak salah serve menu meja lain.
     */
    public function handle(Request $request, \Closure $next)
    {
        if (!$request->isMethod('GET')) {
            return $next($request);
        }

        $cacheKey = 'response_cache:' . sha1($request->fullUrl());

        if (Cache::has($cacheKey)) {
            return response(Cache::get($cacheKey))
                ->header('X-Cache', 'HIT')
                ->header('Vary', 'Accept-Encoding');
        }

        $response = $next($request);

        // Hanya cache response sukses (200), jangan cache error/redirect
        if ($response->getStatusCode() === 200) {
            Cache::put($cacheKey, $response->getContent(), 30);
        }

        $response->header('X-Cache', 'MISS');
        $response->header('Vary', 'Accept-Encoding');

        return $response;
    }
}