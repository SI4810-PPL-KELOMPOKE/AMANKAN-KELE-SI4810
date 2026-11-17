<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MateriPsikoedukasi extends Model
{
    protected $table = 'materi_psikoedukasi';
    protected $primaryKey = 'id_materi';
    public $timestamps = false;

    protected $fillable = [
        'id_psikolog',
        'judul_materi',
        'isi_materi',
        'kategori_materi',
        'lampiran',
        'status_materi',
    ];

    public function psikolog()
    {
        return $this->belongsTo(Psikolog::class, 'id_psikolog', 'id_psikolog');
    }
}
