<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Psikolog extends Authenticatable
{
    use HasFactory;

    protected $table = 'psikolog';
    protected $primaryKey = 'id_psikolog';
    public $timestamps = false;

    protected $fillable = [
        'nama_psikolog',
        'email',
        'kata_sandi',
        'nomor_hp',
        'spesialisasi',
    ];

    protected $hidden = [
        'kata_sandi',
    ];

    public function getAuthPassword()
    {
        return $this->kata_sandi;
    }

    public function jadwals()
    {
        return $this->hasMany(JadwalKonsultasi::class, 'id_psikolog', 'id_psikolog');
    }

    public function catatans()
    {
        return $this->hasMany(CatatanKonsultasi::class, 'id_psikolog', 'id_psikolog');
    }

    public function materis()
    {
        return $this->hasMany(MateriPsikoedukasi::class, 'id_psikolog', 'id_psikolog');
    }
}
