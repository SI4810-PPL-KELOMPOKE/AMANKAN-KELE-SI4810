<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KeanggotaanKomunitas extends Model
{
    use HasFactory;

    protected $fillable =[
        'id_komunitas',
        'id_pengguna',
        'status_keanggotaan',
    ];

    public function komunitas()
    {
        return $this->belongsTo(komunitasPerempuan::class, 'id_komunitas');
    }
}
