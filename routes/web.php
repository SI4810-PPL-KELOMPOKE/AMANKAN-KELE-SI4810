<?php

use Illuminate\Support\Facades\Route;

// Landing Page
Route::get('/', function () {
    return view('welcome');
})->name('home');

// Modul Fitur Pengelolaan Program
require __DIR__ . '/modules/program.php';

// Fitur Komunitas
require __DIR__ . '/modules/komunitas.php';

// Modul Fitur Dashboard Admin
require __DIR__ . '/modules/dashboard.php';

// Modul Fitur Login Admin
require __DIR__ . '/modules/admin-auth.php';

// Modul Fitur Pelaporan Kekerasan (USR-01)
require __DIR__ . '/modules/laporan.php';

// Modul Fitur Verifikasi Laporan & Pengelolaan Formulir (ADM-01)
require __DIR__ . '/modules/admin-laporan.php';
