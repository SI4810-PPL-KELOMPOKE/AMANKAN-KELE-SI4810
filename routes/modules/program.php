
<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Admin\ProgramController;
use App\Http\Controllers\Admin\VerifikasiPesertaController;

use App\Http\Controllers\User\PendaftaranProgramController;
use App\Http\Controllers\User\UlasanProgramController;

/*
|--------------------------------------------------------------------------
| Module Routes: Pengelolaan Program
|--------------------------------------------------------------------------
*/


/*
|--------------------------------------------------------------------------
| ADMIN - MANAJEMEN PROGRAM
|--------------------------------------------------------------------------
*/

Route::prefix('admin')
    ->name('admin.')
    ->middleware(['prevent.back', 'auth:admin'])
    ->group(function () {

        // Daftar program
        Route::get('/program', [
            ProgramController::class,
            'index'
        ])->name('program.index');

        // Form tambah program
        Route::get('/program/create', [
            ProgramController::class,
            'create'
        ])->name('program.create');

        // Simpan program
        Route::post('/program', [
            ProgramController::class,
            'store'
        ])->name('program.store');

        // Detail program
        Route::get('/program/{id}', [
            ProgramController::class,
            'show'
        ])->name('program.show');

        // Form edit program
        Route::get('/program/{id}/edit', [
            ProgramController::class,
            'edit'
        ])->name('program.edit');

        // Perbarui program
        Route::put('/program/{id}', [
            ProgramController::class,
            'update'
        ])->name('program.update');

        // Hapus program
        Route::delete('/program/{id}', [
            ProgramController::class,
            'destroy'
        ])->name('program.destroy');

    });


/*
|--------------------------------------------------------------------------
| ADMIN - VERIFIKASI PESERTA PROGRAM (PBI 3)
|--------------------------------------------------------------------------
*/

Route::prefix('admin')
    ->name('admin.')
    ->middleware(['prevent.back', 'auth:admin'])
    ->group(function () {

        // Halaman daftar peserta dan program
        Route::get('/verifikasi-peserta', [
            VerifikasiPesertaController::class,
            'index'
        ])->name('verifikasi-peserta.index');

        // Halaman daftar dan pencatatan kehadiran
        Route::get('/verifikasi-peserta/kehadiran', [
            VerifikasiPesertaController::class,
            'kehadiran'
        ])->name('verifikasi-peserta.kehadiran');

        // Verifikasi peserta secara massal
        // Diletakkan sebelum route {id} agar tidak dianggap sebagai ID.
        Route::patch('/verifikasi-peserta/status-massal', [
            VerifikasiPesertaController::class,
            'updateStatusMassal'
        ])->name('verifikasi-peserta.updateStatusMassal');

        // Detail pendaftaran peserta
        Route::get('/verifikasi-peserta/{id}', [
            VerifikasiPesertaController::class,
            'show'
        ])->whereNumber('id')
          ->name('verifikasi-peserta.show');

        // Memperbarui status verifikasi peserta
        Route::patch('/verifikasi-peserta/{id}/status', [
            VerifikasiPesertaController::class,
            'updateStatus'
        ])->whereNumber('id')
          ->name('verifikasi-peserta.updateStatus');

        // Memperbarui status kehadiran peserta
        Route::patch('/verifikasi-peserta/{id}/kehadiran', [
            VerifikasiPesertaController::class,
            'updateKehadiran'
        ])->whereNumber('id')
          ->name('verifikasi-peserta.updateKehadiran');

    });


/*
|--------------------------------------------------------------------------
| USER - OVERVIEW PROGRAM PEMBERDAYAAN
|--------------------------------------------------------------------------
*/

// Halaman overview program
Route::get('/program-pemberdayaan', [
    PendaftaranProgramController::class,
    'index'
])->name('pengguna.program.index');


/*
|--------------------------------------------------------------------------
| USER - PENDAFTARAN PROGRAM
|--------------------------------------------------------------------------
*/

// Form pendaftaran program
Route::get('/program-pemberdayaan/{id_program}/daftar', [
    PendaftaranProgramController::class,
    'create'
])->name('pengguna.program.create');

// Simpan pendaftaran program
Route::post('/program-pemberdayaan/daftar', [
    PendaftaranProgramController::class,
    'store'
])->name('pengguna.program.store');


/*
|--------------------------------------------------------------------------
| USER - RIWAYAT PENDAFTARAN
|--------------------------------------------------------------------------
*/

// Halaman riwayat pendaftaran
Route::get('/program-pemberdayaan/riwayat', [
    PendaftaranProgramController::class,
    'riwayat'
])->name('pengguna.program.riwayat');

// Membatalkan pendaftaran
Route::patch('/program-pemberdayaan/riwayat/{id_pendaftaran}/batalkan', [
    PendaftaranProgramController::class,
    'batalkan'
])->whereNumber('id_pendaftaran')
  ->name('pengguna.program.batalkan');


/*
|--------------------------------------------------------------------------
| USER - ULASAN PROGRAM (PBI 7.3 / AKES-30)
|--------------------------------------------------------------------------
*/

Route::middleware('prevent.back')->group(function () {

    // Halaman ulasan program
    Route::get('/program-pemberdayaan/ulasan', [
        UlasanProgramController::class,
        'index'
    ])->name('pengguna.ulasan.index');

    // Simpan ulasan program
    Route::post('/program-pemberdayaan/ulasan', [
        UlasanProgramController::class,
        'store'
    ])->name('pengguna.ulasan.store');

});
