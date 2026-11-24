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

// Modul Fitur Lowongan Kerja
require __DIR__ . '/modules/lowongan-kerja.php';

// Modul Fitur Pengelolaan Profil Admin (ADM-08 / AKES-18)
require __DIR__ . '/modules/admin-profil.php';