<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RiwayatPenanganan extends Model 
{
    //nama tabel
    protected $table = 'riwayat_penanganan';
    //primary key table
    protected $primaryKey = 'id_riwayat';
    public $timestamps = false;

    protected $fillable = [
        'id_laporan',
        'id_admin',
        'status_laporan',
        'catatan',
        'waktu_penanganan',

    ];

    protected $casts = [
        'waktu_penanganan' => 'datetime',

    ];

     public function laporanKekerasan(): BelongsTo
    {
        return $this->belongsTo(
            LaporanKekerasan::class,
            'id_laporan',
            'id_laporan'
        );
    }
     public function admin(): BelongsTo
    {
        return $this->belongsTo(
            Admin::class,
            'id_admin',
            'id_admin'
        );
    }
}