<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\ArtikelController;

/*
|--------------------------------------------------------------------------
| Module Routes: Pengelolaan Artikel Edukasi (Admin & Pembaca)
|--------------------------------------------------------------------------
*/

Route::prefix('admin')->name('admin.')->middleware(['auth:admin', 'prevent.back'])->group(function () {
    Route::get('/artikel', [ArtikelController::class, 'index'])->name('artikel.index');
    Route::get('/artikel/create', [ArtikelController::class, 'create'])->name('artikel.create');
    Route::post('/artikel', [ArtikelController::class, 'store'])->name('artikel.store');
    Route::get('/artikel/{id}/edit', [ArtikelController::class, 'edit'])->name('artikel.edit');
    Route::put('/artikel/{id}', [ArtikelController::class, 'update'])->name('artikel.update');
    Route::post('/artikel/{id}/archive', [ArtikelController::class, 'archive'])->name('artikel.archive');
    Route::delete('/artikel/{id}', [ArtikelController::class, 'destroy'])->name('artikel.destroy');
    Route::get('/artikel/{id}', [ArtikelController::class, 'show'])->name('artikel.show');
});

// Rute Katalog & Pembaca Artikel Edukasi (Publik / Pengguna)
Route::get('/edukasi', [ArtikelController::class, 'publicIndex'])->name('edukasi.index');
Route::get('/edukasi/{id}', [ArtikelController::class, 'show'])->name('edukasi.show');

