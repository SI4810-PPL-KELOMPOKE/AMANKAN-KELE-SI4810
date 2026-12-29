<?php

namespace App\Services;

use Illuminate\Database\Query\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class KatalogProgramService
{
    private const STATUS_MENGISI_KUOTA = ['menunggu', 'diterima'];

    /** Filter katalog dengan kecocokan persis: nama input => kolom. */
    private const FILTER_SAMA_DENGAN = [
        'kategori' => 'jenis_program',
        'metode'   => 'metode_program',
    ];

    /** Kolom yang dijamin ada di objek program (nilai null bila kosong). */
    private const KOLOM_OPSIONAL = [
        'jenis_program', 'metode_program', 'fasilitator',
        'waktu_mulai', 'waktu_selesai', 'tenggat_pendaftaran',
        'syarat_peserta', 'gambar', 'gambar_program',
        'lokasi_program', 'link_webinar',
    ];

    /** Katalog program dengan pencarian nama, kategori, dan metode. */
    public function daftar(Request $request): Collection
    {
        $query = $this->queryDasar();

        $this->terapkanFilter($query, $request);

        $programs = $query->orderBy('tanggal_mulai', 'desc')->get();

        return $programs->map(fn ($program) => $this->siapkan($program));
    }

    /** Daftar jenis program untuk pilihan kategori. */
    public function kategori(): Collection
    {
        if (!Schema::hasColumn('program_pemberdayaan', 'jenis_program')) {
            return collect();
        }

        $query = DB::table('program_pemberdayaan');
        $query->whereNotNull('jenis_program');
        $query->distinct();
        $query->orderBy('jenis_program');

        return $query->pluck('jenis_program');
    }

    /** Satu program siap tampil, atau null bila tidak ditemukan. */
    public function cari($idProgram): ?object
    {
        $program = DB::table('program_pemberdayaan')
            ->where('id_program', $idProgram)
            ->first();

        return $program ? $this->siapkan($program) : null;
    }

    /** Memastikan kolom opsional ada dan menambahkan gambar_url. */
    public function siapkan(object $program): object
    {
        foreach (self::KOLOM_OPSIONAL as $kolom) {
            $program->{$kolom} = $program->{$kolom} ?? null;
        }

        $program->gambar_url = $this->urlGambar($program->gambar_program ?: $program->gambar);

        return $program;
    }

    private function queryDasar(): Builder
    {
        $query = DB::table('program_pemberdayaan');
        $query->select('program_pemberdayaan.*');
        $query->selectSub($this->hitungPesertaTerdaftar(), 'peserta_terdaftar_count');

        return $query;
    }

    private function hitungPesertaTerdaftar(): Builder
    {
        $hitung = DB::table('pendaftaran_program');
        $hitung->selectRaw('COUNT(*)');
        $hitung->whereColumn('pendaftaran_program.id_program', 'program_pemberdayaan.id_program');
        $hitung->whereIn('pendaftaran_program.status_pendaftaran', self::STATUS_MENGISI_KUOTA);

        return $hitung;
    }

    private function terapkanFilter(Builder $query, Request $request): void
    {
        if ($request->filled('q')) {
            $query->where('nama_program', 'like', '%' . $request->input('q') . '%');
        }

        foreach (self::FILTER_SAMA_DENGAN as $input => $kolom) {
            if ($request->filled($input)) {
                $query->where($kolom, '=', $request->input($input));
            }
        }
    }

    private function urlGambar(?string $gambar): ?string
    {
        if (!$gambar) {
            return null;
        }

        if (filter_var($gambar, FILTER_VALIDATE_URL)) {
            return $gambar;
        }

        return asset('storage/' . ltrim($gambar, '/'));
    }
}