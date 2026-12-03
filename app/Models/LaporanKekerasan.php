<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LaporanKekerasan extends Model
{
    protected $table = 'laporan_kekerasan';

    protected $primaryKey = 'id_laporan';

    public $timestamps = false;

    protected $fillable = [
        'id_pengguna',
        'jenis_kekerasan',
        'tanggal_kejadian',
        'lokasi_kejadian',
        'kronologi',
        'status_laporan',
        'tanggal_laporan',
    ];

    protected $casts = [
        'tanggal_kejadian' => 'date',
        'tanggal_laporan'  => 'datetime',
    ];

    public function pengguna(): BelongsTo
    {
        return $this->belongsTo(
            Pengguna::class,
            'id_pengguna',
            'id_pengguna'
        );
    }

    public function buktiLaporan(): HasMany
    {
        return $this->hasMany(
            BuktiLaporan::class,
            'id_laporan',
            'id_laporan'
        );
    }

    public function jawabanLaporan(): HasMany
    {
        return $this->hasMany(
            JawabanLaporan::class,
            'id_laporan',
            'id_laporan'
        );
    }
     // relasi ke riwayat penanganan admin
    public function riwayatPenanganan(): HasMany
    {
        return $this->hasMany(
            RiwayatPenanganan::class,
            'id_laporan',
            'id_laporan'
        );
    }
}
