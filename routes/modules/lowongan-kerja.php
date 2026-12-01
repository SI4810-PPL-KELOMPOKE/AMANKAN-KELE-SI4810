
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\User\LowonganKerjaController;

Route::get('/lowongan-kerja', [
    LowonganKerjaController::class,
    'index'
])->name('lowongan.index');
