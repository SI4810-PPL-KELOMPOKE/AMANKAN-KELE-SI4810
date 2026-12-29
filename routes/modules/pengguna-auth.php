<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginPenggunaController;
use App\Http\Controllers\Auth\RegisterPenggunaController;
use App\Http\Controllers\User\DashboardPenggunaController;

/*
|--------------------------------------------------------------------------
| Module Routes: Login Pengguna, Registrasi Akun & Ruang Pengguna (AUTH-01 / PBI 7.4.1)
|--------------------------------------------------------------------------
*/

// Registrasi Akun Pengguna (AUTH-01)
Route::get('/register', [RegisterPenggunaController::class, 'showRegistrationForm'])
    ->middleware('prevent.back')
    ->name('register');

Route::post('/register', [RegisterPenggunaController::class, 'register'])
    ->name('register.process');

// Portal Masuk Akun Utama (/login) — terhubung langsung dengan tombol "Masuk" di Landing Page
Route::get('/login', [LoginPenggunaController::class, 'showLoginForm'])
    ->middleware('prevent.back')
    ->name('login');

Route::post('/login', [LoginPenggunaController::class, 'login'])
    ->name('login.process');

Route::post('/forgot-password', [LoginPenggunaController::class, 'sendRecoveryLink'])
    ->name('password.email');

Route::post('/logout', [LoginPenggunaController::class, 'logout'])
    ->name('logout');

// Alias khusus prefix /pengguna
Route::prefix('pengguna')->name('pengguna.')->group(function () {
    Route::get('/register', [RegisterPenggunaController::class, 'showRegistrationForm'])
        ->middleware('prevent.back')
        ->name('register');

    Route::post('/register', [RegisterPenggunaController::class, 'register'])
        ->name('register.process');

    Route::get('/login', [LoginPenggunaController::class, 'showLoginForm'])
        ->middleware('prevent.back')
        ->name('login');

    Route::post('/login', [LoginPenggunaController::class, 'login'])
        ->name('login.process');

    Route::post('/logout', [LoginPenggunaController::class, 'logout'])
        ->name('logout');
});

// Halaman Ringkasan / Dashboard Pengguna setelah berhasil masuk (ui/Dashboard pengguna.png)
Route::get('/dashboard', [DashboardPenggunaController::class, 'index'])
    ->middleware('prevent.back')
    ->name('pengguna.dashboard');

Route::redirect('/home', '/dashboard');

