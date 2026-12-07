<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\KomunitasPerempuanController;
use App\Http\Controllers\User\KomunitasController;

// Rute Komunitas Ruang Pengguna
Route::prefix('pengguna')->name('pengguna.')->group(function () {
    Route::get('/komunitas', [KomunitasController::class, 'index'])->name('komunitas.index');
    Route::get('/komunitas/ajukan', [KomunitasController::class, 'ajukanForm'])->name('komunitas.ajukan.semua');
    Route::get('/komunitas/saya', [KomunitasController::class, 'komunitasSaya'])->name('komunitas.saya');
    Route::delete('/komunitas/keanggotaan/{id_keanggotaan}/keluar', [KomunitasController::class, 'keluar'])->name('komunitas.keluar');
    Route::get('/komunitas/{id_komunitas}', [KomunitasController::class, 'show'])->name('komunitas.show');
    Route::get('/komunitas/{id_komunitas}/ajukan', [KomunitasController::class, 'ajukanForm'])->name('komunitas.ajukan');
    Route::post('/komunitas/{id_komunitas}/join', [KomunitasController::class, 'join'])->name('komunitas.join');
});

Route::prefix('admin')->name('admin')->group(function () {
    Route::get('/komunitas', [KomunitasPerempuanController::class, 'index'])->name('komunitas.index');
    Route::get('/komunitas/create', [KomunitasPerempuanController::class, 'create'])->name('komunitas.create');
    Route::post('/komunitas', [KomunitasPerempuanController::class, 'store'])->name('komunitas.store');
    Route::get('/komunitas/permintaan', [KomunitasPerempuanController::class, 'daftarPermintaan'])->name('komunitas.permintaan.semua');
    Route::patch('/komunitas/keanggotaan/{id_keanggotaan}/setujui', [KomunitasPerempuanController::class, 'statusAnggota'])->name('komunitas.setujuiAnggota');
    Route::patch('/komunitas/keanggotaan/{id_keanggotaan}/tolak', [KomunitasPerempuanController::class, 'tolakAnggota'])->name('komunitas.tolakAnggota');
    Route::get('/komunitas/{id_komunitas}', [KomunitasPerempuanController::class, 'show'])->name('komunitas.show');
    Route::get('/komunitas/{id_komunitas}/edit', [KomunitasPerempuanController::class, 'edit'])->name('komunitas.edit');
    Route::put('/komunitas/{id_komunitas}', [KomunitasPerempuanController::class, 'update'])->name('komunitas.update');
    Route::delete('/komunitas/{id_komunitas}', [KomunitasPerempuanController::class, 'destroy'])->name('komunitas.destroy');
    Route::get('/komunitas/{id_komunitas}/anggota', [KomunitasPerempuanController::class, 'anggota'])->name('komunitas.anggota');
    Route::get('/komunitas/{id_komunitas}/permintaan', [KomunitasPerempuanController::class, 'permintaanAnggota'])->name('komunitas.permintaan');
});
