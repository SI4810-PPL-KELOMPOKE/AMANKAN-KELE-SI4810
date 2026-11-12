<?php

namespace Database\Seeders;

use App\Models\ArtikelEdukasi;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ArtikelEdukasiSeeder extends Seeder
{
    /**
     * Daftar 12 artikel edukasi sesuai persis dengan mockup:
     * - ui/ADMIN/A15 — Artikel edukasi.png (12 Artikel: 4 Draf, 7 Terbit, 1 Diarsipkan)
     * - ui/ADMIN/A16 — Editor artikel.png (Mengenali kekerasan nonfisik)
     * - ui/Artikel edukasi.png (Katalog Ruang Belajar Pengguna)
     * - ui/PENGGUNA/U19 — Mengenali kekerasan yang tak selalu terlihat.png
     */
    public static function defaultArticles(): array
    {
        return [
            [
                'id_artikel' => 1,
                'id_admin' => 1,
                'judul_artikel' => 'Mengenali kekerasan nonfisik',
                'kategori_artikel' => 'Relasi aman',
                'penulis' => 'Tim Edukasi',
                'ringkasan' => 'Kekerasan tidak selalu meninggalkan luka yang terlihat. Kenali pola yang membuatmu merasa tidak aman dan pelajari pilihan mencari dukungan sesuai kendalimu.',
                'isi_artikel' => "## Mengenali pola yang tidak sehat\n\nKekerasan nonfisik dapat berupa penghinaan berulang, ancaman, manipulasi perasaan, atau pembatasan akses pada dukungan dan keuangan. Pola ini sering berkembang perlahan dan mengikis rasa aman, bukan hanya satu peristiwa. Kamu tidak harus memberi label pada situasi untuk mulai mencari informasi.\n\n## Utamakan rasa aman dan pilihanmu\n\nJika percakapan terasa menekan, kamu boleh mengambil jeda atau mencari tempat yang aman menurut keadaanmu. Tidak semua situasi aman untuk dihadapi secara langsung. Pilih langkah yang paling memungkinkan bagimu dan hindari menyimpan rencana di perangkat yang dipantau orang lain jika itu membuatmu tidak aman.\n\n## Mencari dukungan tanpa dipaksa bercerita\n\nKamu dapat menghubungi orang tepercaya atau mencari informasi pendampingan profesional. Sampaikan hanya informasi yang terasa nyaman. Mintalah penjelasan tentang privasi, pilihan layanan, dan apa yang akan terjadi selanjutnya sebelum menyetujui langkah apa pun.",
                'gambar' => 'https://images.unsplash.com/photo-1544717305-2782549b5136?w=900&auto=format&fit=crop&q=80',
                'status_artikel' => 'draft',
                'tanggal_diperbarui' => '2026-11-02 10:20:00',
            ],
            [
                'id_artikel' => 2,
                'id_admin' => 1,
                'judul_artikel' => 'Latihan pernapasan sederhana',
                'kategori_artikel' => 'Kesejahteraan diri',
                'penulis' => 'Tim Edukasi',
                'ringkasan' => 'Teknik pernapasan teratur yang dapat dilakukan kapan saja untuk membantu menenangkan tubuh saat pikiran terasa penuh atau kewalahan.',
                'isi_artikel' => "## Mengapa napas membantu menenangkan tubuh\n\nSaat tubuh menghadapi tekanan atau rasa cemas, napas cenderung menjadi pendek dan cepat. Latihan pernapasan sederhana membantu memberi sinyal kepada sistem saraf bahwa kamu berada di ruang yang lebih tenang.\n\n## Langkah latihan pernapasan 4-4-6\n\nCarilah posisi duduk atau berdiri yang terasa cukup nyaman. Kamu tidak perlu memaksakan diri untuk langsung rileks sepenuhnya.\n\n- Tarik napas perlahan melalui hidung selama 4 hitungan.\n- Tahan napas dengan lembut selama 4 hitungan tanpa menegangkan bahu.\n- Hembuskan napas perlahan melalui mulut selama 6 hitungan.\n\n## Lakukan sesuai kenyamananmu\n\nUlangi siklus ini tiga hingga lima kali. Jika menahan napas terasa kurang nyaman, kamu cukup fokus pada hembusan napas yang lebih panjang daripada tarikan napas.",
                'gambar' => 'https://images.unsplash.com/photo-1506126613408-eca07ce68773?w=900&auto=format&fit=crop&q=80',
                'status_artikel' => 'terbit',
                'tanggal_diperbarui' => '2026-11-01 09:15:00',
            ],
            [
                'id_artikel' => 3,
                'id_admin' => 1,
                'judul_artikel' => 'Langkah awal merencanakan keuangan',
                'kategori_artikel' => 'Pemberdayaan',
                'penulis' => 'Tim Program',
                'ringkasan' => 'Panduan bertahap memetakan kebutuhan harian, menyusun dana cadangan kecil, dan membangun kemandirian finansial tanpa tekanan.',
                'isi_artikel' => "## Memisahkan kebutuhan utama dan cadangan darurat\n\nMerencanakan keuangan tidak harus dimulai dari jumlah besar. Kemandirian finansial dapat dibangun dari langkah-langkah kecil yang konsisten dan realistis sesuai kondisi saat ini.\n\n- Prioritaskan kebutuhan dasar seperti makan, transportasi, dan komunikasi.\n- Sisihkan nominal kecil secara berkala di tempat penyimpanan yang aman dan hanya dapat diakses olehmu.\n- Simpan salinan dokumen penting di lokasi atau penyimpanan digital yang terlindungi.\n\n## Bertumbuh secara bertahap\n\nSetiap langkah kecil dalam mengelola keuangan adalah bentuk dukungan bagi masa depanmu sendiri. Kamu juga dapat mengikuti program literasi keuangan AMANKAN untuk belajar bersama fasilitator.",
                'gambar' => 'https://images.unsplash.com/photo-1554224155-6726b3ff858f?w=900&auto=format&fit=crop&q=80',
                'status_artikel' => 'terbit',
                'tanggal_diperbarui' => '2026-10-30 14:10:00',
            ],
            [
                'id_artikel' => 4,
                'id_admin' => 1,
                'judul_artikel' => 'Membangun rutinitas yang mendukung',
                'kategori_artikel' => 'Kesejahteraan diri',
                'penulis' => 'Tim Edukasi',
                'ringkasan' => 'Menyusun kebiasaan kecil pagi dan malam hari untuk membantu memulihkan rasa kendali diri serta menjaga keseimbangan emosi.',
                'isi_artikel' => "## Mulai dari satu kebiasaan kecil\n\nKetika banyak hal terasa tidak pasti, memiliki rutinitas sederhana dapat memberikan jangkar kecil dalam keseharian. Rutinitas yang mendukung bukan tentang produktivitas tinggi, melainkan tentang merawat diri dengan lembut.\n\n- Minum segelas air hangat setelah bangun tidur sebelum membuka ponsel.\n- Meluangkan lima menit untuk merapikan sudut ruang tempatmu beristirahat.\n- Menuliskan satu hal yang berhasil kamu lewati hari ini.\n\n## Fleksibel terhadap kondisi diri\n\nJika suatu hari kamu merasa terlalu lelah untuk menjalankan rutinitas, beristirahat juga merupakan bagian dari merawat diri.",
                'gambar' => 'https://images.unsplash.com/photo-1499209974431-9dddcece7f88?w=900&auto=format&fit=crop&q=80',
                'status_artikel' => 'draft',
                'tanggal_diperbarui' => '2026-10-29 11:30:00',
            ],
            [
                'id_artikel' => 5,
                'id_admin' => 1,
                'judul_artikel' => 'Mencari dukungan dengan aman',
                'kategori_artikel' => 'Dukungan sosial',
                'penulis' => 'Tim Edukasi',
                'ringkasan' => 'Hal-hal yang perlu dipertimbangkan saat memilih teman bicara, komunitas pendukung, atau layanan pendampingan profesional yang menjaga privasi.',
                'isi_artikel' => "## Mengenali dukungan yang sehat\n\nMembuka cerita kepada orang lain membutuhkan keberanian besar. Kamu memegang kendali penuh atas siapa yang ingin kamu ajak bicara dan sejauh mana cerita yang ingin kamu bagikan.\n\n- Pilih waktu dan tempat berbicara yang membuatmu merasa tenang dan tidak terburu-buru.\n- Kamu boleh menyampaikan sejak awal apakah kamu hanya ingin didengarkan atau sedang mencari saran praktis.\n- Gunakan perangkat atau saluran komunikasi yang privasinya terjaga.\n\n## Menghubungi layanan profesional\n\nJika kamu membutuhkan pendampingan lebih lanjut, layanan konsultasi dan bantuan AMANKAN siap mendampingi sesuai kecepatan dan kenyamananmu.",
                'gambar' => 'https://images.unsplash.com/photo-1529156069898-49953e39b3ac?w=900&auto=format&fit=crop&q=80',
                'status_artikel' => 'terbit',
                'tanggal_diperbarui' => '2026-10-25 16:00:00',
            ],
            [
                'id_artikel' => 6,
                'id_admin' => 1,
                'judul_artikel' => 'Mengenali kekerasan yang tak selalu terlihat',
                'kategori_artikel' => 'Perlindungan diri',
                'penulis' => 'Tim edukasi AMANKAN',
                'ringkasan' => 'Kekerasan tidak selalu meninggalkan luka fisik. Memahami tanda-tandanya dapat menjadi langkah awal untuk mencari dukungan.',
                'isi_artikel' => "## Kekerasan tidak selalu berupa luka fisik\n\nKetika suatu relasi membuatmu terus merasa takut, dikendalikan, atau direndahkan, perasaan itu layak diperhatikan. Kekerasan dapat hadir melalui kata-kata, ancaman, pembatasan pilihan, atau tekanan yang berulang. Perilaku ini bisa terjadi dalam hubungan pasangan, keluarga, pertemanan, maupun lingkungan kerja. Tidak adanya luka fisik tidak membuat dampaknya menjadi kurang penting.\n\nPerselisihan bisa terjadi dalam hubungan apa pun. Namun, pola kekerasan berbeda dari perbedaan pendapat: seseorang menggunakan kuasa untuk membuat orang lain tunduk, kehilangan pilihan, atau merasa tidak aman. Kamu tidak harus memberi label pada pengalamanmu sebelum mencari dukungan.\n\n## Tanda kekerasan psikis yang perlu diperhatikan\n\nEjekan berulang, penghinaan, ancaman, dan menyalahkanmu atas semua masalah dapat mengikis rasa percaya diri. Ada pula perilaku menyangkal kejadian yang kamu alami, mengecilkan perasaanmu, atau membuatmu meragukan ingatan sendiri. Kalimat seperti \"kamu terlalu sensitif\" dapat menjadi bagian dari pola yang merendahkan ketika dipakai terus-menerus untuk membungkam.\n\nPerhatikan bagaimana kamu merasa setelah berinteraksi. Apakah kamu sering takut salah bicara, meminta maaf untuk hal yang bukan tanggung jawabmu, atau mengubah kebiasaan agar orang lain tidak marah? Respons setiap orang berbeda. Tidak ada satu reaksi yang harus kamu tunjukkan agar pengalamanmu dianggap berarti.\n\n## Kontrol dapat terlihat seperti perhatian\n\nPermintaan untuk selalu membagikan lokasi, menyerahkan kata sandi, atau melaporkan setiap kegiatan bukan otomatis bentuk kepedulian. Ketika penolakan dibalas ancaman, hukuman, atau rasa bersalah, pilihanmu sedang dibatasi. Menghalangi pertemuan dengan keluarga dan teman juga dapat membuat seseorang semakin terisolasi.\n\nKontrol bisa menyasar uang dan pekerjaan: mengambil penghasilan, menutup akses rekening, melarang bekerja, atau memaksamu berutang. Dalam ruang digital, membaca pesan tanpa izin dan menyebarkan informasi pribadi juga dapat melanggar batas. Kamu berhak atas privasi, akses kebutuhan dasar, dan keputusan tentang hidupmu.\n\n## Mulai dari langkah yang terasa aman\n\nKamu tidak wajib langsung menghadapi orang yang membuatmu takut. Meminta perubahan atau meninggalkan hubungan bisa membawa risiko yang berbeda bagi setiap orang. Utamakan penilaianmu tentang situasi saat ini, termasuk siapa yang dapat melihat perangkat atau percakapanmu.\n\nJika aman, kenali satu orang tepercaya dan tentukan cara menghubunginya. Kamu bisa menyampaikan kebutuhan sederhana, misalnya ingin didengarkan tanpa dipaksa mengambil keputusan. Catat pengalaman hanya bila tidak menambah risiko. Menyimpan bukti bukan kewajiban untuk memperoleh dukungan; jangan mengumpulkannya bila keselamatanmu terancam.\n\n## Mencari dukungan tanpa mengulang semua cerita\n\nPendamping dapat membantu memahami pilihan layanan, sementara tenaga profesional dapat mendukung kebutuhan kesehatan. Kamu boleh bertanya tentang cara layanan bekerja, biaya, batas kerahasiaan, dan informasi yang perlu dibagikan sebelum bercerita lebih jauh. Meminta pendamping tepercaya atau penjelasan tertulis juga merupakan pilihan.\n\nSaat mendampingi orang lain, dengarkan tanpa menyalahkan. Hindari pertanyaan yang menghakimi seperti \"mengapa tidak pergi saja?\". Tanyakan apa yang dibutuhkan dan hormati keputusan mereka. Jangan menghubungi pihak lain atau membagikan cerita tanpa persetujuan, kecuali ada kewajiban atau situasi yang perlu dijelaskan secara terbuka oleh layanan terkait.\n\n## Kamu berhak menentukan langkah berikutnya\n\nPemulihan dan pencarian dukungan tidak berjalan dengan satu pola. Kamu boleh berhenti membaca, menunda percakapan, atau kembali ketika merasa siap. Perasaan campur aduk tidak membatalkan pengalamanmu. Tanggung jawab atas kekerasan ada pada orang yang melakukannya, bukan pada orang yang mengalaminya.\n\nBila ada bahaya langsung, cari tempat yang lebih aman jika memungkinkan dan hubungi layanan darurat resmi setempat. AMANKAN tidak terhubung ke pengiriman petugas. Untuk kebutuhan yang tidak mendesak, kamu dapat melihat direktori bantuan atau pilihan konsultasi sebagai awal mengenali dukungan yang sesuai.",
                'gambar' => 'https://images.unsplash.com/photo-1544717305-2782549b5136?w=900&auto=format&fit=crop&q=80',
                'status_artikel' => 'terbit',
                'tanggal_diperbarui' => '2026-11-01 08:00:00',
            ],
            [
                'id_artikel' => 7,
                'id_admin' => 1,
                'judul_artikel' => 'Batas sehat bukan berarti tidak peduli',
                'kategori_artikel' => 'Kesehatan mental',
                'penulis' => 'Tim edukasi AMANKAN',
                'ringkasan' => 'Memahami cara menyampaikan batasan pribadi secara tenang dan asertif tanpa harus merasa bersalah kepada orang di sekitar.',
                'isi_artikel' => "## Contoh batas sederhana dalam keseharian\n\nMenetapkan batas sehat dalam relasi sering kali disalahartikan sebagai sikap menjauh. Padahal, batas yang jelas justru membantu menjaga hubungan tetap saling menghormati.\n\n- Menyampaikan ketika kamu membutuhkan waktu istirahat sebelum membalas pesan panjang.\n- Menolak permintaan yang melampaui kapasitas waktu atau tenagamu saat ini.\n- Memilih untuk tidak membahas topik pribadi yang belum siap kamu ceritakan.\n\n## Mengelola rasa sungkan\n\nRasa sungkan adalah hal wajar saat baru mulai belajar menetapkan batas. Mulailah dari kalimat singkat yang sopan namun tegas.",
                'gambar' => 'https://images.unsplash.com/photo-1455390582262-044cdead277a?w=900&auto=format&fit=crop&q=80',
                'status_artikel' => 'terbit',
                'tanggal_diperbarui' => '2026-10-20 13:45:00',
            ],
            [
                'id_artikel' => 8,
                'id_admin' => 1,
                'judul_artikel' => 'Langkah pertama mengelola keuanganmu',
                'kategori_artikel' => 'Kemandirian',
                'penulis' => 'Tim Program',
                'ringkasan' => 'Cara praktis mencatat pemasukan, memisahkan tabungan darurat, dan merencanakan kemandirian ekonomi dari nominal kecil.',
                'isi_artikel' => "## Tiga langkah awal yang mudah diterapkan\n\nMengelola keuangan pribadi merupakan salah satu fondasi penting dalam membangun rasa aman dan kemandirian.\n\n- Catat sumber pemasukan dan pengeluaran wajib bulanan dalam buku atau catatan sederhana.\n- Buat pos dana darurat terpisah meskipun dimulai dari nominal kecil setiap pekan.\n- Kenali peluang keterampilan baru yang dapat mendukung kemandirian jangka panjang.",
                'gambar' => 'https://images.unsplash.com/photo-1554224155-6726b3ff858f?w=900&auto=format&fit=crop&q=80',
                'status_artikel' => 'terbit',
                'tanggal_diperbarui' => '2026-10-18 15:20:00',
            ],
            [
                'id_artikel' => 9,
                'id_admin' => 1,
                'judul_artikel' => 'Mendampingi teman tanpa menghakimi',
                'kategori_artikel' => 'Dukungan sosial',
                'penulis' => 'Tim Edukasi',
                'ringkasan' => 'Panduan menjadi pendengar yang empatik, menjaga kerahasiaan cerita, dan tidak memaksakan keputusan kepada teman yang sedang bercerita.',
                'isi_artikel' => "## Prinsip mendengarkan secara aman\n\nSaat seorang teman mempercayakan ceritanya kepadamu, kehadiran yang tenang sering kali jauh lebih berarti daripada nasihat panjang.\n\n- Dengarkan tanpa memotong atau menyalahkan pilihan yang pernah ia ambil.\n- Tanyakan apa bentuk dukungan yang paling ia butuhkan saat ini.\n- Jaga kerahasiaan cerita dan jangan membagikannya kepada pihak lain tanpa izin.",
                'gambar' => 'https://images.unsplash.com/photo-1529156069898-49953e39b3ac?w=900&auto=format&fit=crop&q=80',
                'status_artikel' => 'terbit',
                'tanggal_diperbarui' => '2026-10-16 09:40:00',
            ],
            [
                'id_artikel' => 10,
                'id_admin' => 1,
                'judul_artikel' => 'Menjaga ruang aman di lingkungan digital',
                'kategori_artikel' => 'Relasi aman',
                'penulis' => 'Tim Edukasi',
                'ringkasan' => 'Tips dasar mengamankan akun pribadi, mengenali batas privasi daring, serta mengelola interaksi yang mengganggu di media sosial.',
                'isi_artikel' => "## Langkah perlindungan privasi dasar\n\nKeamanan di ruang digital sama pentingnya dengan keamanan di ruang fisik. Langkah pencegahan sederhana dapat membantu melindungi privasimu.\n\n- Gunakan kata sandi unik dan aktifkan verifikasi dua langkah pada akun utama.\n- Periksa kembali izin berbagi lokasi pada aplikasi di ponselmu.\n- Gunakan fitur blokir atau bisukan pada akun yang mengirimkan pesan tidak nyaman.",
                'gambar' => 'https://images.unsplash.com/photo-1516321318423-f06f85e504b3?w=900&auto=format&fit=crop&q=80',
                'status_artikel' => 'draft',
                'tanggal_diperbarui' => '2026-10-15 11:00:00',
            ],
            [
                'id_artikel' => 11,
                'id_admin' => 1,
                'judul_artikel' => 'Mengelola rasa cemas dengan teknik grounding',
                'kategori_artikel' => 'Kesejahteraan diri',
                'penulis' => 'Tim Edukasi',
                'ringkasan' => 'Latihan kesadaran pancaindra 5-4-3-2-1 untuk membantu mengembalikan fokus ke saat ini ketika pikiran terasa berputar cepat.',
                'isi_artikel' => "## Panduan latihan 5-4-3-2-1\n\nTeknik grounding 5-4-3-2-1 membantu mengarahkan kembali perhatian ke lingkungan sekitar melalui pancaindra.\n\n- Sebutkan 5 benda di sekitarmu yang dapat kamu lihat.\n- Rasakan 4 tekstur benda yang dapat kamu sentuh.\n- Dengarkan 3 suara di sekitarmu.\n- Kenali 2 aroma di udara.\n- Rasakan 1 hal positif yang sedang kamu lakukan untuk dirimu saat ini.",
                'gambar' => 'https://images.unsplash.com/photo-1506126613408-eca07ce68773?w=900&auto=format&fit=crop&q=80',
                'status_artikel' => 'draft',
                'tanggal_diperbarui' => '2026-10-12 14:30:00',
            ],
            [
                'id_artikel' => 12,
                'id_admin' => 1,
                'judul_artikel' => 'Panduan kontak layanan pendampingan daerah',
                'kategori_artikel' => 'Dukungan sosial',
                'penulis' => 'Tim Program',
                'ringkasan' => 'Informasi umum mengenai alur layanan pendampingan terpadu dan persiapan dasar sebelum menghubungi unit layanan setempat.',
                'isi_artikel' => "## Persiapan sebelum menghubungi layanan\n\nSetiap daerah memiliki jaringan layanan pendampingan yang bekerja sama untuk memberikan dukungan psikologis, sosial, maupun informasi hukum.\n\n- Pastikan kamu menghubungi dari perangkat dan tempat yang terasa aman.\n- Catat pertanyaan utama yang ingin kamu tanyakan kepada petugas layanan.\n- Ingat bahwa kamu berhak meminta penjelasan mengenai kerahasiaan data sebelum memulai sesi.",
                'gambar' => 'https://images.unsplash.com/photo-1573497620053-ea5300f94f21?w=900&auto=format&fit=crop&q=80',
                'status_artikel' => 'arsip',
                'tanggal_diperbarui' => '2026-10-10 08:30:00',
            ],
        ];
    }

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        ArtikelEdukasi::ensureSchema();

        $hasPenulis = Schema::hasColumn('artikel_edukasi', 'penulis');
        $hasRingkasan = Schema::hasColumn('artikel_edukasi', 'ringkasan');
        $hasTanggal = Schema::hasColumn('artikel_edukasi', 'tanggal_diperbarui');

        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('artikel_edukasi')->truncate();

        foreach (self::defaultArticles() as $item) {
            if (!$hasPenulis) {
                unset($item['penulis']);
            }
            if (!$hasRingkasan) {
                unset($item['ringkasan']);
            }
            if (!$hasTanggal) {
                unset($item['tanggal_diperbarui']);
            }
            DB::table('artikel_edukasi')->insert($item);
        }

        DB::statement('ALTER TABLE artikel_edukasi AUTO_INCREMENT = 13;');
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
    }
}
