<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Selama akun masih memakai kata sandi sementara,
 * semua halaman petugas dialihkan ke halaman ganti sandi.
 */
class WajibGantiSandi
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user && $user->harus_ganti_sandi
            && ! $request->routeIs('sandi.paksa', 'sandi.paksa.simpan', 'logout')) {
            return redirect()->route('sandi.paksa');
        }

        return $next($request);
    }
}
