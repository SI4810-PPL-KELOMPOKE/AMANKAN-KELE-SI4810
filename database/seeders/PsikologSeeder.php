<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class PsikologSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Psikolog
        DB::table('psikolog')->updateOrInsert(
            ['id_psikolog' => 1],
            [
                'nama_psikolog' => 'Dina Prameswari, M.Psi.',
                'email' => 'dina.prameswari@amankankele.com',
                'kata_sandi' => Hash::make('Psikolog12345'),
                'nomor_hp' => '081234567895',
                'spesialisasi' => 'Klinis Dewasa & Relasi',
            ]
        );

        $admin = DB::table('admin')->first();
        $idAdmin = $admin ? $admin->id_admin : 1;

        // Current week reference (Senin - Jumat)
        $now = Carbon::now();
        $startOfWeek = $now->copy()->startOfWeek();

        // Truncate tables cleanly
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('catatan_konsultasi')->truncate();
        DB::table('materi_psikoedukasi')->truncate();
        DB::table('permintaan_konsultasi')->truncate();
        DB::table('jadwal_konsultasi')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // 2. Jadwal Konsultasi untuk minggu ini
        $dates = [
            $startOfWeek->copy()->addDays(0)->format('Y-m-d'), // Sen
            $startOfWeek->copy()->addDays(1)->format('Y-m-d'), // Sel
            $startOfWeek->copy()->addDays(2)->format('Y-m-d'), // Rab
            $startOfWeek->copy()->addDays(3)->format('Y-m-d'), // Kam
            $startOfWeek->copy()->addDays(4)->format('Y-m-d'), // Jum
        ];

        // Sesi 1 - Kamis (Daring)
        $idJadwal1 = DB::table('jadwal_konsultasi')->insertGetId([
            'id_jadwal' => 1,
            'id_admin' => $idAdmin,
            'id_psikolog' => 1,
            'tanggal_konsultasi' => $dates[3],
            'waktu_mulai' => '10:00:00',
            'waktu_selesai' => '10:50:00',
            'kapasitas' => 1,
            'status_jadwal' => 'penuh',
        ]);

        // Sesi 2 - Kamis (Daring)
        $idJadwal2 = DB::table('jadwal_konsultasi')->insertGetId([
            'id_jadwal' => 2,
            'id_admin' => $idAdmin,
            'id_psikolog' => 1,
            'tanggal_konsultasi' => $dates[3],
            'waktu_mulai' => '13:00:00',
            'waktu_selesai' => '13:50:00',
            'kapasitas' => 1,
            'status_jadwal' => 'penuh',
        ]);

        // Sesi 3 - Senin
        $idJadwal3 = DB::table('jadwal_konsultasi')->insertGetId([
            'id_jadwal' => 3,
            'id_admin' => $idAdmin,
            'id_psikolog' => 1,
            'tanggal_konsultasi' => $dates[0],
            'waktu_mulai' => '09:00:00',
            'waktu_selesai' => '09:50:00',
            'kapasitas' => 1,
            'status_jadwal' => 'penuh',
        ]);

        // Sesi 4 - Selasa
        $idJadwal4 = DB::table('jadwal_konsultasi')->insertGetId([
            'id_jadwal' => 4,
            'id_admin' => $idAdmin,
            'id_psikolog' => 1,
            'tanggal_konsultasi' => $dates[1],
            'waktu_mulai' => '10:00:00',
            'waktu_selesai' => '10:50:00',
            'kapasitas' => 1,
            'status_jadwal' => 'penuh',
        ]);

        // Sesi 5 - Rabu
        $idJadwal5 = DB::table('jadwal_konsultasi')->insertGetId([
            'id_jadwal' => 5,
            'id_admin' => $idAdmin,
            'id_psikolog' => 1,
            'tanggal_konsultasi' => $dates[2],
            'waktu_mulai' => '11:00:00',
            'waktu_selesai' => '11:50:00',
            'kapasitas' => 1,
            'status_jadwal' => 'penuh',
        ]);

        // Sesi 6 - Jumat (Permintaan Baru 1)
        $idJadwal6 = DB::table('jadwal_konsultasi')->insertGetId([
            'id_jadwal' => 6,
            'id_admin' => $idAdmin,
            'id_psikolog' => 1,
            'tanggal_konsultasi' => $dates[4],
            'waktu_mulai' => '10:00:00',
            'waktu_selesai' => '10:50:00',
            'kapasitas' => 1,
            'status_jadwal' => 'tersedia',
        ]);

        // Sesi 7 - Pekan Depan (Permintaan Baru 2)
        $idJadwal7 = DB::table('jadwal_konsultasi')->insertGetId([
            'id_jadwal' => 7,
            'id_admin' => $idAdmin,
            'id_psikolog' => 1,
            'tanggal_konsultasi' => $startOfWeek->copy()->addDays(7)->format('Y-m-d'),
            'waktu_mulai' => '13:00:00',
            'waktu_selesai' => '13:50:00',
            'kapasitas' => 1,
            'status_jadwal' => 'tersedia',
        ]);

        // Sesi 8 - Lampau (Selesai untuk Catatan P-0079)
        $idJadwal8 = DB::table('jadwal_konsultasi')->insertGetId([
            'id_jadwal' => 8,
            'id_admin' => $idAdmin,
            'id_psikolog' => 1,
            'tanggal_konsultasi' => $now->copy()->subDays(5)->format('Y-m-d'),
            'waktu_mulai' => '10:00:00',
            'waktu_selesai' => '10:50:00',
            'kapasitas' => 1,
            'status_jadwal' => 'penuh',
        ]);

        // 3. Permintaan Konsultasi
        // Terkonfirmasi 1 (P-0086)
        DB::table('permintaan_konsultasi')->insert([
            'id_permintaan' => 86,
            'id_pengguna' => 3,
            'id_jadwal' => $idJadwal1,
            'jenis_konsultasi' => 'online',
            'deskripsi_konsultasi' => 'Kecemasan & relasi kerja',
            'status_permintaan' => 'disetujui',
        ]);

        // Terkonfirmasi 2 (P-0087)
        DB::table('permintaan_konsultasi')->insert([
            'id_permintaan' => 87,
            'id_pengguna' => 4,
            'id_jadwal' => $idJadwal2,
            'jenis_konsultasi' => 'online',
            'deskripsi_konsultasi' => 'Pengelolaan stres',
            'status_permintaan' => 'disetujui',
        ]);

        // Terkonfirmasi 3 (Senin)
        DB::table('permintaan_konsultasi')->insert([
            'id_permintaan' => 88,
            'id_pengguna' => 1,
            'id_jadwal' => $idJadwal3,
            'jenis_konsultasi' => 'online',
            'deskripsi_konsultasi' => 'Pengembangan diri',
            'status_permintaan' => 'disetujui',
        ]);

        // Terkonfirmasi 4 (Selasa)
        DB::table('permintaan_konsultasi')->insert([
            'id_permintaan' => 89,
            'id_pengguna' => 2,
            'id_jadwal' => $idJadwal4,
            'jenis_konsultasi' => 'online',
            'deskripsi_konsultasi' => 'Konseling emosi',
            'status_permintaan' => 'disetujui',
        ]);

        // Terkonfirmasi 5 (Rabu)
        DB::table('permintaan_konsultasi')->insert([
            'id_permintaan' => 85,
            'id_pengguna' => 5,
            'id_jadwal' => $idJadwal5,
            'jenis_konsultasi' => 'online',
            'deskripsi_konsultasi' => 'Manajemen kecemasan',
            'status_permintaan' => 'disetujui',
        ]);

        // Menunggu 1 (P-0090)
        DB::table('permintaan_konsultasi')->insert([
            'id_permintaan' => 90,
            'id_pengguna' => 1,
            'id_jadwal' => $idJadwal6,
            'jenis_konsultasi' => 'online',
            'deskripsi_konsultasi' => 'Relasi & emosi',
            'status_permintaan' => 'menunggu',
        ]);

        // Menunggu 2 (P-0091)
        DB::table('permintaan_konsultasi')->insert([
            'id_permintaan' => 91,
            'id_pengguna' => 2,
            'id_jadwal' => $idJadwal7,
            'jenis_konsultasi' => 'online',
            'deskripsi_konsultasi' => 'Harga diri',
            'status_permintaan' => 'menunggu',
        ]);

        // Selesai (P-0079)
        DB::table('permintaan_konsultasi')->insert([
            'id_permintaan' => 79,
            'id_pengguna' => 5,
            'id_jadwal' => $idJadwal8,
            'jenis_konsultasi' => 'online',
            'deskripsi_konsultasi' => 'Regulasi emosi',
            'status_permintaan' => 'selesai',
        ]);

        // 4. Catatan Konsultasi
        DB::table('catatan_konsultasi')->insert([
            'id_catatan' => 1,
            'id_permintaan' => 79,
            'id_psikolog' => 1,
            'isi_catatan' => 'Pengguna mengidentifikasi situasi yang memicu ketegangan dan menyepakati latihan mengenali emosi. Ringkasan fiktif, tanpa detail identitas.',
            'tindak_lanjut' => 'Tinjau latihan pada sesi berikutnya. Tawarkan penjadwalan lanjutan sesuai kesiapan pengguna.',
            'tanggal_catatan' => $now->copy()->subDays(5)->format('Y-m-d'),
        ]);

        // 5. Materi Psikoedukasi
        DB::table('materi_psikoedukasi')->insert([
            [
                'id_materi' => 1,
                'id_psikolog' => 1,
                'judul_materi' => 'Mengenali emosi sehari-hari',
                'isi_materi' => 'Panduan pengenalan ragam respons emosional dan cara meresponnya secara sehat tanpa menekan perasaan.',
                'kategori_materi' => 'Pengelolaan emosi',
                'lampiran' => 'materi-emosi.pdf',
                'status_materi' => 'terbit',
            ],
            [
                'id_materi' => 2,
                'id_psikolog' => 1,
                'judul_materi' => 'Latihan pernapasan sederhana',
                'isi_materi' => 'Latihan pernapasan diafragma 4-7-8 untuk meredakan ketegangan fisik dan kecemasan mendadak.',
                'kategori_materi' => 'Pengelolaan stres',
                'lampiran' => null,
                'status_materi' => 'draft',
            ],
        ]);
    }
}
