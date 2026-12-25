<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class PendaftaranProgramSeeder extends Seeder
{
    public function run(): void
    {
        // Mengambil seluruh data program yang sudah tersedia.
        // ID program tidak ditentukan secara manual.
        $programs = DB::table('program_pemberdayaan')
            ->get()
            ->keyBy('nama_program');

        // Mengambil ID pengguna berdasarkan email.
        $penggunaIds = DB::table('pengguna')
            ->pluck('id_pengguna', 'email')
            ->all();

        // Memastikan data program tersedia.
        if ($programs->isEmpty()) {
            throw new RuntimeException(
                'Data program pemberdayaan belum tersedia. Jalankan ProgramPemberdayaanSeeder terlebih dahulu.'
            );
        }

        // Memastikan data pengguna tersedia.
        if (empty($penggunaIds)) {
            throw new RuntimeException(
                'Data pengguna belum tersedia. Jalankan PenggunaSeeder terlebih dahulu.'
            );
        }

        // Data pendaftaran peserta.
        $dataPendaftaran = [

            // PROGRAM 1: Dasar Kemandirian Finansial
            [
                'nama_program' => 'Dasar Kemandirian Finansial',
                'email_pengguna' => 'nara@email.com',
                'alias_peserta' => 'Nara',
                'wilayah_domisili' => 'Kota Bandung',
                'motivasi' => 'Ingin memahami cara mengelola keuangan pribadi dan menyiapkan dana darurat.',
                'tanggal_daftar' => '2026-10-10 09:30:00',
                'status_pendaftaran' => 'diterima',
                'status_kehadiran' => 'hadir',
            ],
            [
                'nama_program' => 'Dasar Kemandirian Finansial',
                'email_pengguna' => 'siti@amankankele.com',
                'alias_peserta' => 'Siti Sarah',
                'wilayah_domisili' => 'Kota Cimahi',
                'motivasi' => 'Ingin mempelajari pengelolaan keuangan keluarga secara lebih terencana.',
                'tanggal_daftar' => '2026-10-11 11:15:00',
                'status_pendaftaran' => 'diterima',
                'status_kehadiran' => 'hadir',
            ],

            // PROGRAM 2: Usaha kecil, langkah besar
            [
                'nama_program' => 'Usaha kecil, langkah besar',
                'email_pengguna' => 'nara@email.com',
                'alias_peserta' => 'Nara',
                'wilayah_domisili' => 'Kota Bandung',
                'motivasi' => 'Mempelajari tahapan memulai usaha mikro rumahan dengan modal terjangkau.',
                'tanggal_daftar' => '2026-11-10 14:00:00',
                'status_pendaftaran' => 'diterima',
                'status_kehadiran' => 'belum',
            ],
            [
                'nama_program' => 'Usaha kecil, langkah besar',
                'email_pengguna' => 'siti@amankankele.com',
                'alias_peserta' => 'Siti Sarah',
                'wilayah_domisili' => 'Kota Cimahi',
                'motivasi' => 'Mencari wawasan dan keterampilan dasar untuk mengembangkan usaha.',
                'tanggal_daftar' => '2026-11-12 10:20:00',
                'status_pendaftaran' => 'menunggu',
                'status_kehadiran' => 'belum',
            ],

            // PROGRAM 3: Pelatihan Digital Marketing UMKM
            [
                'nama_program' => 'Pelatihan Digital Marketing UMKM',
                'email_pengguna' => 'nara@amankankele.com',
                'alias_peserta' => 'Nara',
                'wilayah_domisili' => 'Kota Bandung',
                'motivasi' => 'Ingin meningkatkan kemampuan pemasaran produk melalui media sosial dan marketplace.',
                'tanggal_daftar' => '2026-11-01 08:45:00',
                'status_pendaftaran' => 'diterima',
                'status_kehadiran' => 'hadir',
            ],
            [
                'nama_program' => 'Pelatihan Digital Marketing UMKM',
                'email_pengguna' => 'siti@amankankele.com',
                'alias_peserta' => 'Siti Sarah',
                'wilayah_domisili' => 'Kota Cimahi',
                'motivasi' => 'Mempelajari cara memasarkan produk secara online dan menjangkau lebih banyak pelanggan.',
                'tanggal_daftar' => '2026-11-02 16:30:00',
                'status_pendaftaran' => 'menunggu',
                'status_kehadiran' => 'belum',
            ],
        ];

        // Memproses seluruh pendaftaran dalam satu transaksi.
        DB::transaction(function () use ($dataPendaftaran, $programs, $penggunaIds) {

            foreach ($dataPendaftaran as $data) {

                // Mencocokkan nama program dengan data program_pemberdayaan.
                $program = $programs->get($data['nama_program']);

                if (!$program) {
                    throw new RuntimeException(
                        "Program '{$data['nama_program']}' tidak ditemukan pada tabel program_pemberdayaan."
                    );
                }

                // Mencocokkan email dengan data pengguna.
                $idPengguna = $penggunaIds[$data['email_pengguna']] ?? null;

                if (!$idPengguna) {
                    throw new RuntimeException(
                        "Pengguna dengan email '{$data['email_pengguna']}' tidak ditemukan."
                    );
                }

                // Admin yang menangani pendaftaran mengikuti admin
                // yang bertanggung jawab atas program terkait.
                // Pendaftaran yang masih menunggu belum memiliki admin pemroses.
                $idAdmin = in_array(
                    $data['status_pendaftaran'],
                    ['diterima', 'ditolak'],
                    true
                ) ? $program->id_admin : null;

                // Menyiapkan data untuk disimpan.
                $row = [
                    'id_program' => $program->id_program,
                    'id_pengguna' => $idPengguna,
                    'id_admin' => $idAdmin,
                    'alias_peserta' => $data['alias_peserta'],
                    'wilayah_domisili' => $data['wilayah_domisili'],
                    'motivasi' => $data['motivasi'],
                    'persetujuan_aturan' => true,
                    'tanggal_daftar' => $data['tanggal_daftar'],
                    'status_pendaftaran' => $data['status_pendaftaran'],
                    'status_kehadiran' => $data['status_kehadiran'],
                ];

                // Menyimpan atau memperbarui data pendaftaran.
                // Mencegah duplikasi berdasarkan kombinasi ID program
                // dan ID pengguna.
                DB::table('pendaftaran_program')->updateOrInsert(
                    [
                        'id_program' => $program->id_program,
                        'id_pengguna' => $idPengguna,
                    ],
                    $row
                );
            }

        });
    }
}