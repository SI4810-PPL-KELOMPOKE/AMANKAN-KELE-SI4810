<?php

use Illuminate\Support\Facades\Route;

// Landing Page
Route::get('/', function () {
    return view('welcome');
})->name('home');

// Modul Fitur Pengelolaan Program
require __DIR__ . '/modules/program.php';

// Fitur Komunitas
require __DIR__ . '/modules/komunitas.php';

// Modul Fitur Dashboard Admin
require __DIR__ . '/modules/dashboard.php';

// Modul Fitur Pengelolaan Jadwal Konsultasi (Admin)
require __DIR__ . '/modules/jadwal-konsultasi.php';

// Modul Fitur Login Admin
require __DIR__ . '/modules/admin-auth.php';

// Modul Fitur Login Psikolog (PBI 7.4.3 / AKES-85)
require __DIR__ . '/modules/psikolog-auth.php';

// Modul Fitur Login Pengguna & Dashboard Pengguna (PBI 7.4.1 / AKES-15)
require __DIR__ . '/modules/pengguna-auth.php';

// Modul Dashboard Psikolog
require __DIR__ . '/modules/dashboard-psikolog.php';

// Modul Fitur Lowongan Kerja
require __DIR__ . '/modules/lowongan-kerja.php';

// Modul Fitur Pelaporan Kekerasan (USR-01 / AKES-7)
require __DIR__ . '/modules/laporan.php';

// Modul Fitur Verifikasi Laporan & Pengelolaan Formulir (ADM-01 / AKES-99)
require __DIR__ . '/modules/admin-laporan.php';

// Modul Fitur Pengelolaan Profil Admin (ADM-08 / AKES-18)
require __DIR__ . '/modules/admin-profil.php';

// Modul Fitur Pengelolaan Materi Psikoedukasi (PBI 7.2 / AKES-29)
require __DIR__ . '/modules/materi-psikoedukasi.php';

// Modul Fitur Pengelolaan Artikel Edukasi (PBI 7.1 / AKES-10)
require __DIR__ . '/modules/artikel.php';

// Modul Fitur Jurnal Pribadi Pengguna
require __DIR__ . '/modules/jurnal.php';

// Modul Fitur Target Pribadi Pengguna
require __DIR__ . '/modules/target.php';

// Modul Fitur Pengelolaan Informasi Layanan Bantuan (ADM-03)
require __DIR__ . '/modules/layanan-bantuan.php';

// Modul Fitur Pendaftaran Konsultasi dan Pendampingan (USR-02)
require __DIR__ . '/modules/konsultasi.php';
