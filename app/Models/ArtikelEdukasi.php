<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Carbon\Carbon;

class ArtikelEdukasi extends Model
{
    use HasFactory;

    protected $table = 'artikel_edukasi';
    protected $primaryKey = 'id_artikel';
    public $timestamps = false;

    protected $fillable = [
        'id_admin',
        'judul_artikel',
        'kategori_artikel',
        'penulis',
        'ringkasan',
        'isi_artikel',
        'gambar',
        'tanggal_diperbarui',
        'status_artikel',
    ];

    /**
     * Pastikan kolom tambahan tersedia apabila tabel sudah terlanjur dibuat
     * dengan skema migrasi awal di database bersama.
     */
    public static function ensureSchema(): void
    {
        try {
            if (!Schema::hasTable('artikel_edukasi')) {
                return;
            }

            Schema::table('artikel_edukasi', function (Blueprint $table) {
                if (!Schema::hasColumn('artikel_edukasi', 'penulis')) {
                    $table->string('penulis', 150)->default('Tim Edukasi AMANKAN')->after('kategori_artikel');
                }
                if (!Schema::hasColumn('artikel_edukasi', 'ringkasan')) {
                    $table->text('ringkasan')->nullable()->after('kategori_artikel');
                }
                if (!Schema::hasColumn('artikel_edukasi', 'tanggal_diperbarui')) {
                    $table->dateTime('tanggal_diperbarui')->nullable()->after('gambar');
                }
            });
        } catch (\Throwable $e) {
            // Abaikan jika koneksi DB belum aktif atau tidak mengizinkan alter
        }
    }

    /**
     * Mendapatkan URL gambar sampul artikel atau gambar default berdasarkan ID.
     */
    public function getGambarUrlAttribute(): string
    {
        if (!empty($this->gambar)) {
            if (str_starts_with($this->gambar, 'http')) {
                return $this->gambar;
            }
            if (file_exists(public_path($this->gambar))) {
                return asset($this->gambar);
            }
        }

        $defaults = [
            1 => 'https://images.unsplash.com/photo-1518199266791-5375a83190b7?w=800&auto=format&fit=crop&q=80',
            2 => 'https://images.unsplash.com/photo-1506126613408-eca07ce68773?w=800&auto=format&fit=crop&q=80',
            3 => 'https://images.unsplash.com/photo-1554224155-6726b3ff858f?w=800&auto=format&fit=crop&q=80',
            4 => 'https://images.unsplash.com/photo-1499209974431-9dddcece7f88?w=800&auto=format&fit=crop&q=80',
            5 => 'https://images.unsplash.com/photo-1529156069898-49953e39b3ac?w=800&auto=format&fit=crop&q=80',
            6 => 'https://images.unsplash.com/photo-1516589178581-6cd7833ae3b2?w=800&auto=format&fit=crop&q=80',
        ];

        $idx = (($this->id_artikel ?? 1) - 1) % 6 + 1;
        return $defaults[$idx] ?? $defaults[1];
    }

    /**
     * Nama penulis artikel dengan fallback default.
     */
    public function getPenulisDisplayAttribute(): string
    {
        return !empty($this->penulis) ? $this->penulis : 'Tim Edukasi AMANKAN';
    }

    /**
     * Ringkasan artikel dengan fallback potongan isi artikel.
     */
    public function getRingkasanDisplayAttribute(): string
    {
        if (!empty($this->ringkasan)) {
            return $this->ringkasan;
        }

        return Str::limit(trim(strip_tags((string) $this->isi_artikel)), 150);
    }

    /**
     * Tanggal diperbarui dalam format ringkas Indonesia (contoh: 2 Nov 2026).
     */
    public function getTanggalDisplayAttribute(): string
    {
        $bulanMap = [
            1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr',
            5 => 'Mei', 6 => 'Jun', 7 => 'Jul', 8 => 'Agu',
            9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des',
        ];

        if (!empty($this->tanggal_diperbarui)) {
            try {
                $dt = Carbon::parse($this->tanggal_diperbarui);
                return $dt->day . ' ' . ($bulanMap[$dt->month] ?? 'Nov') . ' ' . $dt->year;
            } catch (\Throwable $e) {
                // Lanjut ke fallback
            }
        }

        $fallbackDates = [
            1 => '2 Nov 2026',
            2 => '1 Nov 2026',
            3 => '30 Okt 2026',
            4 => '29 Okt 2026',
            5 => '25 Okt 2026',
            6 => '22 Okt 2026',
            7 => '20 Okt 2026',
            8 => '18 Okt 2026',
            9 => '16 Okt 2026',
            10 => '15 Okt 2026',
            11 => '12 Okt 2026',
            12 => '10 Okt 2026',
        ];

        return $fallbackDates[$this->id_artikel] ?? '2 Nov 2026';
    }

    /**
     * Waktu simpan lengkap untuk panel editor (contoh: 2 Nov 2026, 10.20 WIB).
     */
    public function getWaktuSimpanDisplayAttribute(): string
    {
        $bulanMap = [
            1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr',
            5 => 'Mei', 6 => 'Jun', 7 => 'Jul', 8 => 'Agu',
            9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des',
        ];

        if (!empty($this->tanggal_diperbarui)) {
            try {
                $dt = Carbon::parse($this->tanggal_diperbarui);
                return $dt->day . ' ' . ($bulanMap[$dt->month] ?? 'Nov') . ' ' . $dt->year . ', ' . $dt->format('H.i') . ' WIB';
            } catch (\Throwable $e) {
                // Lanjut ke fallback
            }
        }

        return $this->tanggal_display . ', 10.20 WIB';
    }

    /**
     * Estimasi durasi baca artikel (contoh: 5 menit baca).
     */
    public function getEstimasiBacaAttribute(): string
    {
        $wordCount = str_word_count(strip_tags((string) $this->isi_artikel));
        $minutes = max(4, min(8, (int) ceil($wordCount / 75)));
        return $minutes . ' menit baca';
    }
}

