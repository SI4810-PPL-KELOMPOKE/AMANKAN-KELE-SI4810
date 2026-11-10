<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\LoginAdminController;

// Route login admin
Route::prefix('admin')->name('admin.')->group(function () {

    // Menampilkan halaman login
    Route::get('/login', [LoginAdminController::class, 'showLoginForm'])
        ->name('login');

    // Memproses login
    Route::post('/login', [LoginAdminController::class, 'login'])
        ->name('login.process');

    // Logout admin
    Route::post('/logout', [LoginAdminController::class, 'logout'])
        ->name('logout');
});
