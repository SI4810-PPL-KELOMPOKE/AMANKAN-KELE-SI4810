<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\ProgramController;
use App\Http\Controllers\User\PendaftaranProgramController;
use App\Http\Controllers\User\UlasanProgramController;

/*
|--------------------------------------------------------------------------
| Module Routes: Pengelolaan Program (Admin)
|--------------------------------------------------------------------------
*/

Route::prefix('admin')->name('admin.')->middleware('prevent.back')->group(function () {
    Route::get('/program', [ProgramController::class, 'index'])->name('program.index');
    Route::get('/program/create', [ProgramController::class, 'create'])->name('program.create');
    Route::post('/program', [ProgramController::class, 'store'])->name('program.store');
    Route::get('/program/{id}', [ProgramController::class, 'show'])->name('program.show');
    Route::get('/program/{id}/edit', [ProgramController::class, 'edit'])->name('program.edit');
    Route::put('/program/{id}', [ProgramController::class, 'update'])->name('program.update');
    Route::delete('/program/{id}', [ProgramController::class, 'destroy'])->name('program.destroy');
});

// Overview program
Route::get('/program-pemberdayaan',[PendaftaranProgramController::class, 'index'])->name('pengguna.program.index');

// Form pendaftaran
Route::get('/program-pemberdayaan/{id_program}/daftar',[PendaftaranProgramController::class, 'create'])->name('pengguna.program.create');

// Simpan pendaftaran
Route::post('/program-pemberdayaan/daftar',[PendaftaranProgramController::class, 'store'])->name('pengguna.program.store');

// Riwayat pendaftaran
Route::get('/program-pemberdayaan/riwayat', [PendaftaranProgramController::class, 'riwayat'])->name('pengguna.program.riwayat');

// Batalkan pendaftaran
Route::patch('/program-pemberdayaan/riwayat/{id_pendaftaran}/batalkan', [PendaftaranProgramController::class, 'batalkan'])->whereNumber('id_pendaftaran')
  ->name('pengguna.program.batalkan');

// Pemberian Ulasan Program (PBI 7.3 / AKES-30)
Route::middleware('prevent.back')->group(function () {
    Route::get('/program-pemberdayaan/ulasan', [UlasanProgramController::class, 'index'])
        ->name('pengguna.ulasan.index');

    Route::post('/program-pemberdayaan/ulasan', [UlasanProgramController::class, 'store'])
        ->name('pengguna.ulasan.store');
});