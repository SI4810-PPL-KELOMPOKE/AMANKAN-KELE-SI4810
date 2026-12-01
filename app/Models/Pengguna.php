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

    protected $fillable = [
        'nama_pengguna',
        'email',
        'kata_sandi',
        'nomor_hp',
    ];

    protected $hidden = [
        'kata_sandi',
    ];

    // relasi ke laporan kekerasan
    public function laporanKekerasan(): HasMany
    {
        return $this->hasMany(
            LaporanKekerasan::class,
            'id_pengguna',
            'id_pengguna'
        );
    }
}
