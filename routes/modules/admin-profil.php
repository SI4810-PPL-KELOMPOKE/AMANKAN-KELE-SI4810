<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\ProfilAdminController;

//Pengelolaan Profil Admin 
Route::prefix('admin')->name('admin.')->middleware(['auth:admin', 'prevent.back'])->group(function () {
    Route::get('/profil', [ProfilAdminController::class, 'index'])
        ->name('profil.index');

    Route::put('/profil', [ProfilAdminController::class, 'update'])
        ->name('profil.update');

    Route::put('/profil/password', [ProfilAdminController::class, 'updatePassword'])
        ->name('profil.updatePassword');
});
