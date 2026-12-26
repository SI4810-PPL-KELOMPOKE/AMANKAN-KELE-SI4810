<?php

namespace Database\Seeders;

use App\Models\Pengguna;
use App\Models\TargetPribadi;
use Illuminate\Database\Seeder;

class TargetPribadiSeeder extends Seeder
{
    public function run(): void
    {
        $pengguna = Pengguna::first();
        if (!$pengguna) {
            return;
        }

        $targets = [
            [
                'judul_target' => 'Luangkan waktu untuk diri',
                'deskripsi_target' => 'Sisihkan 10 menit tanpa tuntutan setiap hari',
                'satuan' => 'Hari',
                'total_langkah' => 5,
                'progres_saat_ini' => 3,
                'catatan_progres' => 'Menyisihkan waktu tenang selama 10 menit.',
                'tenggat_target' => now()->addDays(14)->toDateString(),
                'status_target' => 'berjalan',
            ],
            [
                'judul_target' => 'Belajar dasar keuangan',
                'deskripsi_target' => 'Baca satu materi pengelolaan keuangan pribadi',
                'satuan' => 'Materi',
                'total_langkah' => 4,
                'progres_saat_ini' => 1,
                'catatan_progres' => 'Sudah membaca pengenalan anggaran mingguan.',
                'tenggat_target' => now()->addDays(30)->toDateString(),
                'status_target' => 'berjalan',
            ],
            [
                'judul_target' => 'Latihan pernapasan tenang',
                'deskripsi_target' => 'Ambil 5 napas dalam sebelum tidur malam',
                'satuan' => 'Sesi',
                'total_langkah' => 7,
                'progres_saat_ini' => 0,
                'catatan_progres' => null,
                'tenggat_target' => now()->addDays(21)->toDateString(),
                'status_target' => 'belum_mulai',
            ],
        ];

        foreach ($targets as $item) {
            TargetPribadi::firstOrCreate(
                [
                    'id_pengguna' => $pengguna->id_pengguna,
                    'judul_target' => $item['judul_target'],
                ],
                $item
            );
        }
    }
}
