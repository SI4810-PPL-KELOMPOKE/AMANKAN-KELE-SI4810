<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    private const DAFTAR_STATUS = [
        ['key' => 'diajukan', 'label' => 'Menunggu verifikasi', 'warna' => 'bg-[#dfa3ac]'],
        ['key' => 'diverifikasi', 'label' => 'Diverifikasi', 'warna' => 'bg-[#493653]'],
        ['key' => 'diproses', 'label' => 'Dalam proses', 'warna' => 'bg-[#8ca99a]'],
        ['key' => 'selesai', 'label' => 'Selesai', 'warna' => 'bg-[#b7afbb]'],
        ['key' => 'ditolak', 'label' => 'Ditolak', 'warna' => 'bg-[#88612d]'],
    ];

    private const INFO_STATUS = [
        'diajukan' => ['label' => 'Menunggu verifikasi', 'kelas' => 'waiting'],
        'diverifikasi' => ['label' => 'Diverifikasi', 'kelas' => 'review'],
        'diproses' => ['label' => 'Dalam proses', 'kelas' => 'followup'],
        'selesai' => ['label' => 'Selesai', 'kelas' => 'review'],
        'ditolak' => ['label' => 'Ditolak', 'kelas' => 'waiting'],
    ];

    public function index()
    {
        return view('admin.dashboard', array_merge(
            $this->dataLaporan(),
            $this->dataKonsultasi(),
            $this->dataRingkasan(),
            ['adminAktif' => Auth::guard('admin')->user()]
        ));
    }

    private function dataLaporan(): array
    {
        return [
            'totalLaporanPeriode' => $this->queryBulanIni()->count(),
            'menungguVerifikasi' => $this->jumlahMenungguVerifikasi(),
            'distribusiStatus' => $this->distribusiStatus(),
            'trenLaporan' => $this->trenEnamBulan(),
            'laporanTerbaru' => $this->laporanTerbaru(),
        ];
    }

    private function queryLaporan()
    {
        return DB::table('laporan_kekerasan');
    }

    private function queryBulanIni()
    {
        return $this->queryLaporan()->whereBetween(
            'tanggal_laporan',
            [now()->startOfMonth(), now()->endOfMonth()]
        );
    }

    private function jumlahMenungguVerifikasi(): int
    {
        return $this->queryLaporan()->where('status_laporan', 'diajukan')->count();
    }

    private function distribusiStatus(): Collection
    {
        $query = $this->queryBulanIni();
        $query->select('status_laporan', DB::raw('COUNT(*) as jumlah'));
        $query->groupBy('status_laporan');
        $jumlah = $query->pluck('jumlah', 'status_laporan');

        return collect(self::DAFTAR_STATUS)->map(
            fn (array $item) => $item + ['jumlah' => (int) ($jumlah[$item['key']] ?? 0)]
        );
    }

    private function trenEnamBulan(): Collection
    {
        $tren = collect(range(5, 0))->map(fn (int $mundur) => $this->jumlahPerBulan($mundur));
        $maksimum = max(1, (int) $tren->max('jumlah'));

        return $tren->map(function (array $item) use ($maksimum) {
            $item['tinggi'] = max(4, (int) round(($item['jumlah'] / $maksimum) * 126));

            return $item;
        });
    }

    private function jumlahPerBulan(int $mundur): array
    {
        $bulan = now()->locale('id')->startOfMonth()->subMonths($mundur);

        $query = $this->queryLaporan();
        $query->whereYear('tanggal_laporan', $bulan->year);
        $query->whereMonth('tanggal_laporan', $bulan->month);

        return [
            'nama' => $bulan->translatedFormat('F'),
            'singkat' => $bulan->translatedFormat('M'),
            'jumlah' => $query->count(),
        ];
    }

    // Identitas pelapor tidak ditampilkan.
    private function laporanTerbaru(): Collection
    {
        $query = $this->queryLaporan()->orderByDesc('tanggal_laporan');
        $laporan = $query->limit(4)->get();

        return $laporan->map(fn (object $item) => $this->formatLaporan($item));
    }

    private function formatLaporan(object $laporan): object
    {
        $laporan->nomor_laporan = $this->nomorLaporan($laporan->tanggal_laporan, $laporan->id_laporan);
        $laporan->alias_tampilan = 'Pelapor #' . $this->empatDigit($laporan->id_pengguna);

        $status = $this->infoStatus($laporan->status_laporan);
        $laporan->label_status = $status['label'];
        $laporan->kelas_status = $status['kelas'];

        return $laporan;
    }

    private function nomorLaporan(string $tanggal, int|string $id): string
    {
        return 'AMK-' . date('Y', strtotime($tanggal)) . '-' . $this->empatDigit($id);
    }

    private function empatDigit(int|string|null $angka): string
    {
        return str_pad((string) $angka, 4, '0', STR_PAD_LEFT);
    }

    private function infoStatus(string $kode): array
    {
        return self::INFO_STATUS[$kode] ?? ['label' => ucfirst($kode), 'kelas' => 'waiting'];
    }

    private function dataKonsultasi(): array
    {
        return [
            'konsultasiMingguIni' => $this->jumlahMingguIni(),
            'konsultasiDashboard' => $this->antrean(),
        ];
    }

    private function queryDenganJadwal()
    {
        return DB::table('permintaan_konsultasi as pk')
            ->join('jadwal_konsultasi as jk', 'pk.id_jadwal', '=', 'jk.id_jadwal');
    }

    private function jumlahMingguIni(): int
    {
        $query = $this->queryDenganJadwal();
        $query->where('pk.status_permintaan', 'disetujui');
        $query->whereBetween('jk.tanggal_konsultasi', [
            now()->startOfWeek()->toDateString(),
            now()->endOfWeek()->toDateString(),
        ]);

        return $query->count();
    }

    private function antrean(): Collection
    {
        $query = $this->queryDenganJadwal();
        $query->join('pengguna as p', 'pk.id_pengguna', '=', 'p.id_pengguna');
        $query->select('pk.id_permintaan', 'pk.status_permintaan', 'jk.tanggal_konsultasi', 'p.nama_pengguna');
        $query->whereIn('pk.status_permintaan', ['menunggu', 'disetujui']);
        $query->orderBy('jk.tanggal_konsultasi');

        return $query->limit(2)->get();
    }

    private function dataRingkasan(): array
    {
        return [
            'pengajuanMenunggu' => $this->jumlahMenunggu('pengajuan_darurat', 'status_pengajuan'),
            'pengajuanDashboard' => $this->pengajuanTerbaru(),
            'programDashboard' => $this->program(),
            'artikelDashboard' => $this->kontenTerbaru('artikel_edukasi', 'id_artikel', ['judul_artikel', 'status_artikel']),
            'materiDashboard' => $this->kontenTerbaru('materi_psikoedukasi', 'id_materi', ['judul_materi', 'status_materi']),
            'totalPermintaanKomunitas' => $this->jumlahMenunggu('keanggotaan_komunitas', 'status_keanggotaan'),
            'komunitasDashboard' => $this->komunitas(),
        ];
    }

    private function jumlahMenunggu(string $tabel, string $kolomStatus): int
    {
        return DB::table($tabel)->where($kolomStatus, 'menunggu')->count();
    }

    private function pengajuanTerbaru(): Collection
    {
        $query = DB::table('pengajuan_darurat')->orderByDesc('waktu_pengajuan');

        return $query->limit(2)->get();
    }

    private function kontenTerbaru(string $tabel, string $kolomId, array $kolom): Collection
    {
        $query = DB::table($tabel)->select($kolomId, ...$kolom);
        $query->orderByDesc($kolomId);

        return $query->limit(1)->get();
    }

    private function program(): Collection
    {
        $query = DB::table('program_pemberdayaan as pp');
        $query->leftJoin('pendaftaran_program as pda', 'pp.id_program', '=', 'pda.id_program');
        $query->select(
            'pp.id_program',
            'pp.nama_program',
            'pp.kapasitas',
            DB::raw("SUM(CASE WHEN pda.status_pendaftaran = 'diterima' THEN 1 ELSE 0 END) as jumlah_diterima"),
            DB::raw("SUM(CASE WHEN pda.status_pendaftaran = 'menunggu' THEN 1 ELSE 0 END) as jumlah_menunggu")
        );
        $query->groupBy('pp.id_program', 'pp.nama_program', 'pp.kapasitas');
        $query->orderByDesc('pp.id_program');

        return $query->limit(2)->get();
    }

    private function komunitas(): Collection
    {
        $query = DB::table('komunitas_perempuan as kp');
        $query->leftJoin('keanggotaan_komunitas as kk', 'kp.id_komunitas', '=', 'kk.id_komunitas');
        $query->select(
            'kp.id_komunitas',
            'kp.nama_komunitas',
            DB::raw("SUM(CASE WHEN kk.status_keanggotaan = 'menunggu' THEN 1 ELSE 0 END) as jumlah_permintaan")
        );
        $query->groupBy('kp.id_komunitas', 'kp.nama_komunitas');
        $query->orderByDesc('kp.id_komunitas');

        return $query->limit(2)->get();
    }
}