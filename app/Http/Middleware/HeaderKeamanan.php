<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Menambahkan header keamanan standar ke setiap tanggapan.
 */
class HeaderKeamanan
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        // Mencegah halaman dibuka di dalam bingkai situs lain (clickjacking)
        $response->headers->set('X-Frame-Options', 'DENY');
        // Mencegah browser menebak jenis berkas
        $response->headers->set('X-Content-Type-Options', 'nosniff');
        // Tidak membocorkan alamat lengkap halaman ke situs lain
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
        // Mematikan fitur perangkat yang tidak dipakai
        $response->headers->set('Permissions-Policy', 'camera=(), microphone=(), geolocation=()');

        // Memaksa HTTPS di browser, hanya dikirim bila halaman memang diakses lewat HTTPS
        if ($request->isSecure()) {
            $response->headers->set('Strict-Transport-Security', 'max-age=15552000');
        }

        return $response;
    }
}
