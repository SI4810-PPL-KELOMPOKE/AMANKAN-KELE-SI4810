<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JadwalKonsultasi extends Model
{
    protected $table = 'jadwal_konsultasi';
    protected $primaryKey = 'id_jadwal';
    public $timestamps = false;

    protected $fillable = [
        'id_admin',
        'id_psikolog',
        'tanggal_konsultasi',
        'waktu_mulai',
        'waktu_selesai',
        'kapasitas',
        'status_jadwal',
    ];

    public function psikolog()
    {
        return $this->belongsTo(Psikolog::class, 'id_psikolog', 'id_psikolog');
    }

    public function admin()
    {
        return $this->belongsTo(Admin::class, 'id_admin', 'id_admin');
    }

    public function permintaans()
    {
        return $this->hasMany(PermintaanKonsultasi::class, 'id_jadwal', 'id_jadwal');
    }

    public function permintaan()
    {
        return $this->hasMany(PermintaanKonsultasi::class, 'id_jadwal', 'id_jadwal');
    }
}
