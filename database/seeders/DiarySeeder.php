<?php

namespace Database\Seeders;

use App\Models\Diary;
use App\Models\Pengguna;
use Illuminate\Database\Seeder;

class DiarySeeder extends Seeder
{
    public function run(): void
    {
        $pengguna = Pengguna::first();
        if (!$pengguna) {
            return;
        }

        $entries = [
            [
                'judul_diary' => 'Memberi ruang untuk diriku',
                'isi_diary' => "Hari ini aku mencoba berhenti sebentar sebelum memulai aktivitas. Aku ingin belajar mengenali apa yang kubutuhkan, bukan hanya apa yang diharapkan orang lain.\n\nSatu hal yang ingin kuingat: aku boleh melangkah perlahan.",
                'perasaan' => 'Tenang',
                'tanggal_diary' => now()->subDays(1)->toDateString(),
            ],
            [
                'judul_diary' => 'Hal kecil yang kusyukuri',
                'isi_diary' => "Pagi ini aku sempat menikmati teh hangat dengan tenang sebelum membuka pesan pekerjaan. Ada obrolan singkat dengan teman yang membuatku merasa didengarkan tanpa dihakimi.",
                'perasaan' => 'Bersyukur',
                'tanggal_diary' => now()->subDays(3)->toDateString(),
            ],
            [
                'judul_diary' => 'Mengenali batas diriku',
                'isi_diary' => "Beberapa hari terakhir energiku terasa cepat habis. Hari ini aku belajar berkata tidak pada permintaan tambahan agar punya waktu istirahat yang cukup.",
                'perasaan' => 'Lelah',
                'tanggal_diary' => now()->subDays(6)->toDateString(),
            ],
            [
                'judul_diary' => 'Menarik napas saat pikiran ramai',
                'isi_diary' => "Sempat merasa cemas memikirkan agenda minggu depan, tapi menuliskannya di sini membantu mengurai kekhawatiran menjadi langkah-langkah kecil yang lebih ringan.",
                'perasaan' => 'Cemas',
                'tanggal_diary' => now()->subDays(12)->toDateString(),
            ],
        ];

        foreach ($entries as $entry) {
            Diary::firstOrCreate(
                [
                    'id_pengguna' => $pengguna->id_pengguna,
                    'judul_diary' => $entry['judul_diary'],
                ],
                [
                    'isi_diary' => $entry['isi_diary'],
                    'perasaan' => $entry['perasaan'],
                    'tanggal_diary' => $entry['tanggal_diary'],
                ]
            );
        }
    }
}
