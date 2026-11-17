<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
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

    // Kolom kata sandi bernama kata_sandi, bukan password
    public function getAuthPassword()
    {
        return $this->kata_sandi;
    }

    public function getRememberTokenName()
    {
        return null;
    }

    public function permintaanKonsultasi()
    {
        return $this->hasMany(PermintaanKonsultasi::class, 'id_pengguna', 'id_pengguna');
    }
}
