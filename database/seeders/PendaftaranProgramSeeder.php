<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class PendaftaranProgramSeeder extends Seeder
{
    public function run(): void
    {
        $programs = DB::table('program_pemberdayaan')
            ->get()
            ->keyBy('nama_program');

        $users = DB::table('pengguna')
            ->get()
            ->keyBy('email');

        $requiredPrograms = [
            'Dasar Kemandirian Finansial',
            'Usaha kecil, langkah besar',
            'Pelatihan Digital Marketing UMKM',
        ];

        $requiredUsers = [
            'nara@email.com',
            'nara@amankankele.com',
            'siti@amankankele.com',
            'maya@amankankele.com',
        ];

        foreach ($requiredPrograms as $name) {
            if (!$programs->has($name)) {
                throw new RuntimeException(
                    "Program {$name} belum tersedia. Jalankan ProgramPemberdayaanSeeder terlebih dahulu."
                );
            }
        }

        foreach ($requiredUsers as $email) {
            if (!$users->has($email)) {
                throw new RuntimeException(
                    "Pengguna {$email} belum tersedia. Jalankan PenggunaSeeder terlebih dahulu."
                );
            }
        }

        $registrations = [
            [
                'program' => 'Dasar Kemandirian Finansial',
                'email' => 'nara@email.com',
                'alias' => 'Nara',
                'wilayah' => 'Kota Bandung',
                'motivasi' => 'Ingin meningkatkan pemahaman mengenai pengelolaan keuangan pribadi.',
                'tanggal' => '2026-10-10 09:30:00',
                'status' => 'diterima',
                'kehadiran' => 'hadir',
            ],
            [
                'program' => 'Dasar Kemandirian Finansial',
                'email' => 'siti@amankankele.com',
                'alias' => 'Siti Sarah',
                'wilayah' => 'Kota Cimahi',
                'motivasi' => 'Ingin mempelajari cara mengelola keuangan secara mandiri.',
                'tanggal' => '2026-10-11 11:15:00',
                'status' => 'diterima',
                'kehadiran' => 'hadir',
            ],
            [
                'program' => 'Usaha kecil, langkah besar',
                'email' => 'nara@email.com',
                'alias' => 'Nara',
                'wilayah' => 'Kota Bandung',
                'motivasi' => 'Ingin memperoleh pengetahuan untuk mengembangkan usaha kecil.',
                'tanggal' => '2026-11-10 14:00:00',
                'status' => 'diterima',
                'kehadiran' => 'belum',
            ],
            [
                'program' => 'Usaha kecil, langkah besar',
                'email' => 'siti@amankankele.com',
                'alias' => 'Siti Sarah',
                'wilayah' => 'Kota Cimahi',
                'motivasi' => 'Ingin mempelajari dasar kewirausahaan.',
                'tanggal' => '2026-11-12 10:20:00',
                'status' => 'menunggu',
                'kehadiran' => 'belum',
            ],
            [
                'program' => 'Pelatihan Digital Marketing UMKM',
                'email' => 'nara@amankankele.com',
                'alias' => 'Nara Rahmadani',
                'wilayah' => 'Kota Bandung',
                'motivasi' => 'Ingin meningkatkan kemampuan pemasaran produk melalui media digital.',
                'tanggal' => '2026-11-01 08:45:00',
                'status' => 'diterima',
                'kehadiran' => 'hadir',
            ],
            [
                'program' => 'Pelatihan Digital Marketing UMKM',
                'email' => 'siti@amankankele.com',
                'alias' => 'Siti Sarah',
                'wilayah' => 'Kota Cimahi',
                'motivasi' => 'Ingin mempelajari strategi pemasaran melalui media sosial.',
                'tanggal' => '2026-11-02 16:30:00',
                'status' => 'menunggu',
                'kehadiran' => 'belum',
            ],
            [
                'program' => 'Usaha kecil, langkah besar',
                'email' => 'maya@amankankele.com',
                'alias' => 'Maya Putri',
                'wilayah' => 'Kota Bandung',
                'motivasi' => 'Ingin memperoleh keterampilan untuk mengembangkan usaha mandiri.',
                'tanggal' => '2026-11-13 09:00:00',
                'status' => 'ditolak',
                'kehadiran' => 'belum',
            ],
        ];

        DB::transaction(function () use (
            $registrations,
            $programs,
            $users
        ) {
            foreach ($registrations as $registration) {
                $program = $programs->get(
                    $registration['program']
                );

                $user = $users->get(
                    $registration['email']
                );

                $idAdmin = in_array(
                    $registration['status'],
                    ['diterima', 'ditolak']
                ) ? $program->id_admin : null;

                DB::table('pendaftaran_program')->updateOrInsert(
                    [
                        'id_program' => $program->id_program,
                        'id_pengguna' => $user->id_pengguna,
                        'tanggal_daftar' => $registration['tanggal'],
                    ],
                    [
                        'id_admin' => $idAdmin,
                        'alias_peserta' => $registration['alias'],
                        'wilayah_domisili' => $registration['wilayah'],
                        'motivasi' => $registration['motivasi'],
                        'persetujuan_aturan' => true,
                        'status_pendaftaran' => $registration['status'],
                        'status_kehadiran' => $registration['kehadiran'],
                    ]
                );
            }
        });
    }
}