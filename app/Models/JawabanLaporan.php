<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class JawabanLaporan extends Model
{
    protected $table = 'jawaban_laporan';

    protected $primaryKey = 'id_jawaban';

    public $timestamps = false;

    protected $fillable = [
        'id_laporan',
        'id_pertanyaan',
        'isi_jawaban',
    ];

    // relasi ke laporan
    public function laporanKekerasan(): BelongsTo
    {
        return $this->belongsTo(
            LaporanKekerasan::class,
            'id_laporan',
            'id_laporan'
        );
    }

    // relasi ke pertanyaan
    public function pertanyaanLaporan(): BelongsTo
    {
        return $this->belongsTo(
            PertanyaanLaporan::class,
            'id_pertanyaan',
            'id_pertanyaan'
        );
    }

    public function pertanyaan(): BelongsTo
    {
        return $this->pertanyaanLaporan();
    }
}