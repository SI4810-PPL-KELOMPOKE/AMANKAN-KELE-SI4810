<?php

namespace Database\Seeders;

use App\Models\MateriPsikoedukasi;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class MateriPsikoedukasiSeeder extends Seeder
{
    /**
     * Data contoh Materi Psikoedukasi sesuai persis dengan mockup P08, P09, P10, dan P11.
     */
    public static function defaultMateris(): array
    {
        return [
            [
                'id_materi' => 1,
                'id_psikolog' => 1,
                'judul_materi' => 'Mengenali emosi sehari-hari',
                'kategori_materi' => 'Pengelolaan emosi',
                'ringkasan_materi' => 'Konten umum tentang mengenali tanda emosi, memberi nama pada perasaan, dan memilih respons yang aman.',
                'isi_materi' => "Emosi memberi informasi, bukan menentukan siapa dirimu.\n\nSedih, marah, takut, dan senang dapat muncul dalam situasi sehari-hari. Tidak ada emosi yang harus dihakimi. Mengenalinya membantu kita memahami kebutuhan dan memilih respons yang lebih aman.\n\n### 1. Perhatikan tanda yang muncul\n**Ambil jeda untuk mengenali sensasi tubuh, pikiran, dan dorongan bertindak.**\nMisalnya, bahu menegang atau ingin menjauh dari percakapan. Tidak perlu memaksa diri memahami semuanya sekaligus.\n\n### 2. Beri nama tanpa menghakimi\n**Coba kalimat: \"Saat ini aku merasa ... karena aku membutuhkan ...\"**\nKamu boleh memilih kata sederhana seperti lelah, khawatir, atau lega. Lebih dari satu emosi dapat hadir pada saat yang sama.\n\n### 3. Pilih satu langkah yang aman\n**Minum air, duduk di tempat nyaman, atau meminta jeda dari percakapan.**\nBila ingin, sampaikan kebutuhan dengan kalimat batas sehat: \"Aku butuh waktu sebentar sebelum melanjutkan.\" Kamu berhak memilih untuk tidak berbagi.\n\n### Latihan singkat · 2 menit\n**Kenali satu emosi, satu sensasi tubuh, dan satu kebutuhanmu saat ini.**\nTidak perlu mencatat atau mengunggah jawabannya. Hentikan latihan jika terasa tidak nyaman. Pilih aktivitas sederhana yang membantumu kembali merasa aman.",
                'audience' => 'Pengguna AMANKAN',
                'lampiran' => 'mengenali-emosi.pdf',
                'ukuran_lampiran_kb' => 420,
                'tanggal_diperbarui' => '2026-10-30 15:00:00',
                'status_materi' => 'terbit',
            ],
            [
                'id_materi' => 2,
                'id_psikolog' => 1,
                'judul_materi' => 'Latihan pernapasan sederhana',
                'kategori_materi' => 'Pengelolaan stres',
                'ringkasan_materi' => 'Ambil jeda, duduk nyaman, dan perhatikan napas alami. Tidak perlu menahan napas atau memaksakan ritme.',
                'isi_materi' => "Latihan ini membantu memberi ruang jeda saat tubuh terasa tegang. Duduk dengan nyaman dan biarkan napas mengalir alami. Tidak perlu menarik napas dalam atau menahannya.\n\nJika nyaman, perhatikan satu tarikan dan hembusan napas. Ulangi beberapa kali dengan ritme yang terasa wajar. Kamu dapat membuka mata, mengalihkan perhatian ke benda di sekitar, atau berhenti kapan saja.\n\nJika muncul pusing, sesak, atau kecemasan meningkat, hentikan latihan dan kembali bernapas alami. Pilih cara menenangkan diri yang lain dan cari dukungan sesuai kebutuhan. Materi edukasi umum, bukan diagnosis atau perawatan individual.",
                'audience' => 'Pengguna AMANKAN',
                'lampiran' => null,
                'ukuran_lampiran_kb' => null,
                'tanggal_diperbarui' => '2026-11-02 08:00:00',
                'status_materi' => 'draft',
            ],
        ];
    }

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        MateriPsikoedukasi::ensureSchema();

        // Pastikan minimal ada Psikolog ID 1
        if (Schema::hasTable('psikolog') && DB::table('psikolog')->count() === 0) {
            DB::table('psikolog')->insert([
                'id_psikolog' => 1,
                'nama_psikolog' => 'Dina Prameswari, M.Psi.',
                'email' => 'dina.prameswari@amankankele.com',
                'kata_sandi' => bcrypt('Psikolog12345'),
                'nomor_hp' => '081234567895',
                'spesialisasi' => 'Klinis Dewasa & Relasi',
            ]);
        }

        $hasRingkasan = Schema::hasColumn('materi_psikoedukasi', 'ringkasan_materi');
        $hasAudience = Schema::hasColumn('materi_psikoedukasi', 'audience');
        $hasUkuran = Schema::hasColumn('materi_psikoedukasi', 'ukuran_lampiran_kb');
        $hasTanggal = Schema::hasColumn('materi_psikoedukasi', 'tanggal_diperbarui');

        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('materi_psikoedukasi')->truncate();

        foreach (self::defaultMateris() as $item) {
            if (!$hasRingkasan) {
                unset($item['ringkasan_materi']);
            }
            if (!$hasAudience) {
                unset($item['audience']);
            }
            if (!$hasUkuran) {
                unset($item['ukuran_lampiran_kb']);
            }
            if (!$hasTanggal) {
                unset($item['tanggal_diperbarui']);
            }
            DB::table('materi_psikoedukasi')->insert($item);
        }

        DB::statement('ALTER TABLE materi_psikoedukasi AUTO_INCREMENT = 3;');
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
    }
}

