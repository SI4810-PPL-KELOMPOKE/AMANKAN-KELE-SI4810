<?php

use Illuminate\Support\Facades\Route;

// Landing Page
Route::get('/', function () {
    return view('welcome');
})->name('home');

// Modul Fitur Pengelolaan Program
require __DIR__ . '/modules/program.php';

// Modul Fitur Pengelolaan Artikel Edukasi
require __DIR__ . '/modules/artikel.php';
