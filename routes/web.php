<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| File utama web.php mengarahkan ke file-file rute modular di dalam folder
| routes/modules/ untuk masing-masing fitur aplikasi AMANKAN.
|
*/

Route::get('/', function () {
    return redirect()->route('admin.program.index');
});

// Modul Fitur Pengelolaan Program
require __DIR__ . '/modules/program.php';
