<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Psikolog\LoginPsikologController;

// Route khusus prefix /psikolog untuk Login & Logout Psikolog (PBI 7.4.3 / AKES-85)
Route::prefix('psikolog')->name('psikolog.')->group(function () {
    Route::get('/login', [LoginPsikologController::class, 'showLoginForm'])
        ->middleware('prevent.back')
        ->name('login');

    Route::post('/login', [LoginPsikologController::class, 'login'])
        ->name('login.process');

    Route::post('/logout', [LoginPsikologController::class, 'logout'])
        ->name('logout');
});

