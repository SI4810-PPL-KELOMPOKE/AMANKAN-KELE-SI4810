<?php

use Illuminate\Support\Facades\Route;

// Landing Page
Route::get('/', function () {
    return view('welcome');
})->name('home');

// Modul Fitur Pengelolaan Program
require __DIR__ . '/modules/program.php';

//Fitur Komunitas
require __DIR__ . '/modules/komunitas.php';
// Modul Fitur Dashboard Admin
require __DIR__ . '/modules/dashboard.php';

// Modul Fitur Login Admin
require __DIR__ . '/modules/admin-auth.php';

// Modul Dashboard Psikolog
require __DIR__ . '/modules/dashboard-psikolog.php';

// Modul Fitur Pendaftaran Konsultasi dan Pendampingan (USR-02)
require __DIR__ . '/modules/konsultasi.php';
