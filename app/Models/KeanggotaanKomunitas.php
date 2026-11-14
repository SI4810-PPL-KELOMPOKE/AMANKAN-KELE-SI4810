<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Pengguna;

class KeanggotaanKomunitas extends Model
{
    use HasFactory;
    
    protected $table = 'keanggotaan_komunitas';
    public $timestamps = false;
    protected $primaryKey = 'id_keanggotaan';
    protected $fillable =[
        'id_komunitas',
        'id_pengguna',
        'status_keanggotaan',
    ];

    public function komunitas()
    {
        return $this->belongsTo(KomunitasPerempuan::class, 'id_komunitas');
    }

    public function pengguna()
    {
        return $this->belongsTo(Pengguna::class, 'id_pengguna', 'id_pengguna');
    }
}
