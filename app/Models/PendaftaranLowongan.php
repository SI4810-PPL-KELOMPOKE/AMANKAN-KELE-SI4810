<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PendaftaranLowongan extends Model
{
    use HasFactory;

    protected $table = 'pendaftaran_lowongan';
    protected $primaryKey = 'id_lamaran';
    public $timestamps = false;

    protected $fillable = [
        'id_lowongan',
        'id_pengguna',
        'tanggal_daftar',
        'pendidikan_terakhir',
        'pengalaman_kerja',
        'berkas_cv',
        'status_lamaran',
    ];

    protected $casts = [
        'tanggal_daftar' => 'date',
    ];

    public function lowongan(): BelongsTo
    {
        return $this->belongsTo(LowonganKerja::class, 'id_lowongan', 'id_lowongan');
    }

    public function pengguna(): BelongsTo
    {
        return $this->belongsTo(Pengguna::class, 'id_pengguna', 'id_pengguna');
    }

    /**
     * Kode lamaran tampil (contoh: LM-0042).
     */
    public function getKodeLamaranAttribute(): string
    {
        return 'LM-' . str_pad((string) $this->id_lamaran, 4, '0', STR_PAD_LEFT);
    }

    /**
     * Nama berkas CV yang bersih tanpa prefix timestamp.
     */
    public function getNamaBerkasCvAttribute(): string
    {
        if (empty($this->berkas_cv)) {
            return '-';
        }

        $base = basename((string) $this->berkas_cv);

        return preg_replace('/^\d{10}_/', '', $base) ?: $base;
    }

    /**
     * Label status lamaran ramah pengguna sesuai UI U25.
     */
    public function getStatusLabelAttribute(): string
    {
        return match ($this->status_lamaran) {
            'diseleksi' => 'Ditinjau',
            'diterima' => 'Diterima',
            'ditolak' => 'Tidak lolos',
            default => 'Diterima sistem',
        };
    }

    /**
     * Tanggal pengajuan terformat dalam bahasa Indonesia.
     */
    public function getTanggalDaftarLabelAttribute(): string
    {
        if (empty($this->tanggal_daftar)) {
            return '-';
        }

        return Carbon::parse($this->tanggal_daftar)
            ->locale('id')
            ->translatedFormat('j F Y');
    }
}
