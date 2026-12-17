<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Psikolog\DashboardPsikologController;
use App\Http\Controllers\Psikolog\CatatanKonsultasiController;

Route::prefix('psikolog')
    ->name('psikolog.')
    ->group(function () {
        Route::get('/dashboard', [DashboardPsikologController::class, 'index'])
            ->name('dashboard');

        Route::post('/permintaan/{id}/konfirmasi', [DashboardPsikologController::class, 'konfirmasiPermintaan'])
            ->name('permintaan.konfirmasi');

        Route::post('/catatan/simpan', [DashboardPsikologController::class, 'simpanCatatan'])
            ->name('catatan.simpan');

        Route::post('/materi/simpan', [DashboardPsikologController::class, 'simpanMateri'])
            ->name('materi.simpan');

        // Pengelolaan Catatan Konsultasi Psikologis (UC-24)
        Route::middleware('prevent.back')->group(function () {
            Route::get('/catatan', [CatatanKonsultasiController::class, 'index'])
                ->name('catatan.index');
            Route::get('/catatan/tambah', [CatatanKonsultasiController::class, 'create'])
                ->name('catatan.create');
            Route::post('/catatan', [CatatanKonsultasiController::class, 'store'])
                ->name('catatan.store');
            Route::get('/catatan/{id_catatan}', [CatatanKonsultasiController::class, 'show'])
                ->whereNumber('id_catatan')->name('catatan.show');
            Route::get('/catatan/{id_catatan}/edit', [CatatanKonsultasiController::class, 'edit'])
                ->whereNumber('id_catatan')->name('catatan.edit');
            Route::put('/catatan/{id_catatan}', [CatatanKonsultasiController::class, 'update'])
                ->whereNumber('id_catatan')->name('catatan.update');
            Route::delete('/catatan/{id_catatan}', [CatatanKonsultasiController::class, 'destroy'])
                ->whereNumber('id_catatan')->name('catatan.destroy');
        });
    });
