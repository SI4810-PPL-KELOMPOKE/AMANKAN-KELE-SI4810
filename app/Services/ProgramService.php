<?php

namespace App\Services;

use App\Models\PendaftaranProgram;
use App\Models\ProgramPemberdayaan;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Arr;

class ProgramService
{
    public const STATUS_DITERIMA = 'diterima';
    public const STATUS_MENUNGGU = 'menunggu';

    private const KOLOM_PENCARIAN = ['nama_program', 'id_program', 'fasilitator', 'jenis_program'];

    // ------------------------------------------------------------------
    // Daftar program
    // ------------------------------------------------------------------

    /** Daftar program dengan pencarian, filter status, dan filter bulan. */
    public function daftar(Request $request, int $perHalaman = 10): LengthAwarePaginator
    {
        $query = $this->denganJumlahPendaftar(ProgramPemberdayaan::query())
            ->orderByDesc('id_program');

        $this->terapkanPencarian($query, trim((string) $request->input('q')));
        $this->terapkanFilterStatus($query, $request->input('status'));
        $this->terapkanFilterBulan($query, $request->input('bulan'));

        return $query->paginate($perHalaman)->withQueryString();
    }

    /** Satu program beserta jumlah pendaftar diterima dan menunggu. */
    public function cariDenganPendaftar($id): ProgramPemberdayaan
    {
        return $this->denganJumlahPendaftar(ProgramPemberdayaan::query())->findOrFail($id);
    }

    public function sisaTempat(ProgramPemberdayaan $program): int
    {
        return max(0, $program->kapasitas - $program->diterima);
    }

    /** Angka untuk empat kartu metrik di halaman daftar program. */
    public function ringkasan(): array
    {
        return [
            'totalAktif'    => ProgramPemberdayaan::whereIn('status_program', ['akan_datang', 'berlangsung'])->count(),
            'totalSelesai'  => ProgramPemberdayaan::where('status_program', 'selesai')->count(),
            'totalPeserta'  => PendaftaranProgram::where('status_pendaftaran', self::STATUS_DITERIMA)->count(),
            'totalMenunggu' => PendaftaranProgram::where('status_pendaftaran', self::STATUS_MENUNGGU)->count(),
        ];
    }


    /**
     * Memperbarui status program berdasarkan tanggal pelaksanaan.
     * Status draft dan dibatalkan tidak diubah.
     */
    public function sinkronkanStatusOtomatis(): void
    {
        $today = Carbon::today()->toDateString();

        $statusAktif = ['akan_datang', 'berlangsung', 'selesai'];

        // Program yang belum dimulai.
        ProgramPemberdayaan::query()
            ->whereIn('status_program', $statusAktif)
            ->whereDate('tanggal_mulai', '>', $today)
            ->update([
                'status_program' => 'akan_datang',
            ]);

        // Program yang sedang berlangsung.
        ProgramPemberdayaan::query()
            ->whereIn('status_program', $statusAktif)
            ->whereDate('tanggal_mulai', '<=', $today)
            ->whereRaw(
                'DATE(COALESCE(tanggal_selesai, tanggal_mulai)) >= ?',
                [$today]
            )
            ->update([
                'status_program' => 'berlangsung',
            ]);

        // Program yang sudah selesai.
        ProgramPemberdayaan::query()
            ->whereIn('status_program', $statusAktif)
            ->whereRaw(
                'DATE(COALESCE(tanggal_selesai, tanggal_mulai)) < ?',
                [$today]
            )
            ->update([
                'status_program' => 'selesai',
            ]);
    }

    /** Pilihan bulan untuk filter, misalnya ['value' => '2026-11', 'label' => 'November 2026']. */
    public function daftarBulan(): array
    {
        $periode = ProgramPemberdayaan::query()
            ->selectRaw("DATE_FORMAT(tanggal_mulai, '%Y-%m') as periode")
            ->groupBy('periode')
            ->orderBy('periode')
            ->pluck('periode');

        return $periode
            ->map(fn ($p) => [
                'value' => $p,
                'label' => Carbon::parse("{$p}-01")->locale('id')->translatedFormat('F Y'),
            ])
            ->all();
    }

    // ------------------------------------------------------------------
    // Validasi dan penyiapan data (dipakai bersama oleh tambah dan ubah)
    // ------------------------------------------------------------------

    /**
     * Tanpa $program berarti tambah baru, kapasitas minimal 1.
     * Dengan $program berarti ubah, kapasitas tidak boleh di bawah
     * jumlah peserta yang sudah diterima.
     */
    public function validasi(Request $request, ?ProgramPemberdayaan $program = null): array
    {
        $mengubah = $program !== null;

        $minimal = $mengubah
            ? $program->pendaftar()->where('status_pendaftaran', self::STATUS_DITERIMA)->count()
            : 1;

        $pesanKapasitas = $mengubah
            ? "Kuota kapasitas tidak boleh kurang dari {$minimal} (jumlah peserta yang telah diterima)."
            : 'Kapasitas kuota minimal adalah 1 peserta.';

        $validated = $request->validate(
            $this->aturan("required|integer|min:{$minimal}"),
            [
                'tanggal_selesai.after_or_equal' => 'Tanggal selesai harus sama atau setelah tanggal mulai.',
                'kapasitas.min'                  => $pesanKapasitas,
            ]
        );

        [$waktuMulai, $waktuSelesai] = $this->uraikanWaktu(
            Arr::pull($validated, 'waktu_program'),
            $mengubah ? '12:00:00' : '11:00:00'
        );

        return array_merge($validated, [
            'waktu_mulai'     => $waktuMulai,
            'waktu_selesai'   => $waktuSelesai,
            'tanggal_selesai' => ($validated['tanggal_selesai'] ?? null) ?: $validated['tanggal_mulai'],
            'syarat_peserta'  => $validated['syarat_peserta'] ?? '-',
        ]);
    }

    public function tentukanStatus(Request $request, array $data): string
    {
        if ($request->input('action') === 'draft') {
            return 'draft';
        }

        return $data['status_program'] ?? 'akan_datang';
    }

    // ------------------------------------------------------------------
    // Detail program untuk modal (respons JSON)
    // ------------------------------------------------------------------

    public function detail(ProgramPemberdayaan $program): array
    {
        return $this->detailIdentitas($program)
            + $this->detailJadwal($program)
            + $this->detailKuota($program)
            + ['status' => $program->status_program];
    }

    // ------------------------------------------------------------------
    // Pembantu internal
    // ------------------------------------------------------------------

    private function denganJumlahPendaftar(Builder $query): Builder
    {
        return $query->withCount([
            'pendaftar as diterima' => fn ($q) => $q->where('status_pendaftaran', self::STATUS_DITERIMA),
            'pendaftar as menunggu' => fn ($q) => $q->where('status_pendaftaran', self::STATUS_MENUNGGU),
        ]);
    }

    private function terapkanPencarian(Builder $query, string $kata): void
    {
        if ($kata === '') {
            return;
        }

        $query->where(function (Builder $q) use ($kata) {
            foreach (self::KOLOM_PENCARIAN as $kolom) {
                $q->orWhere($kolom, 'like', "%{$kata}%");
            }
        });
    }

    private function terapkanFilterStatus(Builder $query, ?string $status): void
    {
        if (filled($status) && $status !== 'all') {
            $query->where('status_program', $status);
        }
    }

    private function terapkanFilterBulan(Builder $query, ?string $bulan): void
    {
        if (filled($bulan) && $bulan !== 'all') {
            $query->whereRaw("DATE_FORMAT(tanggal_mulai, '%Y-%m') = ?", [$bulan]);
        }
    }

    private function aturan(string $aturanKapasitas): array
    {
        return [
            'nama_program'        => 'required|string|max:150',
            'jenis_program'       => 'required|string|max:100',
            'fasilitator'         => 'required|string|max:150',
            'deskripsi'           => 'required|string',
            'syarat_peserta'      => 'nullable|string',
            'tanggal_mulai'       => 'required|date',
            'tanggal_selesai'     => 'nullable|date|after_or_equal:tanggal_mulai',
            'waktu_program'       => 'required|string',
            'metode_program'      => 'required|in:daring,luring',
            'lokasi_program'      => 'nullable|string|max:255',
            'link_webinar'        => 'nullable|string|max:255',
            'kapasitas'           => $aturanKapasitas,
            'tenggat_pendaftaran' => 'required|date',
            'status_program'      => 'nullable|in:draft,akan_datang,berlangsung,selesai,dibatalkan',
        ];
    }

    /** Mengurai teks seperti "09.00–11.00 WIB" menjadi [waktu mulai, waktu selesai]. */
    private function uraikanWaktu(string $teks, string $selesaiBawaan): array
    {
        if (!preg_match_all('/(\d{1,2})[:.](\d{2})/', $teks, $cocok, PREG_SET_ORDER)) {
            return ['09:00:00', $selesaiBawaan];
        }

        $mulai = sprintf('%02d:%02d:00', $cocok[0][1], $cocok[0][2]);
        $selesai = isset($cocok[1])
            ? sprintf('%02d:%02d:00', $cocok[1][1], $cocok[1][2])
            : $mulai;

        return [$mulai, $selesai];
    }

    private function detailIdentitas(ProgramPemberdayaan $program): array
    {
        return [
            'id'          => $program->id_program,
            'kode'        => $program->kode_program,
            'nama'        => $program->nama_program,
            'jenis'       => $program->jenis_program,
            'fasilitator' => $program->fasilitator,
            'deskripsi'   => $program->deskripsi,
            'syarat'      => $program->syarat_peserta ?? 'Tidak ada syarat khusus.',
        ];
    }

    private function detailJadwal(ProgramPemberdayaan $program): array
    {
        $jamMulai = $this->formatJam($program->waktu_mulai, '09:00');
        $jamSelesai = $this->formatJam($program->waktu_selesai, '12:00');

        return [
            'tanggal'         => $this->formatTanggal($program->tanggal_mulai),
            'tanggal_selesai' => $this->formatTanggal($program->tanggal_selesai),
            'waktu'           => "{$jamMulai}–{$jamSelesai} WIB",
            'metode'          => ucfirst($program->metode_program),
            'lokasi'          => $program->lokasi_program ?? $program->link_webinar ?? '-',
            'link_webinar'    => $program->link_webinar,
            'tenggat'         => $program->tenggat_pendaftaran
                ? $this->formatTanggal($program->tenggat_pendaftaran, 'd F Y, H:i') . ' WIB'
                : '-',
        ];
    }

    private function detailKuota(ProgramPemberdayaan $program): array
    {
        return [
            'kapasitas' => $program->kapasitas,
            'diterima'  => $program->diterima,
            'menunggu'  => $program->menunggu,
            'sisa'      => $this->sisaTempat($program),
        ];
    }

    private function formatTanggal($nilai, string $format = 'd F Y'): string
    {
        return $nilai ? Carbon::parse($nilai)->translatedFormat($format) : '-';
    }

    private function formatJam($waktu, string $bawaan): string
    {
        return substr($waktu ?? $bawaan, 0, 5);
    }
}