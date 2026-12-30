<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Pengguna;
use Illuminate\Http\Request;

class DashboardPenggunaController extends Controller
{
    public function index(Request $request)
    {
        $pengguna = $request->user('web');
        $simulasi = !$pengguna;

        if ($simulasi && !$request->session()->has('pengguna_simulasi')) {
            return redirect()->guest(route('login'));
        }

        // ID dari sesi simulasi tidak boleh dipakai untuk mengambil riwayat akun asli.
        if ($simulasi) {
            $pengguna = new Pengguna(['nama_pengguna' => session('pengguna_simulasi.nama_pengguna')]);
        }

        $jumlah = $simulasi ? collect() : $pengguna->pendaftaranProgram()
            ->whereIn('status_pendaftaran', ['diterima', 'menunggu'])
            ->selectRaw('status_pendaftaran, count(*) as jumlah')
            ->groupBy('status_pendaftaran')->pluck('jumlah', 'status_pendaftaran');

        return view('user.dashboard', [
            'pengguna' => $pengguna,
            'simulasi' => $simulasi,
            'laporanAktifCount' => $simulasi ? 0 : $pengguna->laporanKekerasan()
                ->whereIn('status_laporan', ['diajukan', 'dalam_peninjauan', 'diverifikasi', 'diproses'])->count(),
            'laporanTerbaru' => $simulasi ? null : $pengguna->laporanKekerasan()
                ->latest('tanggal_laporan')->latest('id_laporan')
                ->first(['id_laporan', 'status_laporan', 'tanggal_laporan']),
            'programTotalCount' => $jumlah->sum(),
            'programDiterimaCount' => $jumlah->get('diterima', 0),
            'programMenungguCount' => $jumlah->get('menunggu', 0),
            'daftarProgramPengguna' => $jumlah->isEmpty() ? collect() : $pengguna->pendaftaranProgram()
                ->whereIn('status_pendaftaran', $jumlah->keys())->latest('tanggal_daftar')->latest('id_pendaftaran')
                ->with('program:id_program,nama_program,tanggal_mulai,metode_program')
                ->limit(2)->get(['id_program', 'status_pendaftaran']),
            'konsultasiBerikutnya' => $simulasi ? null : $this->konsultasiBerikutnya($pengguna),
        ]);
    }

    private function konsultasiBerikutnya(Pengguna $pengguna)
    {
        $sekarang = now('Asia/Jakarta');

        return $pengguna->permintaanKonsultasi()
            ->select('permintaan_konsultasi.id_permintaan', 'permintaan_konsultasi.id_jadwal', 'jenis_konsultasi', 'status_permintaan')
            ->join('jadwal_konsultasi as j', 'j.id_jadwal', '=', 'permintaan_konsultasi.id_jadwal')
            ->whereIn('status_permintaan', ['disetujui', 'menunggu'])
            ->where('j.status_jadwal', '!=', 'dibatalkan')
            ->where(fn ($q) => $q->where('j.tanggal_konsultasi', '>', $sekarang->toDateString())
                ->orWhere(fn ($hari) => $hari->where('j.tanggal_konsultasi', $sekarang->toDateString())
                    ->where('j.waktu_selesai', '>', $sekarang->toTimeString())))
            ->with('jadwal.psikolog:id_psikolog,nama_psikolog,spesialisasi')
            ->orderBy('j.tanggal_konsultasi')->orderBy('j.waktu_mulai')->first();
    }
}
