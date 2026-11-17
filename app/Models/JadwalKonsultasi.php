<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class JadwalKonsultasi extends Model
{
    protected $table = 'jadwal_konsultasi';

    protected $primaryKey = 'id_jadwal';

    public $timestamps = false;

    protected $fillable = [
        'id_admin',
        'id_psikolog',
        'tanggal_konsultasi',
        'waktu_mulai',
        'waktu_selesai',
        'kapasitas',
        'status_jadwal',
    ];

    public function psikolog()
    {
        return $this->belongsTo(Psikolog::class, 'id_psikolog', 'id_psikolog');
    }

    public function admin()
    {
        return $this->belongsTo(Admin::class, 'id_admin', 'id_admin');
    }

    public function permintaans()
    {
        return $this->hasMany(PermintaanKonsultasi::class, 'id_jadwal', 'id_jadwal');
    }

    public function permintaan()
    {
        return $this->hasMany(PermintaanKonsultasi::class, 'id_jadwal', 'id_jadwal');
    }

    /**
     * Jadwal yang masih bisa diajukan pengguna:
     * status "tersedia", belum lewat, dan kuotanya belum habis
     * oleh permintaan yang masih aktif (menunggu / disetujui).
     */
    public function scopeTersediaUntukPengguna(Builder $query): Builder
    {
        $sekarang = Carbon::now();
        $statusAktif = PermintaanKonsultasi::STATUS_AKTIF;
        $placeholder = implode(',', array_fill(0, count($statusAktif), '?'));

        return $query
            ->where('status_jadwal', 'tersedia')
            ->where(function (Builder $q) use ($sekarang) {
                $q->whereDate('tanggal_konsultasi', '>', $sekarang->toDateString())
                    ->orWhere(function (Builder $q2) use ($sekarang) {
                        $q2->whereDate('tanggal_konsultasi', $sekarang->toDateString())
                            ->where('waktu_mulai', '>', $sekarang->format('H:i:s'));
                    });
            })
            ->whereRaw(
                '(select count(*) from permintaan_konsultasi pk'
                . ' where pk.id_jadwal = jadwal_konsultasi.id_jadwal'
                . " and pk.status_permintaan in ($placeholder)) < jadwal_konsultasi.kapasitas",
                $statusAktif
            );
    }

    // Jumlah permintaan aktif (menunggu / disetujui) pada jadwal ini
    public function jumlahPermintaanAktif(): int
    {
        return $this->permintaans()
            ->whereIn('status_permintaan', PermintaanKonsultasi::STATUS_AKTIF)
            ->count();
    }

    public function waktuMulai(): Carbon
    {
        return Carbon::parse(
            Carbon::parse($this->tanggal_konsultasi)->toDateString() . ' ' . $this->waktu_mulai
        );
    }

    public function sudahLewat(): bool
    {
        return $this->waktuMulai()->isPast();
    }

    // Contoh: "10.00–10.50"
    public function rentangWaktu(): string
    {
        return str_replace(':', '.', substr($this->waktu_mulai, 0, 5))
            . '–'
            . str_replace(':', '.', substr($this->waktu_selesai, 0, 5));
    }

    public function durasiMenit(): int
    {
        return (int) Carbon::parse($this->waktu_mulai)->diffInMinutes(Carbon::parse($this->waktu_selesai));
    }
}
