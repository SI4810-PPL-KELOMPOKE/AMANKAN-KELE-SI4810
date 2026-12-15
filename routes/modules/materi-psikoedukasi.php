<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Psikolog\MateriPsikoedukasiController;

/*
|--------------------------------------------------------------------------
| Module Routes: Pengelolaan Materi Psikoedukasi (Psikolog — P08..P11)
|--------------------------------------------------------------------------
*/

Route::prefix('psikolog')
    ->name('psikolog.')
    ->middleware('prevent.back')
    ->group(function () {
        Route::get('/materi', [MateriPsikoedukasiController::class, 'index'])->name('materi.index');
        Route::get('/materi/create', [MateriPsikoedukasiController::class, 'create'])->name('materi.create');
        Route::post('/materi', [MateriPsikoedukasiController::class, 'store'])->name('materi.store');
        Route::get('/materi/{id}/edit', [MateriPsikoedukasiController::class, 'edit'])->name('materi.edit');
        Route::put('/materi/{id}', [MateriPsikoedukasiController::class, 'update'])->name('materi.update');
        Route::post('/materi/{id}/publish', [MateriPsikoedukasiController::class, 'publish'])->name('materi.publish');
        Route::post('/materi/{id}/archive', [MateriPsikoedukasiController::class, 'archive'])->name('materi.archive');
        Route::delete('/materi/{id}', [MateriPsikoedukasiController::class, 'destroy'])->name('materi.destroy');
        Route::get('/materi/{id}', [MateriPsikoedukasiController::class, 'show'])->name('materi.show');
    });

