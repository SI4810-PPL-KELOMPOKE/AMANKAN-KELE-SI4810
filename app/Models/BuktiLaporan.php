<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BuktiLaporan extends Model
{
    protected $table = 'bukti_laporan';
    protected $primaryKey = 'id_bukti';
    public $timestamps = false;

    protected $fillable = [
        'id_laporan',
        'nama_file',
        'path_file',
        'jenis_file',
        'tanggal_upload',
    ];

    protected $casts = [
        'tanggal_upload' => 'datetime',
    ];

    // relasi ke laporan kekerasan
    public function laporanKekerasan(): BelongsTo
    {
        return $this->belongsTo(
            LaporanKekerasan::class,
            'id_laporan',
            'id_laporan'
        );
    }
}