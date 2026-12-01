<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\VerifikasiLaporanController;
use App\Http\Controllers\Admin\PertanyaanLaporanController;

// route khusus admin untuk verifikasi laporan & pengaturan pertanyaan formulir
Route::prefix('admin')->name('admin.')->group(function () {

    // 1. Bagian Verifikasi & Penanganan Laporan (A01, A23, A24)
    Route::get('/laporan', [VerifikasiLaporanController::class, 'index'])->name('laporan.index');
    Route::get('/laporan/{id}', [VerifikasiLaporanController::class, 'show'])->whereNumber('id')->name('laporan.show');
    Route::put('/laporan/{id}/status', [VerifikasiLaporanController::class, 'updateStatus'])->whereNumber('id')->name('laporan.updateStatus');
    Route::get('/laporan/{id}/histori', [VerifikasiLaporanController::class, 'histori'])->whereNumber('id')->name('laporan.histori');

    // 2. Bagian Pengelolaan Pertanyaan Formulir (A02, A03)
    Route::get('/pertanyaan-laporan', [PertanyaanLaporanController::class, 'index'])->name('pertanyaan.index');
    Route::get('/pertanyaan-laporan/create', [PertanyaanLaporanController::class, 'create'])->name('pertanyaan.create');
    Route::post('/pertanyaan-laporan', [PertanyaanLaporanController::class, 'store'])->name('pertanyaan.store');
    Route::get('/pertanyaan-laporan/{id}/edit', [PertanyaanLaporanController::class, 'edit'])->whereNumber('id')->name('pertanyaan.edit');
    Route::put('/pertanyaan-laporan/{id}', [PertanyaanLaporanController::class, 'update'])->whereNumber('id')->name('pertanyaan.update');
    Route::delete('/pertanyaan-laporan/{id}', [PertanyaanLaporanController::class, 'destroy'])->whereNumber('id')->name('pertanyaan.destroy');
    Route::patch('/pertanyaan-laporan/{id}/toggle', [PertanyaanLaporanController::class, 'toggleStatus'])->whereNumber('id')->name('pertanyaan.toggle');
});
