<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\User\JurnalController;

Route::prefix('pengguna')->name('pengguna.')->group(function () {
    Route::get('/jurnal', [JurnalController::class, 'index'])->name('jurnal.index');
    Route::get('/jurnal/tambah', [JurnalController::class, 'create'])->name('jurnal.create');
    Route::post('/jurnal', [JurnalController::class, 'store'])->name('jurnal.store');
    Route::get('/jurnal/{id_diary}', [JurnalController::class, 'show'])->name('jurnal.show');
    Route::get('/jurnal/{id_diary}/edit', [JurnalController::class, 'edit'])->name('jurnal.edit');
    Route::put('/jurnal/{id_diary}', [JurnalController::class, 'update'])->name('jurnal.update');
    Route::delete('/jurnal/{id_diary}', [JurnalController::class, 'destroy'])->name('jurnal.destroy');
});
