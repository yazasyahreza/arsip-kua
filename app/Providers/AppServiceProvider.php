<?php

namespace App\Providers;

use App\Http\Middleware\HeaderKeamanan;
use App\Http\Middleware\PastikanAkunAktif;
use App\Http\Middleware\PeranMiddleware;
use App\Http\Middleware\WajibGantiSandi;
use App\Models\LogAktivitas;
use Illuminate\Auth\Events\Login;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Nama pendek middleware yang dipakai di routes/web.php
        Route::aliasMiddleware('peran', PeranMiddleware::class);
        Route::aliasMiddleware('akun.aktif', PastikanAkunAktif::class);
        Route::aliasMiddleware('sandi.baru', WajibGantiSandi::class);

        // Header keamanan untuk seluruh halaman web
        Route::pushMiddlewareToGroup('web', HeaderKeamanan::class);

        // Aturan kata sandi: minimal 8 karakter, ada huruf dan angka
        Password::defaults(fn () => Password::min(8)->letters()->numbers());

        // Setiap login berhasil: catat waktu login terakhir dan masukkan ke log aktivitas
        Event::listen(Login::class, function (Login $event) {
            $user = $event->user;
            $user->forceFill(['terakhir_login' => now()])->saveQuietly();
            LogAktivitas::catat('login', 'users', $user->id);
        });
    }
}
