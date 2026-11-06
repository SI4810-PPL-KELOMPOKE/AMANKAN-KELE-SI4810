<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProgramPemberdayaan extends Model
{
    use HasFactory;

    protected $table = 'program_pemberdayaan';

    protected $primaryKey = 'id_program';

    public $timestamps = false;

    protected $fillable = [
        'id_admin',
        'nama_program',
        'jenis_program',
        'fasilitator',
        'deskripsi',
        'syarat_peserta',
        'tanggal_mulai',
        'tanggal_selesai',
        'waktu_mulai',
        'waktu_selesai',
        'metode_program',
        'lokasi_program',
        'link_webinar',
        'kapasitas',
        'tenggat_pendaftaran',
        'status_program',
    ];
}
