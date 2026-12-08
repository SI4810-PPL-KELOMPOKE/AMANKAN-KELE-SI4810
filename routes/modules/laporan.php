<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LaporanKekerasanController;

/*
|--------------------------------------------------------------------------
| Module Routes: Pelaporan Kekerasan (USR-01 / KF-04 / UC-04)
|--------------------------------------------------------------------------
*/

// redirect alias biar ga 404 kalau buka link html lama
Route::redirect('/create.html', '/laporan/create');
Route::redirect('/confirm.html', '/laporan/konfirmasi');
Route::redirect('/index.html', '/laporan');
Route::redirect('/laporan/create/konfirmasi', '/laporan/konfirmasi');
Route::redirect('/laporan/create/confirm', '/laporan/konfirmasi');
Route::redirect('/laporan/create/confirm.html', '/laporan/konfirmasi');
Route::redirect('/laporan/confirm', '/laporan/konfirmasi');
Route::redirect('/laporan/confirm.html', '/laporan/konfirmasi');
Route::redirect('/laporan/create.html', '/laporan/create');
Route::redirect('/laporan/index.html', '/laporan');

// routes fitur pelaporan kekerasan
Route::controller(LaporanKekerasanController::class)
    ->group(function () {
        Route::get('/laporan', 'index')->name('laporan.index');
        Route::get('/laporan/create', 'create')->name('laporan.create');
        Route::post('/laporan/review', 'review')->name('laporan.review');
        Route::match(['get', 'post'], '/laporan/konfirmasi', 'confirm')->name('laporan.confirm');
        Route::post('/laporan', 'store')->name('laporan.store');

        Route::get('/laporan/{id}', 'show')
            ->whereNumber('id')
            ->name('laporan.show');
    });
