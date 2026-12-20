<?php

use App\Http\Controllers\Api\ArsipApiController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\MonitoringController;
use App\Http\Middleware\ApiAkunAktif;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API untuk aplikasi Android (monitoring Kepala KUA)
|--------------------------------------------------------------------------
| Alamat dasar: /api. Hanya Kepala KUA dan admin kabupaten yang boleh memakai.
| Semua alamat selain /login memerlukan token (Authorization: Bearer ...).
*/
Route::post('/login', [AuthController::class, 'login']);

Route::middleware(['auth:sanctum', ApiAkunAktif::class, 'peran:kepala_kua,admin_kabupaten', 'throttle:120,1'])
    ->group(function () {
        Route::post('/logout', [AuthController::class, 'logout']);
        Route::get('/saya', [AuthController::class, 'saya']);

        Route::get('/ringkasan', [MonitoringController::class, 'ringkasan']);
        Route::get('/rekap-desa', [MonitoringController::class, 'rekapDesa']);

        Route::get('/arsip', [ArsipApiController::class, 'index']);
        Route::get('/arsip/{arsip}', [ArsipApiController::class, 'show'])->whereNumber('arsip');
    });
