<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

/**
 * Akun pengguna contoh. Dijalankan sebelum PsikologSeeder karena
 * permintaan_konsultasi di sana memakai id_pengguna 1-5.
 */
class PenggunaSeeder extends Seeder
{
    public function run(): void
    {
        $penggunas = [
            [1, 'Nara Ayudia', 'nara@contoh.id', '081300000001'],
            [2, 'Sari Wulandari', 'sari@contoh.id', '081300000002'],
            [3, 'Dewi Lestari', 'dewi@contoh.id', '081300000003'],
            [4, 'Rina Marlina', 'rina@contoh.id', '081300000004'],
            [5, 'Maya Kartika', 'maya@contoh.id', '081300000005'],
        ];

        foreach ($penggunas as [$id, $nama, $email, $hp]) {
            DB::table('pengguna')->updateOrInsert(
                ['id_pengguna' => $id],
                [
                    'nama_pengguna' => $nama,
                    'email' => $email,
                    'kata_sandi' => Hash::make('Pengguna12345'),
                    'nomor_hp' => $hp,
                ]
            );
        }
    }
}
