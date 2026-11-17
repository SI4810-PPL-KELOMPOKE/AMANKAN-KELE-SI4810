<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Psikolog\DashboardController;

Route::middleware(['auth', 'role:psikolog'])
    ->prefix('psikolog')
    ->name('psikolog.')
    ->group(function () {
        
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
});
