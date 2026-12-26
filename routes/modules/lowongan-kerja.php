<?php

use App\Http\Controllers\Admin\LowonganKerjaController as AdminLowonganKerjaController;
use App\Http\Controllers\User\LowonganKerjaController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Module Routes: Pendaftaran Lowongan Pekerjaan (USR-09)
|--------------------------------------------------------------------------
*/

Route::middleware('prevent.back')->group(function () {
    Route::get('/lowongan-kerja', [LowonganKerjaController::class, 'index'])
        ->name('lowongan.index');

    Route::get('/lowongan-kerja/lamaran-saya', [LowonganKerjaController::class, 'lamaranSaya'])
        ->name('lowongan.lamaran.index');

    Route::post('/lowongan-kerja/lamaran-saya/{id_lamaran}/ganti-cv', [LowonganKerjaController::class, 'gantiCv'])
        ->whereNumber('id_lamaran')
        ->name('lowongan.lamaran.gantiCv');

    Route::get('/lowongan-kerja/lamaran-saya/{id_lamaran}/cv', [LowonganKerjaController::class, 'unduhCv'])
        ->whereNumber('id_lamaran')
        ->name('lowongan.lamaran.cv');

    Route::get('/lowongan-kerja/{id}', [LowonganKerjaController::class, 'show'])
        ->whereNumber('id')
        ->name('lowongan.show');

    Route::post('/lowongan-kerja/{id}/lamar', [LowonganKerjaController::class, 'lamar'])
        ->whereNumber('id')
        ->name('lowongan.lamar');
});

/*
|--------------------------------------------------------------------------
| Module Routes: Pengelolaan Lowongan Kerja Ramah Perempuan (ADM-10)
|--------------------------------------------------------------------------
*/

Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth:admin', 'prevent.back'])
    ->group(function () {
        Route::get('/lowongan', [AdminLowonganKerjaController::class, 'index'])
            ->name('lowongan.index');

        Route::get('/lowongan/kategori', [AdminLowonganKerjaController::class, 'kategori'])
            ->name('lowongan.kategori');

        Route::post('/lowongan/kategori', [AdminLowonganKerjaController::class, 'storeKategori'])
            ->name('lowongan.kategori.store');

        Route::put('/lowongan/kategori/{slug}', [AdminLowonganKerjaController::class, 'updateKategori'])
            ->name('lowongan.kategori.update');

        Route::delete('/lowongan/kategori/{slug}', [AdminLowonganKerjaController::class, 'destroyKategori'])
            ->name('lowongan.kategori.destroy');

        Route::get('/lowongan/pelamar', [AdminLowonganKerjaController::class, 'pelamar'])
            ->name('lowongan.pelamar.semua');

        Route::get('/lowongan/create', [AdminLowonganKerjaController::class, 'create'])
            ->name('lowongan.create');

        Route::post('/lowongan', [AdminLowonganKerjaController::class, 'store'])
            ->name('lowongan.store');

        Route::get('/lowongan/{id}', [AdminLowonganKerjaController::class, 'show'])
            ->whereNumber('id')
            ->name('lowongan.show');

        Route::get('/lowongan/{id}/edit', [AdminLowonganKerjaController::class, 'edit'])
            ->whereNumber('id')
            ->name('lowongan.edit');

        Route::put('/lowongan/{id}', [AdminLowonganKerjaController::class, 'update'])
            ->whereNumber('id')
            ->name('lowongan.update');

        Route::post('/lowongan/{id}/publikasikan', [AdminLowonganKerjaController::class, 'publish'])
            ->whereNumber('id')
            ->name('lowongan.publish');

        Route::post('/lowongan/{id}/tutup', [AdminLowonganKerjaController::class, 'close'])
            ->whereNumber('id')
            ->name('lowongan.close');

        Route::get('/lowongan/{id}/hapus', [AdminLowonganKerjaController::class, 'confirmDelete'])
            ->whereNumber('id')
            ->name('lowongan.confirmDelete');

        Route::delete('/lowongan/{id}', [AdminLowonganKerjaController::class, 'destroy'])
            ->whereNumber('id')
            ->name('lowongan.destroy');

        Route::get('/lowongan/{id}/pelamar', [AdminLowonganKerjaController::class, 'pelamar'])
            ->whereNumber('id')
            ->name('lowongan.pelamar');

        Route::patch('/lowongan/lamaran/{id_lamaran}/status', [AdminLowonganKerjaController::class, 'updateStatusLamaran'])
            ->whereNumber('id_lamaran')
            ->name('lowongan.updateStatusLamaran');

        Route::get('/lowongan/lamaran/{id_lamaran}/cv', [AdminLowonganKerjaController::class, 'lihatCv'])
            ->whereNumber('id_lamaran')
            ->name('lowongan.lihatCv');
    });