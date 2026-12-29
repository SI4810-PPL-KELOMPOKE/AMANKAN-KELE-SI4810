<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Pengguna extends Authenticatable
{
    use HasFactory;

    protected $table = 'pengguna';

    protected $primaryKey = 'id_pengguna';

    public $timestamps = false;

    protected $rememberTokenName = null;

    protected $fillable = [
        'nama_pengguna',
        'email',
        'kata_sandi',
        'nomor_hp',
    ];

    protected $hidden = [
        'kata_sandi',
    ];

    /**
     * Kolom hash kata sandi pada tabel pengguna.
     */
    public function getAuthPassword()
    {
        return $this->kata_sandi;
    }

    /**
     * Tabel pengguna tidak menggunakan kolom remember_token.
     */
    public function getRememberTokenName()
    {
        return null;
    }

    /**
     * Nama panggilan / nama depan pengguna (contoh: "Nara").
     */
    public function getNamaDepanAttribute(): string
    {
        $nama = trim((string) ($this->nama_pengguna ?? 'Nara'));
        if ($nama === '') {
            return 'Nara';
        }
        $parts = preg_split('/\s+/', $nama);
        return $parts[0] ?? $nama;
    }

    /**
     * Inisial 2 huruf untuk avatar profil (contoh: "NR" untuk Nara).
     */
    public function getInisialAttribute(): string
    {
        $nama = trim((string) ($this->nama_pengguna ?? 'Nara'));
        if ($nama === '') {
            return 'NR';
        }
        if (strtolower($nama) === 'nara') {
            return 'NR';
        }
        $parts = array_values(array_filter(preg_split('/\s+/', $nama)));
        if (count($parts) >= 2) {
            return strtoupper(substr($parts[0], 0, 1) . substr($parts[1], 0, 1));
        }
        return strtoupper(substr($nama, 0, 2));
    }

    // Relasi ke laporan kekerasan
    public function laporanKekerasan(): HasMany
    {
        return $this->hasMany(
            LaporanKekerasan::class,
            'id_pengguna',
            'id_pengguna'
        );
    }

    // Relasi ke pendaftaran program pemberdayaan
    public function pendaftaranProgram(): HasMany
    {
        return $this->hasMany(
            PendaftaranProgram::class,
            'id_pengguna',
            'id_pengguna'
        );
    }

    // Relasi ke permintaan konsultasi psikologis
    public function permintaanKonsultasi(): HasMany
    {
        return $this->hasMany(
            PermintaanKonsultasi::class,
            'id_pengguna',
            'id_pengguna'
        );
    }

    // Relasi ke lamaran lowongan kerja
    public function lamaranLowongan(): HasMany
    {
        return $this->hasMany(
            PendaftaranLowongan::class,
            'id_pengguna',
            'id_pengguna'
        );
    }
}
