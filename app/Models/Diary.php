<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Diary extends Model
{
    use HasFactory;

    protected $table = 'diary';
    protected $primaryKey = 'id_diary';
    public $timestamps = false;

    protected $fillable = [
        'id_pengguna',
        'judul_diary',
        'isi_diary',
        'perasaan',
        'tanggal_diary',
    ];

    protected $casts = [
        'tanggal_diary' => 'date',
    ];

    public function pengguna()
    {
        return $this->belongsTo(Pengguna::class, 'id_pengguna', 'id_pengguna');
    }

    public function getJumlahKataAttribute(): int
    {
        $teks = trim(strip_tags((string) $this->isi_diary));
        if ($teks === '') {
            return 0;
        }

        return str_word_count($teks);
    }
}
