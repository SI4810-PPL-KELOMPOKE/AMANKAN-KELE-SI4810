<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PermintaanKonsultasi extends Model
{
    // Status yang masih memakai kuota jadwal
    public const STATUS_AKTIF = ['menunggu', 'disetujui'];

    // Label status untuk tampilan pengguna
    public const LABEL_STATUS = [
        'menunggu' => 'Menunggu',
        'disetujui' => 'Terkonfirmasi',
        'ditolak' => 'Ditolak',
        'selesai' => 'Selesai',
        'dibatalkan' => 'Dibatalkan',
    ];

    public const LABEL_METODE = [
        'online' => 'Daring',
        'tatap_muka' => 'Tatap muka',
    ];

    protected $table = 'permintaan_konsultasi';

    protected $primaryKey = 'id_permintaan';

    public $timestamps = false;

    protected $fillable = [
        'id_pengguna',
        'id_jadwal',
        'jenis_konsultasi',
        'deskripsi_konsultasi',
        'status_permintaan',
    ];

    public function jadwal()
    {
        return $this->belongsTo(JadwalKonsultasi::class, 'id_jadwal', 'id_jadwal');
    }

    public function pengguna()
    {
        return $this->belongsTo(Pengguna::class, 'id_pengguna', 'id_pengguna');
    }

    public function catatan()
    {
        return $this->hasOne(CatatanKonsultasi::class, 'id_permintaan', 'id_permintaan');
    }

    // Contoh: KSL-2026-0086
    public function getKodeAttribute(): string
    {
        $tahun = $this->jadwal
            ? date('Y', strtotime($this->jadwal->tanggal_konsultasi))
            : date('Y');

        return 'KSL-' . $tahun . '-' . str_pad($this->id_permintaan, 4, '0', STR_PAD_LEFT);
    }

    // Alias yang dipakai di dashboard psikolog, contoh: P-0086
    public function getAliasAttribute(): string
    {
        return 'P-' . str_pad($this->id_permintaan, 4, '0', STR_PAD_LEFT);
    }

    public function getLabelStatusAttribute(): string
    {
        return self::LABEL_STATUS[$this->status_permintaan] ?? ucfirst($this->status_permintaan);
    }

    public function getLabelMetodeAttribute(): string
    {
        return self::LABEL_METODE[$this->jenis_konsultasi] ?? ucfirst($this->jenis_konsultasi);
    }

    // Topik = baris pertama deskripsi_konsultasi
    public function getTopikAttribute(): string
    {
        return strtok((string) $this->deskripsi_konsultasi, "\n") ?: '-';
    }

    public function bisaDibatalkan(): bool
    {
        return in_array($this->status_permintaan, self::STATUS_AKTIF, true)
            && $this->jadwal
            && ! $this->jadwal->sudahLewat();
    }
}
