<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/** Petugas hanya boleh membuka alamat arsip dengan {kategori} sesuai bidang tugasnya. */
class BidangMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $kategori = (string) $request->route('kategori');

        if ($kategori !== '' && ! $request->user()->bolehKategori($kategori)) {
            abort(403, 'Arsip ini di luar bidang tugas Anda.');
        }

        return $next($request);
    }
}
