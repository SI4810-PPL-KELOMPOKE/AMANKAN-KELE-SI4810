<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PendaftaranProgram;
use App\Models\ProgramPemberdayaan;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;

class ProgramController extends Controller
{
    private const ROUTE_INDEX = 'admin.program.index';
    private const ROUTE_EDIT = 'admin.program.edit';

    private const STATUS_DITERIMA = 'diterima';
    private const STATUS_MENUNGGU = 'menunggu';

    private const KOLOM_PENCARIAN = ['nama_program', 'id_program', 'fasilitator', 'jenis_program'];

    /**
     * Tampilan A04 – Manajemen Program (Daftar Program)
     */
    public function index(Request $request)
    {
        $programs = $this->queryDaftar($request)
            ->paginate(10)
            ->withQueryString();

        return view('program.index', [
            'programs'  => $programs,
            'bulanList' => $this->daftarBulan(),
        ] + $this->ringkasan());
    }

    /**
     * Tampilan A05 – Tambah Program
     */
    public function create()
    {
        $nextId = (int) ProgramPemberdayaan::max('id_program') + 1;
        $nextCode = 'PG-' . str_pad($nextId, 3, '0', STR_PAD_LEFT);

        return view('program.create', compact('nextCode'));
    }

    /**
     * Simpan Program Baru
     */
    public function store(Request $request)
    {
        $data = $this->validasiProgram(
            $request,
            'required|integer|min:1',
            'Kapasitas kuota minimal adalah 1 peserta.',
            '11:00:00'
        );

        $data['id_admin'] = auth('admin')->id() ?? auth()->id() ?? 1;
        $data['status_program'] = $this->tentukanStatus($request, $data);

        ProgramPemberdayaan::create($data);

        return redirect()->route(self::ROUTE_INDEX)
            ->with('success', 'Program pemberdayaan berhasil diterbitkan.');
    }

    /**
     * Tampilan Detail Program (Mendukung AJAX / Modal)
     */
    public function show(Request $request, $id)
    {
        $program = $this->denganJumlahPendaftar(ProgramPemberdayaan::query())->findOrFail($id);

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'data'    => $this->detailProgram($program),
            ]);
        }

        return redirect()->route(self::ROUTE_EDIT, $id);
    }

    /**
     * Tampilan A06 – Edit Program & Kuota
     */
    public function edit($id)
    {
        $program = $this->denganJumlahPendaftar(ProgramPemberdayaan::query())->findOrFail($id);

        return view('program.edit', [
            'program'    => $program,
            'diterima'   => $program->diterima,
            'menunggu'   => $program->menunggu,
            'sisaTempat' => $this->sisaTempat($program),
        ]);
    }

    /**
     * Update Program & Kuota
     */
    public function update(Request $request, $id)
    {
        $program = ProgramPemberdayaan::findOrFail($id);

        $diterima = $program->pendaftar()
            ->where('status_pendaftaran', self::STATUS_DITERIMA)
            ->count();

        $data = $this->validasiProgram(
            $request,
            "required|integer|min:{$diterima}",
            "Kuota kapasitas tidak boleh kurang dari {$diterima} (jumlah peserta yang telah diterima).",
            '12:00:00'
        );

        $program->update($data);

        return redirect()->route(self::ROUTE_INDEX)
            ->with('success', 'Perubahan program dan kuota berhasil disimpan.');
    }

    /**
     * Hapus Program
     * Program tidak dapat dihapus jika sudah memiliki pendaftar.
     */
    public function destroy($id)
    {
        $program = ProgramPemberdayaan::findOrFail($id);

        $pendaftarCount = $program->pendaftar()->count();

        if ($pendaftarCount > 0) {
            return redirect()->route(self::ROUTE_INDEX)
                ->with('error', "Program '{$program->nama_program}' tidak dapat dihapus karena sudah memiliki {$pendaftarCount} peserta pendaftar terdaftar.");
        }

        $nama = $program->nama_program;
        $program->delete();

        return redirect()->route(self::ROUTE_INDEX)
            ->with('success', "Program '{$nama}' berhasil dihapus.");
    }

    // ------------------------------------------------------------------
    // Daftar program: query, filter, dan ringkasan
    // ------------------------------------------------------------------

    private function queryDaftar(Request $request): Builder
    {
        $query = $this->denganJumlahPendaftar(ProgramPemberdayaan::query())
            ->orderByDesc('id_program');

        $this->terapkanPencarian($query, trim((string) $request->input('q')));
        $this->terapkanFilterStatus($query, $request->input('status'));
        $this->terapkanFilterBulan($query, $request->input('bulan'));

        return $query;
    }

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

    /** Angka untuk empat kartu metrik di halaman daftar program. */
    private function ringkasan(): array
    {
        return [
            'totalAktif'    => ProgramPemberdayaan::whereIn('status_program', ['akan_datang', 'berlangsung'])->count(),
            'totalSelesai'  => ProgramPemberdayaan::where('status_program', 'selesai')->count(),
            'totalPeserta'  => PendaftaranProgram::where('status_pendaftaran', self::STATUS_DITERIMA)->count(),
            'totalMenunggu' => PendaftaranProgram::where('status_pendaftaran', self::STATUS_MENUNGGU)->count(),
        ];
    }

    /** Pilihan bulan untuk filter, misalnya ['value' => '2026-11', 'label' => 'November 2026']. */
    private function daftarBulan(): array
    {
        return ProgramPemberdayaan::query()
            ->selectRaw("DATE_FORMAT(tanggal_mulai, '%Y-%m') as periode")
            ->groupBy('periode')
            ->orderBy('periode')
            ->pluck('periode')
            ->map(fn ($periode) => [
                'value' => $periode,
                'label' => Carbon::parse("{$periode}-01")->locale('id')->translatedFormat('F Y'),
            ])
            ->all();
    }

    // ------------------------------------------------------------------
    // Validasi dan penyiapan data (dipakai bersama oleh store dan update)
    // ------------------------------------------------------------------

    private function validasiProgram(
        Request $request,
        string $aturanKapasitas,
        string $pesanKapasitas,
        string $waktuSelesaiBawaan
    ): array {
        $validated = $request->validate(
            $this->aturanProgram($aturanKapasitas),
            [
                'tanggal_selesai.after_or_equal' => 'Tanggal selesai harus sama atau setelah tanggal mulai.',
                'kapasitas.min'                  => $pesanKapasitas,
            ]
        );

        $teksWaktu = Arr::pull($validated, 'waktu_program');
        [$waktuMulai, $waktuSelesai] = $this->uraikanWaktu($teksWaktu, $waktuSelesaiBawaan);

        return array_merge($validated, [
            'waktu_mulai'     => $waktuMulai,
            'waktu_selesai'   => $waktuSelesai,
            'tanggal_selesai' => ($validated['tanggal_selesai'] ?? null) ?: $validated['tanggal_mulai'],
            'syarat_peserta'  => $validated['syarat_peserta'] ?? '-',
        ]);
    }

    private function aturanProgram(string $aturanKapasitas): array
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

    private function tentukanStatus(Request $request, array $data): string
    {
        if ($request->input('action') === 'draft') {
            return 'draft';
        }

        return $data['status_program'] ?? 'akan_datang';
    }

    // ------------------------------------------------------------------
    // Detail program untuk modal (respons JSON)
    // ------------------------------------------------------------------

    private function detailProgram(ProgramPemberdayaan $program): array
    {
        return $this->detailIdentitas($program)
            + $this->detailJadwal($program)
            + $this->detailKuota($program)
            + [
                'status'   => $program->status_program,
                'edit_url' => route(self::ROUTE_EDIT, $program->id_program),
            ];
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

    private function sisaTempat(ProgramPemberdayaan $program): int
    {
        return max(0, $program->kapasitas - $program->diterima);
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