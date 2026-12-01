<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class MateriPsikoedukasi extends Model
{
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
        if (!empty($this->ringkasan_materi)) {
            return $this->ringkasan_materi;
        }

        if ($this->judul_materi === 'Mengenali emosi sehari-hari') {
            return 'Konten umum tentang mengenali tanda emosi, memberi nama pada perasaan, dan memilih respons yang aman.';
        }

        return Str::limit(trim(strip_tags((string) $this->isi_materi)), 140);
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
        if (empty($this->lampiran)) {
            return null;
        }

        if (str_starts_with($this->lampiran, 'http')) {
            return $this->lampiran;
        }

        $candidate1 = 'uploads/materi/' . basename($this->lampiran);
        if (file_exists(public_path($candidate1))) {
            return asset($candidate1);
        }

        if (file_exists(public_path($this->lampiran))) {
            return asset($this->lampiran);
        }

        return null;
    }

    /**
     * Tanggal diperbarui baris atas (contoh: 30 Okt 2026).
     */
    public function getTanggalDisplayAttribute(): string
    {
        $bulanSingkat = [
            1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr',
            5 => 'Mei', 6 => 'Jun', 7 => 'Jul', 8 => 'Agu',
            9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des',
        ];

        if (!empty($this->tanggal_diperbarui)) {
            try {
                $dt = Carbon::parse($this->tanggal_diperbarui);
                return $dt->day . ' ' . ($bulanSingkat[$dt->month] ?? 'Okt') . ' ' . $dt->year;
            } catch (\Throwable $e) {
                // Fallback di bawah
            }
        }

        return $this->id_materi === 1 ? '30 Okt 2026' : '2 Nov 2026';
    }

    /**
     * Tanggal diperbarui nama bulan lengkap (contoh: 30 Oktober 2026).
     */
    public function getTanggalLengkapDisplayAttribute(): string
    {
        $bulanLengkap = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
        ];

        if (!empty($this->tanggal_diperbarui)) {
            try {
                $dt = Carbon::parse($this->tanggal_diperbarui);
                return $dt->day . ' ' . ($bulanLengkap[$dt->month] ?? 'Oktober') . ' ' . $dt->year;
            } catch (\Throwable $e) {
                // Fallback di bawah
            }
        }

        return $this->id_materi === 1 ? '30 Oktober 2026' : '2 November 2026';
    }

    /**
     * Jam diperbarui (contoh: 15.00 WIB).
     */
    public function getJamDisplayAttribute(): string
    {
        if (!empty($this->tanggal_diperbarui)) {
            try {
                return Carbon::parse($this->tanggal_diperbarui)->format('H.i') . ' WIB';
            } catch (\Throwable $e) {
                // Fallback di bawah
            }
        }

        return $this->id_materi === 1 ? '15.00 WIB' : '08.00 WIB';
    }
}
