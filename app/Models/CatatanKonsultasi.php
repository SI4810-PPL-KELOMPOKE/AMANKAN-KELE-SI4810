<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CatatanKonsultasi extends Model
{
    /**
     * Bagian isi catatan. Disimpan berurutan di kolom isi_catatan dengan
     * judul per bagian, sedangkan rencana tindak lanjut di kolom tindak_lanjut.
     */
    public const BAGIAN_ISI = [
        'observasi' => 'Observasi',
        'ringkasan' => 'Ringkasan sesi',
        'intervensi' => 'Intervensi',
    ];

    protected $table = 'catatan_konsultasi';

    protected $primaryKey = 'id_catatan';

    public $timestamps = false;

    protected $fillable = [
        'id_permintaan',
        'id_psikolog',
        'isi_catatan',
        'tindak_lanjut',
        'tanggal_catatan',
    ];

    public function permintaan()
    {
        return $this->belongsTo(PermintaanKonsultasi::class, 'id_permintaan', 'id_permintaan');
    }

    public function psikolog()
    {
        return $this->belongsTo(Psikolog::class, 'id_psikolog', 'id_psikolog');
    }

    /**
     * Menggabungkan observasi, ringkasan, dan intervensi menjadi isi_catatan.
     */
    public static function susunIsi(array $data): string
    {
        $bagian = [];
        foreach (self::BAGIAN_ISI as $kunci => $judul) {
            $bagian[] = $judul . ":\n" . trim((string) ($data[$kunci] ?? ''));
        }

        return implode("\n\n", $bagian);
    }

    /**
     * Memecah isi_catatan kembali per bagian. Catatan lama yang belum
     * memakai format ini dianggap sebagai ringkasan sesi.
     */
    public function bagianIsi(): array
    {
        $isi = (string) $this->isi_catatan;
        $hasil = array_fill_keys(array_keys(self::BAGIAN_ISI), '');

        $judul = array_map(fn ($j) => preg_quote($j, '/'), array_values(self::BAGIAN_ISI));
        $pola = '/^(' . implode('|', $judul) . '):\R/m';

        if (! preg_match($pola, $isi)) {
            $hasil['ringkasan'] = trim($isi);

            return $hasil;
        }

        $potongan = preg_split($pola, $isi, -1, PREG_SPLIT_DELIM_CAPTURE | PREG_SPLIT_NO_EMPTY);
        $kunciDariJudul = array_flip(self::BAGIAN_ISI);

        for ($i = 0; $i < count($potongan); $i++) {
            $teks = $potongan[$i];
            if (isset($kunciDariJudul[$teks]) && isset($potongan[$i + 1])) {
                $hasil[$kunciDariJudul[$teks]] = trim($potongan[$i + 1]);
                $i++;
            }
        }

        return $hasil;
    }

    // Contoh: KSL-2026-0079
    public static function kodeSesi(PermintaanKonsultasi $permintaan): string
    {
        $tahun = $permintaan->jadwal
            ? date('Y', strtotime($permintaan->jadwal->tanggal_konsultasi))
            : date('Y');

        return 'KSL-' . $tahun . '-' . str_pad($permintaan->id_permintaan, 4, '0', STR_PAD_LEFT);
    }

    // Contoh: P-0079 (alias yang dipakai di ruang psikolog)
    public static function aliasSesi(PermintaanKonsultasi $permintaan): string
    {
        return 'P-' . str_pad($permintaan->id_permintaan, 4, '0', STR_PAD_LEFT);
    }
}
