<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CatatanKonsultasi extends Model
{
    protected $table = 'catatan_konsultasi';
    protected $primaryKey = 'id_catatan';
    public $timestamps = false;

    protected $fillable = [
        'id_permintaan',
        'id_psikolog',
        'isi_catatan',
        'tindak_lanjut',
        'tanggal_catatan',
    ];

    public function permintaan()
    {
        return $this->belongsTo(PermintaanKonsultasi::class, 'id_permintaan', 'id_permintaan');
    }

    public function psikolog()
    {
        return $this->belongsTo(Psikolog::class, 'id_psikolog', 'id_psikolog');
    }
}
