<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JadwalKonsultasi;
use App\Models\PermintaanKonsultasi;
use App\Models\Psikolog;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/**
 * UC-19 / KF-19 — Pengelolaan Jadwal Konsultasi (Admin)
 *
 * Admin menambah, melihat, mengubah, dan menghapus jadwal konsultasi
 * yang dapat dipilih pengguna. Sistem memvalidasi kelengkapan data
 * dan bentrok waktu jadwal pada psikolog yang sama.
 */
class JadwalKonsultasiController extends Controller
{
    public const STATUS = [
        'tersedia' => 'Tersedia',
        'penuh' => 'Penuh',
        'dibatalkan' => 'Dibatalkan',
    ];

    // Permintaan yang masih memakai kuota jadwal
    private const PERMINTAAN_AKTIF = ['menunggu', 'disetujui'];

    public function index(Request $request)
    {
        Carbon::setLocale('id');

        $awalPekan = $this->awalPekan($request->query('pekan'));
        $akhirPekan = $awalPekan->copy()->addDays(6);
        $idPsikolog = $request->query('psikolog');
        $status = (string) $request->query('status', '');
        $tampilan = $request->query('tampilan') === 'daftar' ? 'daftar' : 'kalender';

        $jadwals = JadwalKonsultasi::with('psikolog')
            ->withCount(['permintaans as jumlah_aktif' => fn ($q) => $q->whereIn('status_permintaan', self::PERMINTAAN_AKTIF)])
            ->whereBetween('tanggal_konsultasi', [$awalPekan->toDateString(), $akhirPekan->toDateString()])
            ->when($idPsikolog, fn ($q) => $q->where('id_psikolog', $idPsikolog))
            ->when(array_key_exists($status, self::STATUS), fn ($q) => $q->where('status_jadwal', $status))
            ->orderBy('tanggal_konsultasi')
            ->orderBy('waktu_mulai')
            ->get();

        $perHari = $jadwals->groupBy(fn ($j) => Carbon::parse($j->tanggal_konsultasi)->toDateString());

        $hariPekan = collect(range(0, 6))->map(fn ($i) => $awalPekan->copy()->addDays($i));

        // Hari yang dipilih untuk tabel detail (default: hari ini jika di pekan ini, atau hari pertama yang ada sesi)
        $hariTerpilih = $request->query('hari');
        if (! $hariTerpilih || ! $hariPekan->contains(fn ($h) => $h->toDateString() === $hariTerpilih)) {
            $hariIni = Carbon::today()->toDateString();
            $hariTerpilih = $hariPekan->contains(fn ($h) => $h->toDateString() === $hariIni)
                ? $hariIni
                : ($perHari->keys()->first() ?? $awalPekan->toDateString());
        }

        $psikologs = Psikolog::orderBy('nama_psikolog')->get();

        $ringkasan = [
            'total' => $jadwals->count(),
            'tersedia' => $jadwals->where('status_jadwal', 'tersedia')->count(),
            'penuh' => $jadwals->where('status_jadwal', 'penuh')->count(),
            'dibatalkan' => $jadwals->where('status_jadwal', 'dibatalkan')->count(),
        ];

        return view('admin.jadwal.index', compact(
            'jadwals', 'perHari', 'hariPekan', 'awalPekan', 'akhirPekan', 'hariTerpilih',
            'psikologs', 'idPsikolog', 'status', 'tampilan', 'ringkasan'
        ));
    }

    public function create(Request $request)
    {
        Carbon::setLocale('id');

        return view('admin.jadwal.form', [
            'jadwal' => null,
            'psikologs' => Psikolog::orderBy('nama_psikolog')->get(),
            'jumlahAktif' => 0,
            'tanggalAwal' => $request->query('tanggal'),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validasi($request);

        if ($bentrok = $this->cariBentrok($data)) {
            return $this->kembaliBentrok($bentrok);
        }

        $data['id_admin'] = auth('admin')->id() ?? auth()->id() ?? 1;
        $jadwal = JadwalKonsultasi::create($data);

        return redirect()
            ->route('admin.jadwal.index', ['pekan' => $jadwal->tanggal_konsultasi, 'hari' => $jadwal->tanggal_konsultasi])
            ->with('success', 'Jadwal konsultasi berhasil disimpan.');
    }

    public function edit($id_jadwal)
    {
        Carbon::setLocale('id');
        $jadwal = JadwalKonsultasi::with('psikolog')->findOrFail($id_jadwal);

        return view('admin.jadwal.form', [
            'jadwal' => $jadwal,
            'psikologs' => Psikolog::orderBy('nama_psikolog')->get(),
            'jumlahAktif' => $this->jumlahAktif($jadwal),
            'tanggalAwal' => null,
        ]);
    }

    public function update(Request $request, $id_jadwal)
    {
        $jadwal = JadwalKonsultasi::findOrFail($id_jadwal);
        $data = $this->validasi($request, $jadwal);
        $jumlahAktif = $this->jumlahAktif($jadwal);

        if ($jumlahAktif > 0 && (int) $data['id_psikolog'] !== (int) $jadwal->id_psikolog) {
            return back()->withInput()->with('error',
                'Psikolog tidak dapat diganti karena jadwal ini sudah memiliki ' . $jumlahAktif . ' permintaan aktif.');
        }
        if ($data['kapasitas'] < $jumlahAktif) {
            return back()->withInput()->withErrors([
                'kapasitas' => 'Kapasitas tidak boleh kurang dari ' . $jumlahAktif . ' permintaan aktif.',
            ]);
        }
        if ($data['status_jadwal'] === 'dibatalkan' && $jumlahAktif > 0) {
            return back()->withInput()->withErrors([
                'status_jadwal' => 'Jadwal masih memiliki ' . $jumlahAktif . ' permintaan aktif. Selesaikan atau tolak permintaan tersebut sebelum membatalkan jadwal.',
            ]);
        }

        if ($bentrok = $this->cariBentrok($data, $jadwal->id_jadwal)) {
            return $this->kembaliBentrok($bentrok);
        }

        // Kuota sudah terisi penuh -> status otomatis "penuh"
        if ($data['status_jadwal'] === 'tersedia' && $jumlahAktif >= $data['kapasitas']) {
            $data['status_jadwal'] = 'penuh';
        }

        $jadwal->update($data);

        return redirect()
            ->route('admin.jadwal.index', ['pekan' => $jadwal->tanggal_konsultasi, 'hari' => $jadwal->tanggal_konsultasi])
            ->with('success', 'Perubahan jadwal konsultasi berhasil disimpan.');
    }

    public function destroy($id_jadwal)
    {
        $jadwal = JadwalKonsultasi::findOrFail($id_jadwal);

        // Jadwal yang pernah dipakai permintaan tidak dihapus agar riwayat tetap utuh
        $jumlahPermintaan = PermintaanKonsultasi::where('id_jadwal', $jadwal->id_jadwal)->count();
        if ($jumlahPermintaan > 0) {
            return back()->with('error',
                'Jadwal tidak dapat dihapus karena sudah memiliki ' . $jumlahPermintaan . ' permintaan konsultasi. Ubah statusnya menjadi Dibatalkan jika tidak lagi dipakai.');
        }

        $tanggal = $jadwal->tanggal_konsultasi;
        $jadwal->delete();

        return redirect()
            ->route('admin.jadwal.index', ['pekan' => $tanggal, 'hari' => $tanggal])
            ->with('success', 'Jadwal konsultasi berhasil dihapus.');
    }

    // ------------------------------------------------------------------

    private function validasi(Request $request, ?JadwalKonsultasi $jadwal = null): array
    {
        $aturanTanggal = ['required', 'date_format:Y-m-d'];
        // Jadwal baru tidak boleh di masa lalu; jadwal lama boleh tetap pada tanggalnya
        if (! $jadwal || $request->input('tanggal_konsultasi') !== Carbon::parse($jadwal->tanggal_konsultasi)->toDateString()) {
            $aturanTanggal[] = 'after_or_equal:today';
        }

        $data = $request->validate([
            'id_psikolog' => ['required', 'integer', 'exists:psikolog,id_psikolog'],
            'tanggal_konsultasi' => $aturanTanggal,
            'waktu_mulai' => ['required', 'date_format:H:i'],
            'waktu_selesai' => ['required', 'date_format:H:i', 'after:waktu_mulai'],
            'kapasitas' => ['required', 'integer', 'min:1', 'max:20'],
            'status_jadwal' => ['required', Rule::in(array_keys(self::STATUS))],
        ], [
            'id_psikolog.required' => 'Pilih psikolog penanggung jawab.',
            'id_psikolog.exists' => 'Psikolog tidak ditemukan.',
            'tanggal_konsultasi.required' => 'Tanggal konsultasi wajib diisi.',
            'tanggal_konsultasi.date_format' => 'Format tanggal tidak valid.',
            'tanggal_konsultasi.after_or_equal' => 'Tanggal konsultasi tidak boleh sebelum hari ini.',
            'waktu_mulai.required' => 'Waktu mulai wajib diisi.',
            'waktu_mulai.date_format' => 'Format waktu mulai tidak valid.',
            'waktu_selesai.required' => 'Waktu selesai wajib diisi.',
            'waktu_selesai.date_format' => 'Format waktu selesai tidak valid.',
            'waktu_selesai.after' => 'Waktu selesai harus setelah waktu mulai.',
            'kapasitas.required' => 'Kapasitas wajib diisi.',
            'kapasitas.min' => 'Kapasitas minimal 1.',
            'kapasitas.max' => 'Kapasitas maksimal 20.',
            'status_jadwal.required' => 'Pilih status jadwal.',
            'status_jadwal.in' => 'Status jadwal tidak valid.',
        ]);

        $data['waktu_mulai'] .= ':00';
        $data['waktu_selesai'] .= ':00';

        return $data;
    }

    /**
     * Bentrok = psikolog yang sama, tanggal yang sama, dan rentang waktu
     * beririsan dengan jadwal lain yang tidak dibatalkan.
     */
    private function cariBentrok(array $data, ?int $kecualiId = null): ?JadwalKonsultasi
    {
        if ($data['status_jadwal'] === 'dibatalkan') {
            return null;
        }

        return JadwalKonsultasi::where('id_psikolog', $data['id_psikolog'])
            ->whereDate('tanggal_konsultasi', $data['tanggal_konsultasi'])
            ->where('status_jadwal', '!=', 'dibatalkan')
            ->where('waktu_mulai', '<', $data['waktu_selesai'])
            ->where('waktu_selesai', '>', $data['waktu_mulai'])
            ->when($kecualiId, fn ($q) => $q->where('id_jadwal', '!=', $kecualiId))
            ->orderBy('waktu_mulai')
            ->first();
    }

    private function kembaliBentrok(JadwalKonsultasi $bentrok)
    {
        $rentang = str_replace(':', '.', substr($bentrok->waktu_mulai, 0, 5)) . '–'
            . str_replace(':', '.', substr($bentrok->waktu_selesai, 0, 5));

        return back()->withInput()->withErrors([
            'waktu_mulai' => 'Waktu jadwal bentrok dengan jadwal lain psikolog ini pada ' . $rentang . ' WIB. Pilih waktu lain.',
        ]);
    }

    private function jumlahAktif(JadwalKonsultasi $jadwal): int
    {
        return PermintaanKonsultasi::where('id_jadwal', $jadwal->id_jadwal)
            ->whereIn('status_permintaan', self::PERMINTAAN_AKTIF)
            ->count();
    }

    private function awalPekan(?string $tanggal): Carbon
    {
        try {
            $dasar = $tanggal ? Carbon::parse($tanggal) : Carbon::today();
        } catch (\Throwable $e) {
            $dasar = Carbon::today();
        }

        return $dasar->startOfWeek(Carbon::MONDAY)->startOfDay();
    }
}
