<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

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
}
