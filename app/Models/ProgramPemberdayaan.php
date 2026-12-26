<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProgramPemberdayaan extends Model
{
    use HasFactory;

    protected $table = 'program_pemberdayaan';

    protected $primaryKey = 'id_program';

    public $timestamps = false;

    protected $fillable = [
        'id_admin',
        'nama_program',
        'jenis_program',
        'fasilitator',
        'deskripsi',
        'syarat_peserta',
        'tanggal_mulai',
        'tanggal_selesai',
        'waktu_mulai',
        'waktu_selesai',
        'metode_program',
        'lokasi_program',
        'link_webinar',
        'kapasitas',
        'tenggat_pendaftaran',
        'status_program',
    ];

    protected $casts = [
        'tanggal_mulai' => 'date',
        'tanggal_selesai' => 'date',
        'tenggat_pendaftaran' => 'datetime',
        'kapasitas' => 'integer',
    ];

    /**
     * Relasi ke data pendaftaran peserta.
     */
    public function pendaftaran()
    {
        return $this->hasMany(
            PendaftaranProgram::class,
            'id_program',
            'id_program'
        );
    }

    public function pendaftar()
    {
        return $this->hasMany(
            PendaftaranProgram::class,
            'id_program',
            'id_program'
        );
    }

    /**
     * Jumlah peserta berstatus diterima.
     */
    public function getPesertaDiterimaAttribute(): int
    {
        if (isset($this->attributes['diterima_count'])) {
            return (int) $this->attributes['diterima_count'];
        }

        return $this->pendaftaran()
            ->where('status_pendaftaran', 'diterima')
            ->count();
    }

    /**
     * Jumlah peserta berstatus menunggu.
     */
    public function getPesertaMenungguAttribute(): int
    {
        if (isset($this->attributes['menunggu_count'])) {
            return (int) $this->attributes['menunggu_count'];
        }

        return $this->pendaftaran()
            ->where('status_pendaftaran', 'menunggu')
            ->count();
    }

    /**
     * Jumlah peserta yang menggunakan kuota.
     */
    public function getTotalPesertaTerdaftarAttribute(): int
    {
        return $this->pendaftaran()
            ->whereIn('status_pendaftaran', [
                'menunggu',
                'diterima',
            ])
            ->count();
    }

    /**
     * Sisa kuota program.
     */
    public function getSisaTempatAttribute(): int
    {
        return max(
            0,
            $this->kapasitas - $this->total_peserta_terdaftar
        );
    }

    /**
     * Kode program PG-00X.
     */
    public function getKodeProgramAttribute(): string
    {
        return 'PG-' . str_pad(
            $this->id_program,
            3,
            '0',
            STR_PAD_LEFT
        );
    }
}