<?php

use Illuminate\Support\Facades\Route;

// Landing Page
Route::get('/', function () {
    return view('welcome');
})->name('home');

// Modul Fitur Pengelolaan Program
require __DIR__ . '/modules/program.php';