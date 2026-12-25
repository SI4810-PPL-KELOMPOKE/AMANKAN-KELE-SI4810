<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Models\KeanggotaanKomunitas;
use App\Models\KomunitasPerempuan;
use App\Models\pendaftaranProgram;
use App\Models\ProgramPemberdayaan;


class DashboardController extends Controller
{
    public function index()
    {
        $awalBulan = now()->startOfMonth();
        $akhirBulan = now()->endOfMonth();
        $awalMinggu = now()->startOfWeek();
        $akhirMinggu = now()->endOfWeek();

        // Statistik laporan
        $totalLaporanPeriode = DB::table('laporan_kekerasan')
            ->whereBetween('tanggal_laporan', [$awalBulan, $akhirBulan])
            ->count();

        $menungguVerifikasi = DB::table('laporan_kekerasan')
            ->where('status_laporan', 'diajukan')
            ->count();

        $statusLaporan = DB::table('laporan_kekerasan')
            ->whereBetween('tanggal_laporan', [$awalBulan, $akhirBulan])
            ->select('status_laporan', DB::raw('COUNT(*) as jumlah'))
            ->groupBy('status_laporan')
            ->pluck('jumlah', 'status_laporan');

        $daftarStatus = [
            ['key' => 'diajukan', 'label' => 'Menunggu verifikasi', 'warna' => 'bg-[#dfa3ac]'],
            ['key' => 'diverifikasi', 'label' => 'Diverifikasi', 'warna' => 'bg-[#493653]'],
            ['key' => 'diproses', 'label' => 'Dalam proses', 'warna' => 'bg-[#8ca99a]'],
            ['key' => 'selesai', 'label' => 'Selesai', 'warna' => 'bg-[#b7afbb]'],
            ['key' => 'ditolak', 'label' => 'Ditolak', 'warna' => 'bg-[#88612d]'],
        ];

        $distribusiStatus = collect($daftarStatus)->map(function ($item) use ($statusLaporan) {
            $item['jumlah'] = (int) ($statusLaporan[$item['key']] ?? 0);
            return $item;
        });

        // Grafik laporan enam bulan terakhir
        $trenLaporan = collect();
        for ($i = 5; $i >= 0; $i--) {
            $bulan = now()->locale('id')->startOfMonth()->subMonths($i);
            $jumlah = DB::table('laporan_kekerasan')
                ->whereYear('tanggal_laporan', $bulan->year)
                ->whereMonth('tanggal_laporan', $bulan->month)
                ->count();

            $trenLaporan->push([
                'nama' => $bulan->translatedFormat('F'),
                'singkat' => $bulan->translatedFormat('M'),
                'jumlah' => $jumlah,
            ]);
        }

        $maksimum = max(1, (int) $trenLaporan->max('jumlah'));
        $trenLaporan = $trenLaporan->map(function ($item) use ($maksimum) {
            $item['tinggi'] = max(4, (int) round(($item['jumlah'] / $maksimum) * 126));
            return $item;
        });

        // Antrean laporan terbaru. Identitas pelapor tidak ditampilkan.
        $laporanTerbaru = DB::table('laporan_kekerasan')
            ->orderByDesc('tanggal_laporan')
            ->limit(4)
            ->get()
            ->map(function ($laporan) {
                $laporan->nomor_laporan = 'AMK-' . date('Y', strtotime($laporan->tanggal_laporan))
                    . '-' . str_pad($laporan->id_laporan, 4, '0', STR_PAD_LEFT);
                $laporan->alias_tampilan = 'Pelapor #' . str_pad($laporan->id_pengguna, 4, '0', STR_PAD_LEFT);

                $status = [
                    'diajukan' => ['label' => 'Menunggu verifikasi', 'kelas' => 'waiting'],
                    'diverifikasi' => ['label' => 'Diverifikasi', 'kelas' => 'review'],
                    'diproses' => ['label' => 'Dalam proses', 'kelas' => 'followup'],
                    'selesai' => ['label' => 'Selesai', 'kelas' => 'review'],
                    'ditolak' => ['label' => 'Ditolak', 'kelas' => 'waiting'],
                ];

                $info = $status[$laporan->status_laporan] ?? ['label' => ucfirst($laporan->status_laporan), 'kelas' => 'waiting'];
                $laporan->label_status = $info['label'];
                $laporan->kelas_status = $info['kelas'];
                return $laporan;
            });

        // Konsultasi yang disetujui dan dijadwalkan pada minggu berjalan
        $konsultasiMingguIni = DB::table('permintaan_konsultasi as pk')
            ->join('jadwal_konsultasi as jk', 'pk.id_jadwal', '=', 'jk.id_jadwal')
            ->where('pk.status_permintaan', 'disetujui')
            ->whereBetween('jk.tanggal_konsultasi', [
                $awalMinggu->toDateString(),
                $akhirMinggu->toDateString()
            ])
            ->count();

        $konsultasiDashboard = DB::table('permintaan_konsultasi as pk')
            ->join('jadwal_konsultasi as jk', 'pk.id_jadwal', '=', 'jk.id_jadwal')
            ->join('pengguna as p', 'pk.id_pengguna', '=', 'p.id_pengguna')
            ->select(
                'pk.id_permintaan',
                'pk.status_permintaan',
                'jk.tanggal_konsultasi',
                'p.nama_pengguna'
            )
            ->whereIn('pk.status_permintaan', ['menunggu', 'disetujui'])
            ->orderBy('jk.tanggal_konsultasi')
            ->limit(2)
            ->get();

        // Bantuan darurat
        $pengajuanMenunggu = DB::table('pengajuan_darurat')
            ->where('status_pengajuan', 'menunggu')
            ->count();

        $pengajuanDashboard = DB::table('pengajuan_darurat')
            ->orderByDesc('waktu_pengajuan')
            ->limit(2)
            ->get();

        // Program dan jumlah peserta
        $programDashboard = DB::table('program_pemberdayaan as pp')
            ->leftJoin('pendaftaran_program as pda', 'pp.id_program', '=', 'pda.id_program')
            ->select(
                'pp.id_program',
                'pp.nama_program',
                'pp.kapasitas',
                DB::raw("SUM(CASE WHEN pda.status_pendaftaran = 'diterima' THEN 1 ELSE 0 END) as jumlah_diterima"),
                DB::raw("SUM(CASE WHEN pda.status_pendaftaran = 'menunggu' THEN 1 ELSE 0 END) as jumlah_menunggu")
            )
            ->groupBy('pp.id_program', 'pp.nama_program', 'pp.kapasitas')
            ->orderByDesc('pp.id_program')
            ->limit(2)
            ->get();

        // Artikel dan materi
        $artikelDashboard = DB::table('artikel_edukasi')
            ->select('id_artikel', 'judul_artikel', 'status_artikel')
            ->orderByDesc('id_artikel')
            ->limit(1)
            ->get();

        $materiDashboard = DB::table('materi_psikoedukasi')
            ->select('id_materi', 'judul_materi', 'status_materi')
            ->orderByDesc('id_materi')
            ->limit(1)
            ->get();

        // Komunitas dan permintaan keanggotaan
        $totalPermintaanKomunitas = DB::table('keanggotaan_komunitas')
            ->where('status_keanggotaan', 'menunggu')
            ->count();

        $komunitasDashboard = DB::table('komunitas_perempuan as kp')
            ->leftJoin('keanggotaan_komunitas as kk', 'kp.id_komunitas', '=', 'kk.id_komunitas')
            ->select(
                'kp.id_komunitas',
                'kp.nama_komunitas',
                DB::raw("SUM(CASE WHEN kk.status_keanggotaan = 'menunggu' THEN 1 ELSE 0 END) as jumlah_permintaan")
            )
            ->groupBy('kp.id_komunitas', 'kp.nama_komunitas')
            ->orderByDesc('kp.id_komunitas')
            ->limit(2)
            ->get();

        $adminAktif = Auth::guard('admin')->user();

        return view('admin.dashboard', compact(
            'totalLaporanPeriode',
            'menungguVerifikasi',
            'konsultasiMingguIni',
            'pengajuanMenunggu',
            'trenLaporan',
            'distribusiStatus',
            'laporanTerbaru',
            'programDashboard',
            'pengajuanDashboard',
            'konsultasiDashboard',
            'artikelDashboard',
            'materiDashboard',
            'komunitasDashboard',
            'totalPermintaanKomunitas',
            'adminAktif'
        ));
    }
}
