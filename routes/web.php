<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/', function () {
    return redirect()->route('admin.program.index');
});

// Modul Fitur Pengelolaan Program
require __DIR__ . '/modules/program.php';
