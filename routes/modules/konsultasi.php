<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Pengguna\KonsultasiController;

/*
|--------------------------------------------------------------------------
| Module Routes: USR-02 Pendaftaran Konsultasi dan Pendampingan (Pengguna)
|--------------------------------------------------------------------------
| Setelah fitur login pengguna tersedia, tambahkan ->middleware('auth:pengguna')
| pada group di bawah ini.
*/

Route::prefix('konsultasi')->name('konsultasi.')->group(function () {
    Route::get('/', [KonsultasiController::class, 'index'])->name('index');
    Route::get('/psikolog/{id_psikolog}', [KonsultasiController::class, 'show'])->whereNumber('id_psikolog')->name('psikolog');
    Route::post('/ajukan', [KonsultasiController::class, 'store'])->name('store');
    Route::get('/saya', [KonsultasiController::class, 'saya'])->name('saya');
    Route::get('/saya/{id_permintaan}', [KonsultasiController::class, 'detail'])->whereNumber('id_permintaan')->name('detail');
    Route::patch('/saya/{id_permintaan}/batal', [KonsultasiController::class, 'batal'])->whereNumber('id_permintaan')->name('batal');
});
