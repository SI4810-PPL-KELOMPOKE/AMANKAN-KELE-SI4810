<?php

use App\Http\Controllers\Admin\JenisBantuanDaruratController;
use App\Http\Controllers\Admin\LayananBantuanController;
use App\Http\Controllers\User\InformasiLayananController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Modul Pengelolaan Informasi Layanan Bantuan (ADM-03)
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->middleware(['auth:admin', 'prevent.back'])->group(function () {
    Route::resource('jenis-bantuan-darurat', JenisBantuanDaruratController::class)
        ->parameters(['jenis-bantuan-darurat' => 'jenis'])->except('show');

    Route::get('/layanan', [LayananBantuanController::class, 'index'])
        ->name('layanan.index');
    Route::get('/layanan/create', [LayananBantuanController::class, 'create'])
        ->name('layanan.create');
    Route::post('/layanan', [LayananBantuanController::class, 'store'])
        ->name('layanan.store');
    Route::get('/layanan/{id}/edit', [LayananBantuanController::class, 'edit'])
        ->whereNumber('id')
        ->name('layanan.edit');
    Route::put('/layanan/{id}', [LayananBantuanController::class, 'update'])
        ->whereNumber('id')
        ->name('layanan.update');
    Route::patch('/layanan/{id}/arsip', [LayananBantuanController::class, 'toggleArchive'])
        ->whereNumber('id')
        ->name('layanan.toggleArchive');
});

Route::middleware(['auth:web', 'prevent.back'])->prefix('pengguna')->name('pengguna.layanan.')->group(function () {
    Route::get('layanan-bantuan', [InformasiLayananController::class, 'index'])->name('index');
    Route::get('layanan-bantuan/{id}', [InformasiLayananController::class, 'show'])->whereNumber('id')->name('show');
    Route::get('kontak-darurat', [InformasiLayananController::class, 'darurat'])->name('darurat');
});
