<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            AdminSeeder::class,
            PenggunaSeeder::class,
            ProgramPemberdayaanSeeder::class,
            KomunitasPerempuanSeeder::class,
            PendaftaranProgramSeeder::class,
            PsikologSeeder::class,
            JadwalKonsultasiPenggunaSeeder::class,
            MateriPsikoedukasiSeeder::class,
            ArtikelEdukasiSeeder::class,
            DiarySeeder::class,
            TargetPribadiSeeder::class,
        ]);
    }
}
