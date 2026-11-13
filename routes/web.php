<?php

use Illuminate\Support\Facades\Route;

// Landing Page
Route::get('/', function () {
    return view('welcome');
})->name('home');

// USR 07 — Bantuan Darurat (tampilan dan simulasi pengajuan).
Route::view('/bantuan-darurat', 'user.bantuan-darurat')->name('user.bantuan-darurat');

// Modul Fitur Pengelolaan Program
require __DIR__ . '/modules/program.php';

// Modul Fitur Login Admin
require __DIR__ . '/modules/admin-auth.php';
