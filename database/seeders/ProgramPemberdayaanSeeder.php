<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProgramPemberdayaanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $programs = [
            [
                'id_program' => 1,
                'id_admin' => 1,
                'nama_program' => 'Dasar Kemandirian Finansial',
                'jenis_program' => 'Seminar literasi keuangan',
                'fasilitator' => 'Konsultan Keuangan Keluarga',
                'deskripsi' => 'Pengelolaan keuangan pribadi dan strategi menyisihkan dana darurat bagi perempuan mandiri.',
                'syarat_peserta' => 'Terbuka untuk umum.',
                'tanggal_mulai' => '2026-10-18',
                'tanggal_selesai' => '2026-10-18',
                'waktu_mulai' => '10:00:00',
                'waktu_selesai' => '12:00:00',
                'metode_program' => 'daring',
                'lokasi_program' => 'Ruang Daring AMANKAN',
                'link_webinar' => 'https://meet.amankan.id/pg-001',
                'kapasitas' => 40,
                'tenggat_pendaftaran' => '2026-10-17 17:00:00',
                'status_program' => 'selesai',
            ],
            [
                'id_program' => 2,
                'id_admin' => 1,
                'nama_program' => 'Usaha kecil, langkah besar',
                'jenis_program' => 'Pelatihan kewirausahaan',
                'fasilitator' => 'Tim Pemberdayaan AMANKAN',
                'deskripsi' => 'Pelatihan praktis memulai usaha mikro rumahan dengan modal terjangkau.',
                'syarat_peserta' => 'Usia 18 tahun ke atas; berkomitmen mengikuti seluruh sesi.',
                'tanggal_mulai' => '2026-11-21',
                'tanggal_selesai' => '2026-11-21',
                'waktu_mulai' => '09:00:00',
                'waktu_selesai' => '12:00:00',
                'metode_program' => 'daring',
                'lokasi_program' => 'Ruang Daring AMANKAN',
                'link_webinar' => 'https://meet.amankan.id/pg-002',
                'kapasitas' => 30,
                'tenggat_pendaftaran' => '2026-11-20 17:00:00',
                'status_program' => 'akan_datang',
            ],
            [
                'id_program' => 3,
                'id_admin' => 1,
                'nama_program' => 'Pelatihan Digital Marketing UMKM',
                'jenis_program' => 'Pelatihan keterampilan',
                'fasilitator' => 'Praktisi Bisnis Digital',
                'deskripsi' => 'Pemanfaatan media sosial dan marketplace untuk meningkatkan omset usaha rumahan secara bertahap.',
                'syarat_peserta' => 'Memiliki usaha rintisan atau produk yang siap dipasarkan.',
                'tanggal_mulai' => '2026-11-04',
                'tanggal_selesai' => '2026-11-12',
                'waktu_mulai' => '13:00:00',
                'waktu_selesai' => '15:30:00',
                'metode_program' => 'daring',
                'lokasi_program' => 'Ruang Daring AMANKAN',
                'link_webinar' => 'https://meet.amankan.id/pg-003',
                'kapasitas' => 35,
                'tenggat_pendaftaran' => '2026-11-03 17:00:00',
                'status_program' => 'berlangsung',
            ],
            [
                'id_program' => 4,
                'id_admin' => 1,
                'nama_program' => 'Membangun Resiliensi Diri',
                'jenis_program' => 'Lokakarya pemberdayaan',
                'fasilitator' => 'Psikolog & Pendamping AMANKAN',
                'deskripsi' => 'Ruang aman untuk memulihkan kepercayaan diri dan merancang masa depan berdaya.',
                'syarat_peserta' => 'Menghormati privasi peserta lain.',
                'tanggal_mulai' => '2026-11-25',
                'tanggal_selesai' => '2026-11-25',
                'waktu_mulai' => '13:00:00',
                'waktu_selesai' => '15:00:00',
                'metode_program' => 'daring',
                'lokasi_program' => 'Ruang Daring AMANKAN',
                'link_webinar' => 'https://meet.amankan.id/pg-004',
                'kapasitas' => 50,
                'tenggat_pendaftaran' => '2026-11-24 17:00:00',
                'status_program' => 'akan_datang',
            ],
            [
                'id_program' => 5,
                'id_admin' => 1,
                'nama_program' => 'Menyusun langkah karier',
                'jenis_program' => 'Lokakarya pemberdayaan',
                'fasilitator' => 'Tim fasilitator AMANKAN',
                'deskripsi' => 'Mengenali potensi diri, menentukan tujuan karier yang realistis, dan menyusun roadmap langkah karier.',
                'syarat_peserta' => 'Usia 18 tahun ke atas.',
                'tanggal_mulai' => '2026-11-28',
                'tanggal_selesai' => '2026-11-28',
                'waktu_mulai' => '09:00:00',
                'waktu_selesai' => '11:00:00',
                'metode_program' => 'daring',
                'lokasi_program' => 'Ruang Daring AMANKAN',
                'link_webinar' => 'https://meet.amankan.id/pg-005',
                'kapasitas' => 40,
                'tenggat_pendaftaran' => '2026-11-27 17:00:00',
                'status_program' => 'draft',
            ],
            [
                'id_program' => 6,
                'id_admin' => 1,
                'nama_program' => 'Manajemen Finansial Usaha Mandiri',
                'jenis_program' => 'Seminar literasi keuangan',
                'fasilitator' => 'Konsultan Keuangan UMKM',
                'deskripsi' => 'Pemisahan keuangan pribadi dan modal usaha, pencatatan arus kas sederhana, dan perencanaan laba.',
                'syarat_peserta' => 'Membawa buku catatan atau smartphone.',
                'tanggal_mulai' => '2026-12-12',
                'tanggal_selesai' => '2026-12-12',
                'waktu_mulai' => '09:30:00',
                'waktu_selesai' => '12:00:00',
                'metode_program' => 'luring',
                'lokasi_program' => 'Aula Gedung Pertemuan AMANKAN',
                'link_webinar' => null,
                'kapasitas' => 45,
                'tenggat_pendaftaran' => '2026-12-10 17:00:00',
                'status_program' => 'akan_datang',
            ],
            [
                'id_program' => 7,
                'id_admin' => 1,
                'nama_program' => 'Strategi Branding Produk Rumahan',
                'jenis_program' => 'Pelatihan keterampilan',
                'fasilitator' => 'Desainer & Brand Strategist',
                'deskripsi' => 'Belajar membuat kemasan menarik, foto produk dengan smartphone, dan identitas merek yang mudah diingat.',
                'syarat_peserta' => 'Memiliki contoh produk sendiri.',
                'tanggal_mulai' => '2027-01-16',
                'tanggal_selesai' => '2027-01-16',
                'waktu_mulai' => '10:00:00',
                'waktu_selesai' => '12:30:00',
                'metode_program' => 'daring',
                'lokasi_program' => 'Ruang Daring AMANKAN',
                'link_webinar' => 'https://meet.amankan.id/pg-007',
                'kapasitas' => 50,
                'tenggat_pendaftaran' => '2027-01-15 17:00:00',
                'status_program' => 'akan_datang',
            ],
        ];

        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('program_pemberdayaan')->truncate();

        foreach ($programs as $program) {
            DB::table('program_pemberdayaan')->insert($program);
        }

        DB::statement('ALTER TABLE program_pemberdayaan AUTO_INCREMENT = 8;');
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
    }
}
