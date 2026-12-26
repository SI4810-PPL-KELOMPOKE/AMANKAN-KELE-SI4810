<?php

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
