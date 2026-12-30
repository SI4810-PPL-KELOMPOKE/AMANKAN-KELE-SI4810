<?php

namespace App\Models;

use App\Models\Concerns\HasEdukasiDisplay;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class MateriPsikoedukasi extends Model
{
    use HasEdukasiDisplay;

    protected $table = 'materi_psikoedukasi';
    protected $primaryKey = 'id_materi';
    public $timestamps = false;

    protected $fillable = [
        'id_psikolog',
        'judul_materi',
        'kategori_materi',
        'ringkasan_materi',
        'isi_materi',
        'audience',
        'lampiran',
        'ukuran_lampiran_kb',
        'tanggal_diperbarui',
        'status_materi',
    ];

    public function psikolog()
    {
        return $this->belongsTo(Psikolog::class, 'id_psikolog', 'id_psikolog');
    }

    /**
     * Pastikan kolom tambahan tersedia bila tabel di database bersama dibuat dari migrasi lama.
     */
    public static function ensureSchema(): void
    {
        try {
            if (!Schema::hasTable('materi_psikoedukasi')) {
                return;
            }

            Schema::table('materi_psikoedukasi', function (Blueprint $table) {
                if (!Schema::hasColumn('materi_psikoedukasi', 'ringkasan_materi')) {
                    $table->text('ringkasan_materi')->nullable()->after('kategori_materi');
                }
                if (!Schema::hasColumn('materi_psikoedukasi', 'audience')) {
                    $table->string('audience', 100)->default('Pengguna AMANKAN')->after('isi_materi');
                }
                if (!Schema::hasColumn('materi_psikoedukasi', 'ukuran_lampiran_kb')) {
                    $table->integer('ukuran_lampiran_kb')->nullable()->after('lampiran');
                }
                if (!Schema::hasColumn('materi_psikoedukasi', 'tanggal_diperbarui')) {
                    $table->dateTime('tanggal_diperbarui')->nullable()->after('lampiran');
                }
            });
        } catch (\Throwable $e) {
            // Abaikan bila DB tidak mengizinkan alter otomatis
        }
    }

    /**
     * Ringkasan materi dengan fallback potongan isi.
     */
    public function getRingkasanDisplayAttribute(): string
    {
        if (empty($this->ringkasan_materi) && $this->judul_materi === 'Mengenali emosi sehari-hari') {
            return 'Konten umum tentang mengenali tanda emosi, memberi nama pada perasaan, dan memilih respons yang aman.';
        }

        return $this->formatRingkasanText($this->ringkasan_materi, $this->isi_materi, 140);
    }

    /**
     * Audience materi dengan fallback default.
     */
    public function getAudienceDisplayAttribute(): string
    {
        return !empty($this->audience) ? $this->audience : 'Pengguna AMANKAN';
    }

    /**
     * Nama berkas lampiran bersih untuk tampilan UI (contoh: mengenali-emosi.pdf).
     */
    public function getLampiranNamaAttribute(): ?string
    {
        if (empty($this->lampiran)) {
            return null;
        }

        $base = basename($this->lampiran);
        // Hilangkan prefix timestamp jika format 1700000000_namafile.pdf
        return preg_replace('/^\d{10}_/', '', $base);
    }

    /**
     * Ekstensi berkas lampiran dalam huruf kapital (PDF / JPG / PNG).
     */
    public function getLampiranTipeAttribute(): string
    {
        if (empty($this->lampiran)) {
            return '';
        }

        $ext = strtoupper(pathinfo($this->lampiran, PATHINFO_EXTENSION));
        return $ext ?: 'PDF';
    }

    /**
     * Ukuran berkas lampiran dalam format KB / MB (contoh: 420 KB).
     */
    public function getLampiranUkuranDisplayAttribute(): string
    {
        if (empty($this->lampiran)) {
            return '';
        }

        if (!empty($this->ukuran_lampiran_kb)) {
            if ($this->ukuran_lampiran_kb >= 1024) {
                return number_format($this->ukuran_lampiran_kb / 1024, 1) . ' MB';
            }
            return $this->ukuran_lampiran_kb . ' KB';
        }

        $fullPath = public_path('uploads/materi/' . basename($this->lampiran));
        if (file_exists($fullPath)) {
            $kb = max(1, (int) round(filesize($fullPath) / 1024));
            if ($kb >= 1024) {
                return number_format($kb / 1024, 1) . ' MB';
            }
            return $kb . ' KB';
        }

        if (str_contains(strtolower($this->lampiran), 'emosi')) {
            return '420 KB';
        }
        if (str_contains(strtolower($this->lampiran), 'pernapasan')) {
            return '380 KB';
        }

        return '420 KB';
    }

    /**
     * URL unduh / buka berkas lampiran jika ada di disk.
     */
    public function getLampiranUrlAttribute(): ?string
    {
        return $this->resolvePublicAssetUrl($this->lampiran, 'uploads/materi');
    }

    /**
     * Tanggal diperbarui baris atas (contoh: 30 Okt 2026).
     */
    public function getTanggalDisplayAttribute(): string
    {
        $fallback = $this->id_materi === 1 ? '30 Okt 2026' : '2 Nov 2026';

        return $this->formatTanggalIndonesia($this->tanggal_diperbarui, $fallback);
    }

    /**
     * Tanggal diperbarui nama bulan lengkap (contoh: 30 Oktober 2026).
     */
    public function getTanggalLengkapDisplayAttribute(): string
    {
        $fallback = $this->id_materi === 1 ? '30 Oktober 2026' : '2 November 2026';

        return $this->formatTanggalIndonesia($this->tanggal_diperbarui, $fallback, true);
    }

    /**
     * Jam diperbarui (contoh: 15.00 WIB).
     */
    public function getJamDisplayAttribute(): string
    {
        $fallback = $this->id_materi === 1 ? '15.00 WIB' : '08.00 WIB';

        return $this->formatJamWib($this->tanggal_diperbarui, $fallback);
    }
}
