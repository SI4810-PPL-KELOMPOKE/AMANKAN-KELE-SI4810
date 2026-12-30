<?php

namespace App\Http\Controllers\Psikolog;

use App\Http\Controllers\Controller;
use App\Models\CatatanKonsultasi;
use App\Models\PermintaanKonsultasi;
use App\Models\Psikolog;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Support\Facades\Log;

/**
 * UC-24 — Pengelolaan Catatan Konsultasi Psikologis
 *
 * Psikolog melihat sesi yang ditugaskan, lalu menambah, melihat,
 * menyunting, dan menghapus catatan klinis untuk sesi tersebut.
 * Sesi di luar penugasan tidak dapat dibuka (halaman Akses dibatasi).
 */
class CatatanKonsultasiController extends Controller
{
    // Status sesi yang tampil di daftar penugasan
    private const STATUS_DITUGASKAN = ['disetujui', 'selesai'];

    public function index(Request $request)
    {
        Carbon::setLocale('id');
        $psikolog = $this->psikologAktif();

        $cari = trim((string) $request->query('cari', ''));
        $filter = (string) $request->query('catatan', '');

        // Pencarian memakai ID / alias (KSL-2026-0079, P-0079, atau 79)
        $idCari = null;
        if ($cari !== '') {
            $idCari = preg_match('/(\d+)\s*$/', $cari, $m) ? (int) $m[1] : 0;
        }

        $sesi = $this->sesiDitugaskan($psikolog)
            ->with(['jadwal', 'catatan'])
            ->whereIn('status_permintaan', self::STATUS_DITUGASKAN)
            ->when($idCari !== null, fn ($q) => $q->where('id_permintaan', $idCari))
            ->when($filter === 'tersimpan', fn ($q) => $q->whereHas('catatan'))
            ->when($filter === 'belum_diisi', fn ($q) => $q->where('status_permintaan', 'selesai')->whereDoesntHave('catatan'))
            ->when($filter === 'belum_sesi', fn ($q) => $q->where('status_permintaan', 'disetujui')->whereDoesntHave('catatan'))
            ->get()
            ->sortByDesc(fn ($p) => optional($p->jadwal)->tanggal_konsultasi . ' ' . optional($p->jadwal)->waktu_mulai)
            ->values();

        $perluDilengkapi = $this->sesiDitugaskan($psikolog)
            ->with('jadwal')
            ->where('status_permintaan', 'selesai')
            ->whereDoesntHave('catatan')
            ->orderBy('id_permintaan')
            ->first();

        $terakhirDisimpan = CatatanKonsultasi::with('permintaan.jadwal')
            ->where('id_psikolog', $psikolog->id_psikolog)
            ->orderByDesc('tanggal_catatan')
            ->orderByDesc('id_catatan')
            ->first();

        return view('psikolog.catatan.index', compact(
            'psikolog', 'sesi', 'cari', 'filter', 'perluDilengkapi', 'terakhirDisimpan'
        ));
    }

    public function create(Request $request)
    {
        Carbon::setLocale('id');
        $psikolog = $this->psikologAktif();
        $sesiTersedia = $this->sesiTanpaCatatan($psikolog);

        $idTerpilih = (int) old('id_permintaan', $request->query('sesi'));
        if ($idTerpilih && ! $sesiTersedia->contains('id_permintaan', $idTerpilih)) {
            // Sesi diminta lewat URL, tapi bukan milik psikolog ini / sudah ada catatan
            $permintaan = PermintaanKonsultasi::with('catatan')->find($idTerpilih);
            if ($permintaan && $this->milikPsikolog($permintaan, $psikolog) && $permintaan->catatan) {
                return redirect()->route('psikolog.catatan.show', $permintaan->catatan->id_catatan)
                    ->with('success', 'Sesi ini sudah memiliki catatan.');
            }

            return $this->aksesDibatasi($psikolog);
        }

        $terpilih = $sesiTersedia->firstWhere('id_permintaan', $idTerpilih) ?? $sesiTersedia->first();

        return view('psikolog.catatan.form', [
            'psikolog' => $psikolog,
            'catatan' => null,
            'bagian' => array_fill_keys(array_keys(CatatanKonsultasi::BAGIAN_ISI), ''),
            'sesiTersedia' => $sesiTersedia,
            'terpilih' => $terpilih,
        ]);
    }

    public function store(Request $request)
    {
        $psikolog = $this->psikologAktif();
        $data = $this->validasi($request, false);

        $permintaan = PermintaanKonsultasi::with(['jadwal', 'catatan'])->find($data['id_permintaan']);
        if (! $permintaan || ! $this->milikPsikolog($permintaan, $psikolog)) {
            return $this->aksesDibatasi($psikolog);
        }
        if ($permintaan->status_permintaan !== 'selesai') {
            return back()->withInput()->with('error', 'Catatan hanya dapat ditambahkan untuk sesi yang sudah selesai.');
        }
        if ($permintaan->catatan) {
            return redirect()->route('psikolog.catatan.edit', $permintaan->catatan->id_catatan)
                ->with('error', 'Sesi ini sudah memiliki catatan. Silakan sunting catatan yang ada.');
        }

        $catatan = CatatanKonsultasi::create([
            'id_permintaan' => $permintaan->id_permintaan,
            'id_psikolog' => $psikolog->id_psikolog,
            'isi_catatan' => CatatanKonsultasi::susunIsi($data),
            'tindak_lanjut' => $data['tindak_lanjut'],
            'tanggal_catatan' => Carbon::now()->toDateString(),
        ]);

        return redirect()->route('psikolog.catatan.show', $catatan->id_catatan)
            ->with('success', 'Catatan sesi ' . CatatanKonsultasi::kodeSesi($permintaan) . ' berhasil disimpan.');
    }

    public function show($id_catatan)
    {
        Carbon::setLocale('id');
        $psikolog = $this->psikologAktif();
        $catatan = $this->catatanMilik($id_catatan, $psikolog);
        if (! $catatan) {
            return $this->aksesDibatasi($psikolog);
        }

        return view('psikolog.catatan.show', [
            'psikolog' => $psikolog,
            'catatan' => $catatan,
            'bagian' => $catatan->bagianIsi(),
        ]);
    }

    public function edit($id_catatan)
    {
        Carbon::setLocale('id');
        $psikolog = $this->psikologAktif();
        $catatan = $this->catatanMilik($id_catatan, $psikolog);
        if (! $catatan) {
            return $this->aksesDibatasi($psikolog);
        }

        return view('psikolog.catatan.form', [
            'psikolog' => $psikolog,
            'catatan' => $catatan,
            'bagian' => $catatan->bagianIsi(),
            'sesiTersedia' => collect(),
            'terpilih' => $catatan->permintaan,
        ]);
    }

    public function update(Request $request, $id_catatan)
    {
        $psikolog = $this->psikologAktif();
        $catatan = $this->catatanMilik($id_catatan, $psikolog);
        if (! $catatan) {
            return $this->aksesDibatasi($psikolog);
        }

        $data = $this->validasi($request, true);

        $catatan->update([
            'isi_catatan' => CatatanKonsultasi::susunIsi($data),
            'tindak_lanjut' => $data['tindak_lanjut'],
            'tanggal_catatan' => Carbon::now()->toDateString(),
        ]);

        // Jejak perubahan: siapa, kapan, alasan (tanpa isi klinis)
        Log::info('Catatan konsultasi diperbarui', [
            'id_catatan' => $catatan->id_catatan,
            'id_permintaan' => $catatan->id_permintaan,
            'id_psikolog' => $psikolog->id_psikolog,
            'alasan' => $data['alasan_perubahan'],
        ]);

        return redirect()->route('psikolog.catatan.show', $catatan->id_catatan)
            ->with('success', 'Perubahan catatan ' . CatatanKonsultasi::kodeSesi($catatan->permintaan) . ' berhasil disimpan.');
    }

    public function destroy(Request $request, $id_catatan)
    {
        $psikolog = $this->psikologAktif();
        $catatan = $this->catatanMilik($id_catatan, $psikolog);
        if (! $catatan) {
            return $this->aksesDibatasi($psikolog);
        }

        $data = $request->validate([
            'alasan_penghapusan' => ['required', 'string', 'min:5', 'max:255'],
        ], [
            'alasan_penghapusan.required' => 'Alasan penghapusan wajib diisi.',
            'alasan_penghapusan.min' => 'Alasan penghapusan minimal 5 karakter.',
            'alasan_penghapusan.max' => 'Alasan penghapusan maksimal 255 karakter.',
        ]);

        $kode = CatatanKonsultasi::kodeSesi($catatan->permintaan);

        Log::info('Catatan konsultasi dihapus', [
            'id_catatan' => $catatan->id_catatan,
            'id_permintaan' => $catatan->id_permintaan,
            'id_psikolog' => $psikolog->id_psikolog,
            'alasan' => $data['alasan_penghapusan'],
        ]);

        $catatan->delete();

        return redirect()->route('psikolog.catatan.index')
            ->with('success', 'Catatan ' . $kode . ' berhasil dihapus. Sesi tetap tercatat dan dapat diberi catatan baru.');
    }

    // ------------------------------------------------------------------

    private function validasi(Request $request, bool $sunting): array
    {
        $aturan = [
            'observasi' => ['required', 'string', 'max:2000'],
            'ringkasan' => ['required', 'string', 'max:2000'],
            'intervensi' => ['required', 'string', 'max:2000'],
            'tindak_lanjut' => ['required', 'string', 'max:2000'],
            'persetujuan' => ['accepted'],
        ];
        if ($sunting) {
            $aturan['alasan_perubahan'] = ['required', 'string', 'min:5', 'max:255'];
        } else {
            $aturan['id_permintaan'] = ['required', 'integer'];
        }

        return $request->validate($aturan, [
            'id_permintaan.required' => 'Pilih sesi yang ditugaskan.',
            'observasi.required' => 'Observasi wajib diisi.',
            'ringkasan.required' => 'Ringkasan sesi wajib diisi.',
            'intervensi.required' => 'Intervensi wajib diisi.',
            'tindak_lanjut.required' => 'Rencana tindak lanjut wajib diisi.',
            '*.max' => 'Isian terlalu panjang.',
            'alasan_perubahan.required' => 'Alasan perubahan wajib diisi.',
            'alasan_perubahan.min' => 'Alasan perubahan minimal 5 karakter.',
            'persetujuan.accepted' => 'Pastikan catatan tidak memuat data pribadi yang tidak diperlukan, lalu centang konfirmasi.',
        ]);
    }

    // Permintaan konsultasi pada jadwal milik psikolog ini
    private function sesiDitugaskan(Psikolog $psikolog)
    {
        return PermintaanKonsultasi::whereHas('jadwal',
            fn ($q) => $q->where('id_psikolog', $psikolog->id_psikolog));
    }

    private function sesiTanpaCatatan(Psikolog $psikolog)
    {
        return $this->sesiDitugaskan($psikolog)
            ->with('jadwal')
            ->where('status_permintaan', 'selesai')
            ->whereDoesntHave('catatan')
            ->orderBy('id_permintaan')
            ->get();
    }

    private function milikPsikolog(PermintaanKonsultasi $permintaan, Psikolog $psikolog): bool
    {
        return $permintaan->jadwal
            && (int) $permintaan->jadwal->id_psikolog === (int) $psikolog->id_psikolog;
    }

    // Catatan hanya terbuka bagi psikolog yang ditugaskan pada sesinya
    private function catatanMilik($id_catatan, Psikolog $psikolog): ?CatatanKonsultasi
    {
        $catatan = CatatanKonsultasi::with(['permintaan.jadwal', 'psikolog'])->find($id_catatan);

        if (! $catatan || ! $catatan->permintaan || ! $this->milikPsikolog($catatan->permintaan, $psikolog)) {
            return null;
        }

        return $catatan;
    }

    private function aksesDibatasi(Psikolog $psikolog)
    {
        return response()->view('psikolog.catatan.akses-dibatasi', compact('psikolog'), 403);
    }

    /**
     * Psikolog yang sedang login: guard "psikolog", lalu sesi simulasi
     * (logika sama dengan DashboardPsikologService::getPsikolog()).
     * Jika belum login, diarahkan ke halaman masuk.
     */
    private function psikologAktif(): Psikolog
    {
        $psikolog = Auth::guard('psikolog')->user();
        if ($psikolog instanceof Psikolog) {
            return $psikolog;
        }

        $simulasi = session('psikolog_simulasi');
        if ($simulasi) {
            $psikolog = new Psikolog([
                'nama_psikolog' => $simulasi['nama_psikolog'] ?? 'Dina Prameswari, M.Psi.',
                'email' => $simulasi['email'] ?? 'dina.prameswari@amankankele.com',
                'spesialisasi' => $simulasi['spesialisasi'] ?? 'Klinis Dewasa & Relasi',
            ]);
            $psikolog->id_psikolog = $simulasi['id_psikolog'] ?? 1;

            return $psikolog;
        }

        throw new HttpResponseException(redirect()->guest(route('login')));
    }
}
