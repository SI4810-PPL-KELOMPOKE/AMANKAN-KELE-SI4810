<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TargetPribadi extends Model
{
    use HasFactory;

    protected $table = 'target_pribadi';
    protected $primaryKey = 'id_target';
    public $timestamps = false;

    protected $fillable = [
        'id_pengguna',
        'judul_target',
        'deskripsi_target',
        'satuan',
        'total_langkah',
        'progres_saat_ini',
        'catatan_progres',
        'tenggat_target',
        'status_target',
    ];

    protected $casts = [
        'tenggat_target' => 'date',
        'total_langkah' => 'integer',
        'progres_saat_ini' => 'integer',
    ];

    public function pengguna()
    {
        return $this->belongsTo(Pengguna::class, 'id_pengguna', 'id_pengguna');
    }

    public function getPersentaseAttribute(): int
    {
        $total = max(1, (int) $this->total_langkah);
        $progres = max(0, (int) $this->progres_saat_ini);

        return min(100, (int) round(($progres / $total) * 100));
    }

    public static function hitungStatus(int $progres, int $total): string
    {
        if ($progres <= 0) {
            return 'belum_mulai';
        }

        if ($progres >= max(1, $total)) {
            return 'tercapai';
        }

        return 'berjalan';
    }
}
