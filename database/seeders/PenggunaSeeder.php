<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class PenggunaSeeder extends Seeder
{
    /**
     * Seed akun pengguna untuk pengujian Login Pengguna (PBI 7.4.1).
     */
    public function run(): void
    {
        $users = [
            [
                'id_pengguna' => 1,
                'nama_pengguna' => 'Nara',
                'email' => 'nara@email.com',
                'kata_sandi' => Hash::make('Pengguna12345'),
                'nomor_hp' => '081234567890',
            ],
            [
                'id_pengguna' => 2,
                'nama_pengguna' => 'Nara Rahmadani',
                'email' => 'nara@amankankele.com',
                'kata_sandi' => Hash::make('password123'),
                'nomor_hp' => '081234567891',
            ],
            [
                'id_pengguna' => 3,
                'nama_pengguna' => 'Sari Wulandari',
                'email' => 'sari@email.com',
                'kata_sandi' => Hash::make('Pengguna12345'),
                'nomor_hp' => '081234567892',
            ],
            // Dibutuhkan PendaftaranProgramSeeder & PsikologSeeder (id_pengguna 4 dan 5)
            [
                'id_pengguna' => 4,
                'nama_pengguna' => 'Dewi Lestari',
                'email' => 'dewi@email.com',
                'kata_sandi' => Hash::make('Pengguna12345'),
                'nomor_hp' => '081234567893',
            ],
            [
                'id_pengguna' => 5,
                'nama_pengguna' => 'Rina Marlina',
                'email' => 'rina@email.com',
                'kata_sandi' => Hash::make('Pengguna12345'),
                'nomor_hp' => '081234567894',
            ],
        ];

        foreach ($users as $user) {
            DB::table('pengguna')->updateOrInsert(
                ['email' => $user['email']],
                [
                    'nama_pengguna' => $user['nama_pengguna'],
                    'kata_sandi' => $user['kata_sandi'],
                    'nomor_hp' => $user['nomor_hp'],
                ]
            );
        }
    }
}

