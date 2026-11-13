<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KomunitasPerempuanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $dataKomunitas = [
            [
                'id_admin' => 1,
                'nama_komunitas' => 'Ruang Tumbuh Bandung',
                'deskripsi' => 'Ruang dukungan sebaya untuk belajar mengenali emosi, menetapkan batas sehat, dan berbagi langkah kecil dalam suasana saling menghormati.',
                'wilayah' => 'Bandung',
                'kontak' => null,
                'status_komunitas' => 'aktif',
            ],
            [
                'id_admin' => 1,
                'nama_komunitas' => 'Sahabat Pulih Cimahi',
                'deskripsi' => 'Komunitas dukungan bagi perempuan untuk saling berbagi pengalaman dan membangun semangat dalam proses pemulihan.',
                'wilayah' => 'Cimahi',
                'kontak' => null,
                'status_komunitas' => 'aktif',
            ],
            [
                'id_admin' => 1,
                'nama_komunitas' => 'Langkah Kecil Garut',
                'deskripsi' => 'Ruang belajar bersama untuk meningkatkan kemandirian, kepercayaan diri, dan dukungan antaranggota.',
                'wilayah' => 'Garut',
                'kontak' => null,
                'status_komunitas' => 'aktif',
            ],
            [
                'id_admin' => 1,
                'nama_komunitas' => 'Ruang Tenang',
                'deskripsi' => 'Ruang dukungan untuk membantu perempuan mengenali kebutuhan diri dan menjaga kesejahteraan emosional.',
                'wilayah' => 'Bandung',
                'kontak' => null,
                'status_komunitas' => 'nonaktif',
            ],
        ];

        foreach ($dataKomunitas as $komunitas) {
            DB::table('komunitas_perempuan')->updateOrInsert(
                ['nama_komunitas' => $komunitas['nama_komunitas']],
                $komunitas
            );
        }
    }
}
