<?php

use App\Http\Controllers\ArsipController;
use App\Http\Middleware\BidangMiddleware;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PenggunaController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\PublikController;
use Illuminate\Support\Facades\Route;

// Parameter {kategori} dan {arsip} dibatasi agar alamat yang salah langsung 404
Route::pattern('kategori', 'nikah|wakaf|masjid|majelis');
Route::pattern('arsip', '[0-9]+');

/*
|--------------------------------------------------------------------------
| Area publik (tanpa login, hanya melihat)
|--------------------------------------------------------------------------
| Langkah 6. Pencarian nikah dibatasi: nama lengkap, captcha, dan batas per IP
| (lihat PublikController). Daftar lembaga dibatasi 60 permintaan per menit.
*/
Route::controller(PublikController::class)->group(function () {
    Route::get('/', 'beranda')->name('beranda');
    Route::post('/cari-nikah', 'cariNikah')->name('publik.nikah');
    Route::get('/data/{jenis}', 'daftar')
        ->where('jenis', 'masjid|majelis|wakaf')
        ->middleware('throttle:60,1')
        ->name('publik.daftar');
});

/*
|--------------------------------------------------------------------------
| Area petugas (wajib login)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'akun.aktif', 'sandi.baru'])->prefix('petugas')->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    // Profil sendiri (nama, nomor HP, kata sandi)
    Route::get('/profil', [ProfilController::class, 'edit'])->name('profile.edit');
    Route::patch('/profil', [ProfilController::class, 'update'])->name('profile.update');
    Route::put('/profil/username', [ProfilController::class, 'ubahUsername'])->name('profil.username');
    Route::put('/profil/sandi', [ProfilController::class, 'ubahSandi'])->name('profil.sandi');

    // Langkah 4: pengelolaan akun (Kepala KUA dan admin kabupaten)
    Route::middleware('peran:kepala_kua,admin_kabupaten')
        ->prefix('pengguna')
        ->name('pengguna.')
        ->controller(PenggunaController::class)
        ->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/tambah', 'create')->name('create');
            Route::post('/', 'store')->name('store');
            Route::get('/{pengguna}/ubah', 'edit')->whereNumber('pengguna')->name('edit');
            Route::put('/{pengguna}', 'update')->whereNumber('pengguna')->name('update');
            Route::post('/{pengguna}/reset-sandi', 'resetSandi')->whereNumber('pengguna')->name('reset');
            Route::post('/{pengguna}/aktif', 'toggleAktif')->whereNumber('pengguna')->name('aktif');
        });

    // Langkah 5: arsip. Hanya petugas yang boleh menambah dan mengubah.
    // Petugas dibatasi pada bidang tugasnya, peran lain boleh melihat semua kategori.
    Route::prefix('arsip')->name('arsip.')->middleware(BidangMiddleware::class)->controller(ArsipController::class)->group(function () {
        Route::get('/', 'index')->name('index');

        Route::middleware('peran:petugas')->group(function () {
            Route::get('/tambah', 'pilih')->name('pilih');
            Route::get('/{kategori}/tambah', 'create')->name('create');
            Route::post('/{kategori}', 'store')->name('store');
            Route::get('/{kategori}/{arsip}/ubah', 'edit')->name('edit');
            Route::put('/{kategori}/{arsip}', 'update')->name('update');
            Route::delete('/{kategori}/{arsip}', 'destroy')->name('destroy');
        });

        Route::get('/{kategori}/{arsip}', 'show')->name('show');
    });
});

require __DIR__ . '/auth.php';
