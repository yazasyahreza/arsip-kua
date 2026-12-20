<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\GantiSandiPertamaController;
use Illuminate\Support\Facades\Route;

/*
| Hanya login, logout, dan ganti sandi pertama.
| Sengaja TIDAK ada: register (akun dibuat Kepala KUA), lupa sandi lewat email
| (sandi diatur ulang oleh Kepala KUA), dan verifikasi email.
| Ganti sandi rutin dilakukan di menu Profil (ProfilController).
*/

Route::middleware('guest')->group(function () {
    Route::get('login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('login', [AuthenticatedSessionController::class, 'store']);
});

Route::middleware('auth')->group(function () {
    Route::get('ganti-sandi', [GantiSandiPertamaController::class, 'show'])->name('sandi.paksa');
    Route::post('ganti-sandi', [GantiSandiPertamaController::class, 'update'])->name('sandi.paksa.simpan');

    Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');
});
