<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KomunitasPerempuan extends Model
{
    use HasFactory;

    protected $table = 'komunitas_perempuan';
    public $timestamps = false;
    protected $primaryKey = 'id_komunitas';
    protected $fillable = [
        'id_admin',
        'nama_komunitas',
        'deskripsi',
        'wilayah',
        'kontak',
        'status_komunitas',
    ];

    public function keanggotaan()
    {
        return $this->hasMany(KeanggotaanKomunitas::class, 'id_komunitas');
    }
}
