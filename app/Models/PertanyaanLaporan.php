<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PertanyaanLaporan extends Model
{
    protected $table = 'pertanyaan_laporan';

    protected $primaryKey = 'id_pertanyaan';

    public $timestamps = false;

    protected $fillable = [
        'id_admin',
        'teks_pertanyaan',
        'tipe_isian',
        'pilihan_jawaban',
        'wajib_diisi',
        'urutan',
        'status_aktif',
    ];

    protected $casts = [
        'wajib_diisi' => 'boolean',
        'status_aktif' => 'boolean',
        'urutan' => 'integer',
    ];

    // relasi ke admin
    public function admin(): BelongsTo
    {
        return $this->belongsTo(Admin::class, 'id_admin', 'id_admin');
    }

    // relasi ke jawaban laporan
    public function jawabanLaporan(): HasMany
    {
        return $this->hasMany(JawabanLaporan::class, 'id_pertanyaan', 'id_pertanyaan');
    }
}