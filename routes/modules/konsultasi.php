<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\User\KonsultasiController;

/*
|--------------------------------------------------------------------------
| Module Routes: Pendaftaran Konsultasi dan Pendampingan (USR-02 / KF-05)
|--------------------------------------------------------------------------
*/

Route::prefix('pengguna')->name('pengguna.')->middleware('prevent.back')->group(function () {
    Route::get('/konsultasi', [KonsultasiController::class, 'index'])->name('konsultasi.index');
    Route::get('/konsultasi/psikolog/{id_psikolog}', [KonsultasiController::class, 'show'])->whereNumber('id_psikolog')->name('konsultasi.psikolog');
    Route::post('/konsultasi/ajukan', [KonsultasiController::class, 'store'])->name('konsultasi.store');
    Route::get('/konsultasi/saya', [KonsultasiController::class, 'saya'])->name('konsultasi.saya');
    Route::get('/konsultasi/saya/{id_permintaan}', [KonsultasiController::class, 'detail'])->whereNumber('id_permintaan')->name('konsultasi.detail');
    Route::patch('/konsultasi/saya/{id_permintaan}/batal', [KonsultasiController::class, 'batal'])->whereNumber('id_permintaan')->name('konsultasi.batal');
});
