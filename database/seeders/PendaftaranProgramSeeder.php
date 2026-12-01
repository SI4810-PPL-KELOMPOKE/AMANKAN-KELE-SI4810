<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PendaftaranProgramSeeder extends Seeder
{
    public function run(): void
    {
        $pendaftaran = [
            [
                'id_program' => 1,
                'id_pengguna' => 1,
                'id_admin' => 1,
                'alias_peserta' => 'Nara',
                'wilayah_domisili' => 'Kota Bandung',
                'motivasi' => 'Ingin belajar literasi keuangan mandiri.',
                'persetujuan_aturan' => true,
                'tanggal_daftar' => '2026-10-10 09:30:00',
                'status_pendaftaran' => 'diterima',
                'status_kehadiran' => 'hadir',
            ],
            [
                'id_program' => 1,
                'id_pengguna' => 2,
                'id_admin' => 1,
                'alias_peserta' => 'Alya',
                'wilayah_domisili' => 'Kabupaten Bandung Barat',
                'motivasi' => 'Menyiapkan dana darurat keluarga.',
                'persetujuan_aturan' => true,
                'tanggal_daftar' => '2026-10-11 11:15:00',
                'status_pendaftaran' => 'diterima',
                'status_kehadiran' => 'hadir',
            ],
            [
                'id_program' => 2,
                'id_pengguna' => 1,
                'id_admin' => 1,
                'alias_peserta' => 'Nara',
                'wilayah_domisili' => 'Kota Bandung',
                'motivasi' => 'Memulai usaha mikro rumahan.',
                'persetujuan_aturan' => true,
                'tanggal_daftar' => '2026-11-10 14:00:00',
                'status_pendaftaran' => 'diterima',
                'status_kehadiran' => 'belum',
            ],
            [
                'id_program' => 2,
                'id_pengguna' => 3,
                'id_admin' => null,
                'alias_peserta' => 'Sarah',
                'wilayah_domisili' => 'Kota Cimahi',
                'motivasi' => 'Mencari wawasan wirausaha.',
                'persetujuan_aturan' => true,
                'tanggal_daftar' => '2026-11-12 10:20:00',
                'status_pendaftaran' => 'menunggu',
                'status_kehadiran' => 'belum',
            ],
            [
                'id_program' => 3,
                'id_pengguna' => 4,
                'id_admin' => 1,
                'alias_peserta' => 'Dewi',
                'wilayah_domisili' => 'Kota Bandung',
                'motivasi' => 'Optimasi pemasaran digital UMKM.',
                'persetujuan_aturan' => true,
                'tanggal_daftar' => '2026-11-01 08:45:00',
                'status_pendaftaran' => 'diterima',
                'status_kehadiran' => 'hadir',
            ],
            [
                'id_program' => 3,
                'id_pengguna' => 5,
                'id_admin' => null,
                'alias_peserta' => 'Rina',
                'wilayah_domisili' => 'Kabupaten Sumedang',
                'motivasi' => 'Mempelajari marketplace online.',
                'persetujuan_aturan' => true,
                'tanggal_daftar' => '2026-11-02 16:30:00',
                'status_pendaftaran' => 'menunggu',
                'status_kehadiran' => 'belum',
            ],
        ];

        foreach ($pendaftaran as $row) {
            DB::table('pendaftaran_program')->updateOrInsert(
                ['id_program' => $row['id_program'], 'id_pengguna' => $row['id_pengguna']],
                $row
            );
        }
    }
}
