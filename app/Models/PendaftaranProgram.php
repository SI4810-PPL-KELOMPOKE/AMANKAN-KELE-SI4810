<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PendaftaranProgram extends Model
{
    protected $table = 'pendaftaran_program';

    protected $primaryKey = 'id_pendaftaran';

    public $timestamps = false;

    protected $guarded = [];

    protected $casts = [
        'tanggal_daftar' => 'datetime',
        'persetujuan_aturan' => 'boolean',
    ];

    // Relasi ke program pemberdayaan.
    public function program()
    {
        return $this->belongsTo(
            ProgramPemberdayaan::class,
            'id_program',
            'id_program'
        );
    }

    // Relasi ke pengguna yang mendaftar.
    public function pengguna()
    {
        return $this->belongsTo(
            Pengguna::class,
            'id_pengguna',
            'id_pengguna'
        );
    }
}