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
        'tanggal_daftar' => 'date',
        'persetujuan_aturan' => 'boolean',
    ];

    public function program()
    {
        return $this->belongsTo(
            ProgramPemberdayaan::class,
            'id_program',
            'id_program'
        );
    }

    public function pengguna()
    {
        return $this->belongsTo(
            Pengguna::class,
            'id_pengguna',
            'id_pengguna'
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
}