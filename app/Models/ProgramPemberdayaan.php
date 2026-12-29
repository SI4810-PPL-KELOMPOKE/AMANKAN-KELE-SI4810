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

    /*
    |--------------------------------------------------------------------------
    | RELASI PENDAFTARAN
    |--------------------------------------------------------------------------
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
        return $this->pendaftaran();
    }


    /*
    |--------------------------------------------------------------------------
    | STATISTIK PESERTA
    |--------------------------------------------------------------------------
    */

    public function getPesertaDiterimaAttribute(): int
    {
        return $this->getJumlahPeserta('diterima');
    }

    public function getPesertaMenungguAttribute(): int
    {
        return $this->getJumlahPeserta('menunggu');
    }

    public function getTotalPesertaTerdaftarAttribute(): int
    {
        if (isset($this->attributes['peserta_terdaftar_count'])) {
            return (int) $this->attributes['peserta_terdaftar_count'];
        }

        if ($this->relationLoaded('pendaftaran')) {
            return $this->pendaftaran
                ->whereIn('status_pendaftaran', [
                    'menunggu',
                    'diterima',
                ])
                ->count();
        }

        return $this->pendaftaran()
            ->whereIn('status_pendaftaran', [
                'menunggu',
                'diterima',
            ])
            ->count();
    }

    private function getJumlahPeserta(string $status): int
    {
        $countAttribute = $status . '_count';

        if (isset($this->attributes[$countAttribute])) {
            return (int) $this->attributes[$countAttribute];
        }

        if ($this->relationLoaded('pendaftaran')) {
            return $this->pendaftaran
                ->where('status_pendaftaran', $status)
                ->count();
        }

        return $this->pendaftaran()
            ->where('status_pendaftaran', $status)
            ->count();
    }

    /*
    |--------------------------------------------------------------------------
    | INFORMASI KUOTA
    |--------------------------------------------------------------------------
    */
    public function getSisaTempatAttribute(): int
    {
        return max(
            0,
            (int) $this->kapasitas -
            $this->getTotalPesertaTerdaftarAttribute()
        );
    }

    /*
    |--------------------------------------------------------------------------
    | IDENTITAS PROGRAM
    |--------------------------------------------------------------------------
    */

    public function getKodeProgramAttribute(): string
    {
        return 'PG-' . str_pad(
            (string) $this->id_program,
            3,
            '0',
            STR_PAD_LEFT
        );
    }
}
