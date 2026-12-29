<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UlasanProgram extends Model
{
    protected $table = 'ulasan_program';

    protected $primaryKey = 'id_ulasan';

    public $timestamps = false;

    protected $fillable = [
        'id_program',
        'id_pengguna',
        'nilai_ulasan',
        'komentar',
    ];

    protected $casts = [
        'nilai_ulasan' => 'integer',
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
}

