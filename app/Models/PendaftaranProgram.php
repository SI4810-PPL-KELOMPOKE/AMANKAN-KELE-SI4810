<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PendaftaranProgram extends Model
{
    use HasFactory;

    protected $table = 'pendaftaran_program';

    protected $primaryKey = 'id_pendaftaran';

    public $timestamps = false;

    protected $fillable = [
        'id_program',
        'id_pengguna',
        'id_admin',
        'alias_peserta',
        'wilayah_domisili',
        'motivasi',
        'persetujuan_aturan',
        'tanggal_daftar',
        'status_pendaftaran',
        'status_kehadiran',
    ];

    /**
     * Relasi ke Program Pemberdayaan
     */
    public function program()
    {
        return $this->belongsTo(ProgramPemberdayaan::class, 'id_program', 'id_program');
    }
}
