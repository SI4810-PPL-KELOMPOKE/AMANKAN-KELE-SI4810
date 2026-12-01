<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class KeanggotaanKomunitasSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Data Pengguna
        $penggunas = [
            [
                'id_pengguna' => 1,
                'nama_pengguna' => 'Nara',
                'email' => 'nara@amankankele.com',
                'kata_sandi' => Hash::make('password123'),
                'nomor_hp' => '081234567890',
            ],
            [
                'id_pengguna' => 2,
                'nama_pengguna' => 'Alya Rahma',
                'email' => 'alya@amankankele.com',
                'kata_sandi' => Hash::make('password123'),
                'nomor_hp' => '081234567891',
            ],
            [
                'id_pengguna' => 3,
                'nama_pengguna' => 'Siti Sarah',
                'email' => 'siti@amankankele.com',
                'kata_sandi' => Hash::make('password123'),
                'nomor_hp' => '081234567892',
            ],
            [
                'id_pengguna' => 4,
                'nama_pengguna' => 'Dewi Lestari',
                'email' => 'dewi@amankankele.com',
                'kata_sandi' => Hash::make('password123'),
                'nomor_hp' => '081234567893',
            ],
            [
                'id_pengguna' => 5,
                'nama_pengguna' => 'Rina Marlina',
                'email' => 'rina@amankankele.com',
                'kata_sandi' => Hash::make('password123'),
                'nomor_hp' => '081234567894',
            ],
        ];

        foreach ($penggunas as $p) {
            DB::table('pengguna')->updateOrInsert(
                ['email' => $p['email']],
                $p
            );
        }

        // 2. Data Keanggotaan Komunitas
        $keanggotaans = [
            // Komunitas 1: Ruang Tumbuh Bandung (3 permintaan menunggu, 2 aktif)
            ['id_komunitas' => 1, 'id_pengguna' => 1, 'status_keanggotaan' => 'menunggu'],
            ['id_komunitas' => 1, 'id_pengguna' => 2, 'status_keanggotaan' => 'menunggu'],
            ['id_komunitas' => 1, 'id_pengguna' => 3, 'status_keanggotaan' => 'menunggu'],
            ['id_komunitas' => 1, 'id_pengguna' => 4, 'status_keanggotaan' => 'aktif'],
            ['id_komunitas' => 1, 'id_pengguna' => 5, 'status_keanggotaan' => 'aktif'],

            // Komunitas 2: Sahabat Pulih Cimahi (1 permintaan menunggu, 1 aktif)
            ['id_komunitas' => 2, 'id_pengguna' => 4, 'status_keanggotaan' => 'menunggu'],
            ['id_komunitas' => 2, 'id_pengguna' => 1, 'status_keanggotaan' => 'aktif'],

            // Komunitas 3: Langkah Kecil Garut (1 permintaan menunggu, 1 aktif)
            ['id_komunitas' => 3, 'id_pengguna' => 5, 'status_keanggotaan' => 'menunggu'],
            ['id_komunitas' => 3, 'id_pengguna' => 2, 'status_keanggotaan' => 'aktif'],
        ];

        foreach ($keanggotaans as $k) {
            DB::table('keanggotaan_komunitas')->updateOrInsert(
                [
                    'id_komunitas' => $k['id_komunitas'],
                    'id_pengguna' => $k['id_pengguna'],
                ],
                $k
            );
        }
    }
}
