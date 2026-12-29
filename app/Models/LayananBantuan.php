<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LayananBantuan extends Model
{
    use HasFactory;

    private const META_START = '<!--LAYANAN_META:';
    private const META_END = ':LAYANAN_META-->';

    protected $table = 'layanan_bantuan';
    protected $primaryKey = 'id_layanan';
    public $timestamps = false;

    protected $fillable = [
        'id_admin',
        'nama_layanan',
        'kategori_layanan',
        'deskripsi',
        'alamat',
        'nomor_telepon',
        'jam_operasional',
        'status_layanan',
    ];

    public function admin(): BelongsTo
    {
        return $this->belongsTo(Admin::class, 'id_admin', 'id_admin');
    }

    /**
     * Kode tampilan layanan (contoh: LY-001).
     */
    public function getKodeLayananAttribute(): string
    {
        return 'LY-' . str_pad((string) $this->id_layanan, 3, '0', STR_PAD_LEFT);
    }

    /**
     * Ambil metadata terstruktur yang disimpan bersama deskripsi tanpa mengubah skema tabel.
     *
     * @return array<string, string>
     */
    public function parseMeta(): array
    {
        $raw = (string) ($this->deskripsi ?? '');
        $start = strrpos($raw, self::META_START);
        if ($start === false) {
            return [];
        }

        $end = strpos($raw, self::META_END, $start + strlen(self::META_START));
        if ($end === false) {
            return [];
        }

        $json = substr(
            $raw,
            $start + strlen(self::META_START),
            $end - ($start + strlen(self::META_START))
        );

        $decoded = json_decode($json, true);

        return is_array($decoded) ? $decoded : [];
    }

    /**
     * Deskripsi layanan bersih tanpa blok metadata.
     */
    public function getKeteranganBersihAttribute(): string
    {
        $raw = (string) ($this->deskripsi ?? '');
        $start = strrpos($raw, self::META_START);
        if ($start === false) {
            return trim($raw);
        }

        return trim(substr($raw, 0, $start));
    }

    public function getWilayahAttribute(): string
    {
        $meta = $this->parseMeta();
        if (!empty($meta['wilayah'])) {
            return (string) $meta['wilayah'];
        }

        $alamat = (string) ($this->alamat ?? '');
        foreach (['Bandung Barat', 'Bandung', 'Cimahi', 'Garut', 'Tasikmalaya'] as $kota) {
            if (stripos($alamat, $kota) !== false) {
                return $kota;
            }
        }

        return 'Lainnya';
    }

    public function getProvinsiAttribute(): string
    {
        $provinsi = $this->parseMeta()['provinsi'] ?? null;
        if ($provinsi) {
            return $provinsi;
        }

        return in_array($this->wilayah, ['Bandung', 'Bandung Barat', 'Cimahi', 'Garut', 'Tasikmalaya'], true)
            ? 'Jawa Barat' : 'Belum ditentukan';
    }

    public function getKontakTersamarAttribute(): string
    {
        // Data lama dapat berisi nomor yang belum disamarkan.
        $kontak = trim($this->kontak_simulasi);

        return preg_match('/^DUMMY-[A-Z]{2,6}-\d{2}\s*(?:·\s*)?[0-9xX()* -]*[xX*]{2,}[ -]*\d{0,2}$/D', $kontak)
            ? $kontak : 'Kontak disamarkan';
    }

    public function getKontakSimulasiAttribute(): string
    {
        $meta = $this->parseMeta();
        if (!empty($meta['kontak_simulasi'])) {
            return (string) $meta['kontak_simulasi'];
        }

        return (string) ($this->nomor_telepon ?? '');
    }

    /**
     * Pecah kontak simulasi menjadi baris utama (kode/prefix) & subbaris (nomor) untuk tabel A12.
     *
     * @return array{primary: string, secondary: string}
     */
    public function getKontakDisplayPartsAttribute(): array
    {
        $full = trim($this->kontak_simulasi);
        if (str_contains($full, '·')) {
            [$left, $right] = array_map('trim', explode('·', $full, 2));

            return ['primary' => $left, 'secondary' => $right];
        }

        return [
            'primary' => $full !== '' ? $full : (string) $this->nomor_telepon,
            'secondary' => '',
        ];
    }

    public function getSumberInformasiAttribute(): string
    {
        $meta = $this->parseMeta();

        return (string) ($meta['sumber_informasi'] ?? 'Dokumen simulasi AMANKAN');
    }

    public function getTanggalPemeriksaanAttribute(): string
    {
        $meta = $this->parseMeta();

        return (string) ($meta['tanggal_pemeriksaan'] ?? '');
    }

    public function getPemeriksaAttribute(): string
    {
        $meta = $this->parseMeta();

        return (string) ($meta['pemeriksa'] ?? 'Admin layanan (contoh)');
    }

    /**
     * Status tampilan untuk Admin: aktif | perlu_pemeriksaan | arsip.
     */
    public function getStatusKeyAttribute(): string
    {
        if ($this->status_layanan === 'aktif') {
            return 'aktif';
        }

        $meta = $this->parseMeta();
        $detail = $meta['status_detail'] ?? '';

        return $detail === 'perlu_pemeriksaan' ? 'perlu_pemeriksaan' : 'arsip';
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status_key) {
            'aktif' => 'Aktif',
            'perlu_pemeriksaan' => 'Perlu pemeriksaan',
            default => 'Diarsipkan',
        };
    }

    public static function composeDeskripsi(?string $keterangan, array $meta): string
    {
        $clean = trim((string) ($keterangan ?? ''));
        $json = json_encode($meta, JSON_UNESCAPED_UNICODE);

        return ($clean !== '' ? $clean . "\n\n" : '') . self::META_START . $json . self::META_END;
    }

    /**
     * Ekstrak nilai maksimal 20 karakter untuk kolom varchar(20) nomor_telepon di database.
     */
    public static function extractNomorTeleponForDb(string $kontakSimulasi): string
    {
        $trimmed = trim($kontakSimulasi);
        if (str_contains($trimmed, '·')) {
            $parts = array_map('trim', explode('·', $trimmed, 2));
            $candidate = $parts[1] !== '' ? $parts[1] : $parts[0];
        } else {
            $candidate = $trimmed;
        }

        return mb_substr($candidate, 0, 20);
    }
}
