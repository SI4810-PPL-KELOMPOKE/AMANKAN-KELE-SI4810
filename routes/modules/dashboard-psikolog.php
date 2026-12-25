<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Psikolog\DashboardPsikologController;

Route::prefix('psikolog')
    ->name('psikolog.')
    ->middleware('prevent.back')
    ->group(function () {
        Route::get('/dashboard', [DashboardPsikologController::class, 'index'])
            ->name('dashboard');

        Route::post('/permintaan/{id}/konfirmasi', [DashboardPsikologController::class, 'konfirmasiPermintaan'])
            ->name('permintaan.konfirmasi');

        Route::post('/catatan/simpan', [DashboardPsikologController::class, 'simpanCatatan'])
            ->name('catatan.simpan');

        Route::post('/materi/simpan', [DashboardPsikologController::class, 'simpanMateri'])
            ->name('materi.simpan');
    });
