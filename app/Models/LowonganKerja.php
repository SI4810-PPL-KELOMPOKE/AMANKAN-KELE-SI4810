<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LowonganKerja extends Model
{
    use HasFactory;

    public const DRAFT_MARKER = '[DRAF]';

    protected $table = 'lowongan_kerja';
    protected $primaryKey = 'id_lowongan';
    public $timestamps = false;

    protected $fillable = [
        'id_admin',
        'judul_lowongan',
        'nama_perusahaan',
        'deskripsi_pekerjaan',
        'persyaratan',
        'lokasi_kerja',
        'batas_pendaftaran',
        'status_lowongan',
    ];

    protected $casts = [
        'batas_pendaftaran' => 'date',
    ];

    public function admin(): BelongsTo
    {
        return $this->belongsTo(Admin::class, 'id_admin', 'id_admin');
    }

    public function pendaftaran(): HasMany
    {
        return $this->hasMany(PendaftaranLowongan::class, 'id_lowongan', 'id_lowongan');
    }

    /**
     * Kode tampilan lowongan (contoh: LW-001).
     */
    public function getKodeLowonganAttribute(): string
    {
        return 'LW-' . str_pad((string) $this->id_lowongan, 3, '0', STR_PAD_LEFT);
    }

    /**
     * Apakah lowongan ini berstatus draf (disimpan dengan status_lowongan = ditutup + penanda [DRAF]).
     */
    public function getIsDrafAttribute(): bool
    {
        return $this->status_lowongan !== 'dibuka'
            && str_starts_with(ltrim((string) $this->deskripsi_pekerjaan), self::DRAFT_MARKER);
    }

    /**
     * Status tampilan untuk Admin: aktif | draf | ditutup.
     */
    public function getStatusKeyAttribute(): string
    {
        if ($this->status_lowongan === 'dibuka') {
            return 'aktif';
        }

        return $this->is_draf ? 'draf' : 'ditutup';
    }

    /**
     * Label status tampilan Admin (Aktif / Draf / Ditutup).
     */
    public function getStatusLabelAttribute(): string
    {
        return match ($this->status_key) {
            'aktif' => 'Aktif',
            'draf' => 'Draf',
            default => 'Ditutup',
        };
    }

    /**
     * Apakah lowongan masih dibuka untuk pendaftaran pengguna.
     */
    public function getIsMasihDibukaAttribute(): bool
    {
        if ($this->status_lowongan !== 'dibuka') {
            return false;
        }

        if (empty($this->batas_pendaftaran)) {
            return true;
        }

        return Carbon::parse($this->batas_pendaftaran)->endOfDay()->gte(Carbon::now());
    }

    /**
     * Urai metadata terstruktur dari deskripsi_pekerjaan.
     *
     * @return array{deskripsi: string, benefit: string, kontak: string}
     */
    public function parseDeskripsiParts(): array
    {
        $raw = (string) ($this->deskripsi_pekerjaan ?? '');
        $raw = ltrim($raw);
        if (str_starts_with($raw, self::DRAFT_MARKER)) {
            $raw = ltrim(substr($raw, strlen(self::DRAFT_MARKER)));
        }

        $benefit = '';
        $kontak = '';

        if (preg_match('/\n\nKontak rekrutmen:\s*(.+)$/s', $raw, $m)) {
            $kontak = trim($m[1]);
            $raw = trim(substr($raw, 0, -strlen($m[0])));
        }

        if (preg_match('/\n\nBenefit:\n(.+)$/s', $raw, $m)) {
            $benefit = trim($m[1]);
            $raw = trim(substr($raw, 0, -strlen($m[0])));
        }

        return [
            'deskripsi' => trim($raw),
            'benefit' => $benefit,
            'kontak' => $kontak,
        ];
    }

    public function getDeskripsiIntiAttribute(): string
    {
        return $this->parseDeskripsiParts()['deskripsi'];
    }

    public function getBenefitAttribute(): string
    {
        return $this->parseDeskripsiParts()['benefit'];
    }

    public function getKontakRekrutmenAttribute(): string
    {
        return $this->parseDeskripsiParts()['kontak'];
    }

    /**
     * Susun kolom deskripsi_pekerjaan dari bagian inti, benefit, kontak, dan status draf.
     */
    public static function composeDeskripsiPekerjaan(
        string $deskripsi,
        ?string $benefit = null,
        ?string $kontak = null,
        bool $isDraft = false
    ): string {
        $text = trim($deskripsi);

        if (!empty(trim((string) $benefit))) {
            $text .= "\n\nBenefit:\n" . trim((string) $benefit);
        }

        if (!empty(trim((string) $kontak))) {
            $text .= "\n\nKontak rekrutmen: " . trim((string) $kontak);
        }

        if ($isDraft) {
            $text = self::DRAFT_MARKER . "\n" . $text;
        }

        return $text;
    }

    /**
     * Susun kolom lokasi_kerja: "<Lokasi> · <Kategori> · <Jenis>".
     */
    public static function composeLokasiKerja(string $lokasi, string $kategori, string $jenis): string
    {
        $combined = trim($lokasi) . ' · ' . trim($kategori) . ' · ' . trim($jenis);

        return mb_substr($combined, 0, 150);
    }

    /**
     * Urai lokasi_kerja menjadi [lokasi, kategori, jenis].
     *
     * @return array{lokasi: string, kategori: string, jenis: string}
     */
    public function parseLokasiParts(): array
    {
        $raw = trim((string) ($this->lokasi_kerja ?? ''));
        $parts = array_values(array_filter(array_map('trim', explode('·', $raw))));

        $jenis = 'Penuh waktu';
        if (!empty($parts)) {
            $lastLower = strtolower(end($parts));
            if (in_array($lastLower, ['penuh waktu', 'paruh waktu', 'kontrak'], true)) {
                $jenis = array_pop($parts);
            }
        }

        $kategori = 'Administrasi';
        if (count($parts) >= 2) {
            $kategori = array_pop($parts);
        } elseif (!empty($this->judul_lowongan)) {
            $judulLower = strtolower($this->judul_lowongan);
            if (str_contains($judulLower, 'produksi') || str_contains($judulLower, 'kriya')) {
                $kategori = 'Produksi';
            } elseif (str_contains($judulLower, 'toko') || str_contains($judulLower, 'acara')) {
                $kategori = 'Operasional';
            }
        }

        $lokasi = !empty($parts) ? implode(' · ', $parts) : ($raw ?: '-');

        return [
            'lokasi' => $lokasi,
            'kategori' => $kategori,
            'jenis' => $jenis,
        ];
    }

    public function getJenisPekerjaanAttribute(): string
    {
        return $this->parseLokasiParts()['jenis'];
    }

    public function getKategoriPekerjaanAttribute(): string
    {
        return $this->parseLokasiParts()['kategori'];
    }

    public function getLokasiRingkasAttribute(): string
    {
        return $this->parseLokasiParts()['lokasi'];
    }

    /**
     * Format tanggal batas pendaftaran dalam bahasa Indonesia.
     */
    public function getBatasPendaftaranLabelAttribute(): string
    {
        if (empty($this->batas_pendaftaran)) {
            return '-';
        }

        return Carbon::parse($this->batas_pendaftaran)
            ->locale('id')
            ->translatedFormat('j F Y');
    }
}
