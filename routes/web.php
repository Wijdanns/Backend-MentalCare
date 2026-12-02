<?php

use App\Http\Controllers\BerkasController;
use App\Http\Controllers\KonsultasiController;
use App\Http\Controllers\SsoController;
use App\Http\Middleware\EnsureRole;
use Illuminate\Support\Facades\Route;

Route::get('/foto/psikolog/{file}', [BerkasController::class, 'fotoPsikolog'])->name('foto-psikolog');
Route::get('/foto/artikel/{file}', [BerkasController::class, 'fotoArtikel'])->name('foto-artikel');

Route::get('/bukti-pembayaran/{file}', [BerkasController::class, 'buktiPembayaran'])
    ->middleware('auth')
    ->name('bukti-pembayaran');

Route::middleware(['auth', EnsureRole::class . ':admin'])->group(function () {
    Route::get('/konsultasi/export', [KonsultasiController::class, 'exportExcel'])
        ->name('konsultasi.export');
});

Route::get('/sso/login', [SsoController::class, 'login'])
    ->middleware('throttle:10,1')
    ->name('sso.login');