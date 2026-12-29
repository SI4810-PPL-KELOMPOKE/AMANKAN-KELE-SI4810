<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\User\TargetPribadiController;

Route::prefix('pengguna')->name('pengguna.')->group(function () {
    Route::get('/target', [TargetPribadiController::class, 'index'])->name('target.index');
    Route::get('/target/tambah', [TargetPribadiController::class, 'create'])->name('target.create');
    Route::post('/target', [TargetPribadiController::class, 'store'])->name('target.store');
    Route::get('/target/{id_target}/edit', [TargetPribadiController::class, 'edit'])->name('target.edit');
    Route::put('/target/{id_target}', [TargetPribadiController::class, 'update'])->name('target.update');
    Route::patch('/target/{id_target}/progres', [TargetPribadiController::class, 'updateProgres'])->name('target.progres');
    Route::delete('/target/{id_target}', [TargetPribadiController::class, 'destroy'])->name('target.destroy');
});
