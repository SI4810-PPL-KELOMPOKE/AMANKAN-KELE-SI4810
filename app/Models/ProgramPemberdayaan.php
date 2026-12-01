<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\File;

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
        'gambar',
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

    protected $casts = [
        'tanggal_mulai' => 'date',
        'tanggal_selesai' => 'date',
        'tenggat_pendaftaran' => 'datetime',
        'kapasitas' => 'integer',
    ];

    /**
     * Booted method untuk membersihkan file fisik saat data dihapus
     */
    protected static function booted()
    {
        static::deleting(function ($program) {
            if ($program->gambar && !str_starts_with($program->gambar, 'http')) {
                $filePath = public_path('assets/images/programs/' . $program->gambar);
                if (File::exists($filePath)) {
                    File::delete($filePath);
                }
            }
        });
    }

    /**
     * Relasi ke Pendaftaran Program
     */
    public function pendaftar()
    {
        return $this->hasMany(PendaftaranProgram::class, 'id_program', 'id_program');
    }

    /**
     * Jumlah peserta berstatus diterima
     */
    public function getPesertaDiterimaAttribute(): int
    {
        if (isset($this->attributes['diterima_count'])) {
            return (int) $this->attributes['diterima_count'];
        }
        return $this->pendaftar()->where('status_pendaftaran', 'diterima')->count();
    }

    /**
     * Jumlah peserta berstatus menunggu
     */
    public function getPesertaMenungguAttribute(): int
    {
        if (isset($this->attributes['menunggu_count'])) {
            return (int) $this->attributes['menunggu_count'];
        }
        return $this->pendaftar()->where('status_pendaftaran', 'menunggu')->count();
    }

    /**
     * Sisa tempat kuota
     */
    public function getSisaTempatAttribute(): int
    {
        return max(0, $this->kapasitas - $this->peserta_diterima);
    }

    /**
     * Kode Program PG-00X
     */
    public function getKodeProgramAttribute(): string
    {
        return 'PG-' . str_pad($this->id_program, 3, '0', STR_PAD_LEFT);
    }

    /**
     * Accessor untuk URL gambar program yang ramah tampilan (Admin & POV User)
     */
    public function getGambarUrlAttribute(): string
    {
        if ($this->gambar) {
            if (str_starts_with($this->gambar, 'http://') || str_starts_with($this->gambar, 'https://')) {
                return $this->gambar;
            }
            if (file_exists(public_path('assets/images/programs/' . $this->gambar))) {
                return asset('assets/images/programs/' . $this->gambar);
            }
            if (file_exists(public_path('storage/' . $this->gambar))) {
                return asset('storage/' . $this->gambar);
            }
        }

        // Gambar default representatif bertema pemberdayaan & edukasi
        $placeholders = [
            1 => 'https://images.unsplash.com/photo-1554224155-6726b3ff858f?w=600&auto=format&fit=crop&q=80',
            2 => 'https://images.unsplash.com/photo-1556761175-5973dc0f32e7?w=600&auto=format&fit=crop&q=80',
            3 => 'https://images.unsplash.com/photo-1531482615713-2afd69097998?w=600&auto=format&fit=crop&q=80',
            4 => 'https://images.unsplash.com/photo-1517245386807-bb43f82c33c4?w=600&auto=format&fit=crop&q=80',
            5 => 'https://images.unsplash.com/photo-1522202176988-66273c2fd55f?w=600&auto=format&fit=crop&q=80',
            6 => 'https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?w=600&auto=format&fit=crop&q=80',
            7 => 'https://images.unsplash.com/photo-1573497019940-1c28c88b4f3e?w=600&auto=format&fit=crop&q=80',
        ];

        return $placeholders[$this->id_program] ?? 'https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?w=600&auto=format&fit=crop&q=80';
    }
}
