<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PermintaanKonsultasi extends Model
{
    protected $table = 'permintaan_konsultasi';
    protected $primaryKey = 'id_permintaan';
    public $timestamps = false;

    protected $fillable = [
        'id_pengguna',
        'id_jadwal',
        'jenis_konsultasi',
        'deskripsi_konsultasi',
        'status_permintaan',
    ];

    public function jadwal()
    {
        return $this->belongsTo(JadwalKonsultasi::class, 'id_jadwal', 'id_jadwal');
    }

    public function pengguna()
    {
        return $this->belongsTo(Pengguna::class, 'id_pengguna', 'id_pengguna');
    }

    public function catatan()
    {
        return $this->hasOne(CatatanKonsultasi::class, 'id_permintaan', 'id_permintaan');
    }
}
