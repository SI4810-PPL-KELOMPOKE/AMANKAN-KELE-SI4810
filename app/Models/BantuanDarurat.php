<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BantuanDarurat extends Model
{
    protected $table = 'bantuan_darurat';
    protected $primaryKey = 'id_bantuan_darurat';
    public $timestamps = false;

    protected $fillable = ['nama_bantuan', 'deskripsi', 'nomor_darurat', 'status_bantuan'];

    public const KONTAK_SIMULASI = '/^DUMMY-[A-Z]{2,5}-\d{2} \*{2}\d{2}$/D';

    public function getKontakTersamarAttribute(): string
    {
        return preg_match(self::KONTAK_SIMULASI, $this->nomor_darurat) ? $this->nomor_darurat : 'Disamarkan';
    }
}
