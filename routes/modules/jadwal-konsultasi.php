<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\JadwalKonsultasiController;

/*
|--------------------------------------------------------------------------
| Module Routes: Pengelolaan Jadwal Konsultasi (Admin) — UC-19 / KF-19
|--------------------------------------------------------------------------
*/

Route::prefix('admin')->name('admin.')->middleware(['auth:admin', 'prevent.back'])->group(function () {
    Route::get('/jadwal-konsultasi', [JadwalKonsultasiController::class, 'index'])->name('jadwal.index');
    Route::get('/jadwal-konsultasi/create', [JadwalKonsultasiController::class, 'create'])->name('jadwal.create');
    Route::post('/jadwal-konsultasi', [JadwalKonsultasiController::class, 'store'])->name('jadwal.store');
    Route::get('/jadwal-konsultasi/{id_jadwal}/edit', [JadwalKonsultasiController::class, 'edit'])->whereNumber('id_jadwal')->name('jadwal.edit');
    Route::put('/jadwal-konsultasi/{id_jadwal}', [JadwalKonsultasiController::class, 'update'])->whereNumber('id_jadwal')->name('jadwal.update');
    Route::delete('/jadwal-konsultasi/{id_jadwal}', [JadwalKonsultasiController::class, 'destroy'])->whereNumber('id_jadwal')->name('jadwal.destroy');
});
