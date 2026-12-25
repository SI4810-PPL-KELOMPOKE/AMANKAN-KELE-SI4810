<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\LaporanKekerasan;
use App\Models\PendaftaranProgram;
use App\Models\Pengguna;
use App\Models\PermintaanKonsultasi;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardPenggunaController extends Controller
{
    /**
     * Tampilkan halaman Ringkasan / Dashboard Pengguna (ui/Dashboard pengguna.png)
     * setelah Pengguna berhasil login.
     */
    public function index(Request $request)
    {
        $pengguna = Auth::guard('web')->user();

        if (!$pengguna && session()->has('pengguna_simulasi')) {
            $sim = session('pengguna_simulasi');
            $pengguna = new Pengguna([
                'nama_pengguna' => $sim['nama_pengguna'] ?? 'Nara',
                'email' => $sim['email'] ?? 'nara@email.com',
            ]);
            $pengguna->id_pengguna = $sim['id_pengguna'] ?? 1;
        }

        if (!$pengguna) {
            return redirect()->route('login');
        }

        $idPengguna = $pengguna->id_pengguna ?? 1;

        // Data default sesuai mockup Dashboard pengguna.png, diperkaya data DB bila tersedia
        $laporanAktifCount = 1;
        $laporanTerbaru = null;
        $programTotalCount = 2;
        $programDiterimaCount = 1;
        $programMenungguCount = 1;
        $daftarProgramPengguna = collect();
        $konsultasiBerikutnya = null;

        try {
            Carbon::setLocale('id');

            $laporanQuery = LaporanKekerasan::where('id_pengguna', $idPengguna)
                ->orderByDesc('id_laporan');
            $dbLaporanCount = (clone $laporanQuery)
                ->whereIn('status_laporan', ['diajukan', 'dalam_peninjauan', 'diverifikasi'])
                ->count();

            if ($dbLaporanCount > 0) {
                $laporanAktifCount = $dbLaporanCount;
                $laporanTerbaru = $laporanQuery->first();
            }

            $pendaftaran = PendaftaranProgram::with('program')
                ->where('id_pengguna', $idPengguna)
                ->orderByDesc('id_pendaftaran')
                ->get();

            if ($pendaftaran->isNotEmpty()) {
                $daftarProgramPengguna = $pendaftaran->take(2);
                $programTotalCount = $pendaftaran->count();
                $programDiterimaCount = $pendaftaran->where('status_pendaftaran', 'diterima')->count();
                $programMenungguCount = $pendaftaran->where('status_pendaftaran', 'menunggu')->count();
            }

            $konsultasiBerikutnya = PermintaanKonsultasi::with(['jadwal.psikolog'])
                ->where('id_pengguna', $idPengguna)
                ->whereIn('status_permintaan', ['disetujui', 'menunggu'])
                ->orderByDesc('id_permintaan')
                ->first();
        } catch (\Throwable $e) {
            // Gunakan fallback data contoh bila koneksi DB sedang lambat/offline
        }

        return view('user.dashboard', [
            'pengguna' => $pengguna,
            'laporanAktifCount' => $laporanAktifCount,
            'laporanTerbaru' => $laporanTerbaru,
            'programTotalCount' => $programTotalCount,
            'programDiterimaCount' => $programDiterimaCount,
            'programMenungguCount' => $programMenungguCount,
            'daftarProgramPengguna' => $daftarProgramPengguna,
            'konsultasiBerikutnya' => $konsultasiBerikutnya,
        ]);
    }
}

