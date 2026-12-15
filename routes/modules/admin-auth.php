<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\LoginAdminController;

// Route utama login (/login) — terhubung langsung dengan tombol "Masuk" di Landing Page
Route::get('/login', [LoginAdminController::class, 'showLoginForm'])
    ->middleware('prevent.back')
    ->name('login');

Route::post('/login', [LoginAdminController::class, 'login'])
    ->name('login.process');

Route::post('/logout', [LoginAdminController::class, 'logout'])
    ->name('logout');

// Alias route prefix /admin agar kompatibel dengan route('admin.login') & route('admin.logout')
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [LoginAdminController::class, 'showLoginForm'])
        ->middleware('prevent.back');

    Route::get('/login', [LoginAdminController::class, 'showLoginForm'])
        ->middleware('prevent.back')
        ->name('login');

    Route::post('/login', [LoginAdminController::class, 'login'])
        ->name('login.process');

    Route::post('/logout', [LoginAdminController::class, 'logout'])
        ->name('logout');
});
