<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\JadwalKonsultasi;
use App\Models\Pengguna;
use App\Models\PermintaanKonsultasi;
use App\Models\Psikolog;
use Carbon\Carbon;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

/**
 * USR-02 / KF-05 / UC-05 — Pendaftaran Konsultasi dan Pendampingan
 *
 * Pengguna melihat psikolog dan jadwal yang tersedia, mengajukan
 * permintaan konsultasi, memantau statusnya, dan membatalkannya.
 */
class KonsultasiController extends Controller
{
    public const TOPIK = [
        'Relasi dan pengelolaan emosi',
        'Kecemasan dan pengelolaan stres',
        'Harga diri dan pengembangan diri',
        'Pemulihan dari pengalaman kekerasan',
        'Keluarga dan pengasuhan',
        'Lainnya',
    ];

    /**
     * Daftar psikolog beserta jadwal terdekat yang masih tersedia.
     */
    public function index(Request $request)
    {
        Carbon::setLocale('id');
        $pengguna = $this->penggunaAktif();

        $cari = trim((string) $request->query('cari', ''));
        $fokus = (string) $request->query('fokus', '');

        $daftarFokus = Psikolog::query()
            ->orderBy('spesialisasi')
            ->distinct()
            ->pluck('spesialisasi');

        $psikologs = Psikolog::query()
            ->when($cari !== '', function ($q) use ($cari) {
                $q->where(function ($q2) use ($cari) {
                    $q2->where('nama_psikolog', 'like', "%{$cari}%")
                        ->orWhere('spesialisasi', 'like', "%{$cari}%");
                });
            })
            ->when($fokus !== '', fn ($q) => $q->where('spesialisasi', $fokus))
            ->get();

        // Jadwal terdekat yang masih bisa diajukan untuk tiap psikolog
        $jadwalTerdekat = JadwalKonsultasi::tersediaUntukPengguna()
            ->whereIn('id_psikolog', $psikologs->pluck('id_psikolog'))
            ->orderBy('tanggal_konsultasi')
            ->orderBy('waktu_mulai')
            ->get()
            ->groupBy('id_psikolog')
            ->map(fn ($items) => $items->first());

        // Psikolog dengan jadwal terdekat tampil lebih dulu
        $psikologs = $psikologs->sortBy(function ($p) use ($jadwalTerdekat) {
            $jadwal = $jadwalTerdekat->get($p->id_psikolog);

            return $jadwal ? $jadwal->waktuMulai()->timestamp : PHP_INT_MAX;
        })->values();

        $jumlahTersedia = $psikologs->filter(fn ($p) => $jadwalTerdekat->has($p->id_psikolog))->count();

        // Permintaan aktif terbaru milik pengguna
        $permintaanTerakhir = PermintaanKonsultasi::with('jadwal.psikolog')
            ->where('id_pengguna', $pengguna->id_pengguna)
            ->whereIn('status_permintaan', PermintaanKonsultasi::STATUS_AKTIF)
            ->orderByDesc('id_permintaan')
            ->first();

        return view('user.konsultasi.index', compact(
            'pengguna',
            'psikologs',
            'jadwalTerdekat',
            'jumlahTersedia',
            'daftarFokus',
            'cari',
            'fokus',
            'permintaanTerakhir'
        ));
    }

    /**
     * Profil psikolog, pilihan jadwal tersedia, dan formulir pengajuan.
     */
    public function show(Request $request, $id_psikolog)
    {
        Carbon::setLocale('id');
        $pengguna = $this->penggunaAktif();
        $psikolog = Psikolog::findOrFail($id_psikolog);

        $jadwals = JadwalKonsultasi::tersediaUntukPengguna()
            ->where('id_psikolog', $psikolog->id_psikolog)
            ->orderBy('tanggal_konsultasi')
            ->orderBy('waktu_mulai')
            ->get();

        // Dikelompokkan per tanggal untuk pilihan hari & jam
        $jadwalPerTanggal = $jadwals->groupBy(
            fn ($j) => Carbon::parse($j->tanggal_konsultasi)->toDateString()
        );

        $jadwalTerpilih = old('id_jadwal', $request->query('jadwal'));
        $tanggalTerpilih = optional($jadwals->firstWhere('id_jadwal', (int) $jadwalTerpilih))->tanggal_konsultasi
            ?? $jadwalPerTanggal->keys()->first();
        if ($tanggalTerpilih) {
            $tanggalTerpilih = Carbon::parse($tanggalTerpilih)->toDateString();
        }

        $riwayat = PermintaanKonsultasi::with('jadwal.psikolog')
            ->where('id_pengguna', $pengguna->id_pengguna)
            ->whereHas('jadwal', fn ($q) => $q->where('id_psikolog', $psikolog->id_psikolog))
            ->orderByDesc('id_permintaan')
            ->first();

        $topikList = self::TOPIK;

        return view('user.konsultasi.show', compact(
            'pengguna',
            'psikolog',
            'jadwalPerTanggal',
            'jadwalTerpilih',
            'tanggalTerpilih',
            'riwayat',
            'topikList'
        ));
    }

    /**
     * Menyimpan permintaan konsultasi (status awal: menunggu).
     */
    public function store(Request $request)
    {
        $pengguna = $this->penggunaAktif();

        $data = $request->validate([
            'id_jadwal' => ['required', 'integer', 'exists:jadwal_konsultasi,id_jadwal'],
            'nama_panggilan' => ['required', 'string', 'max:50'],
            'topik' => ['required', Rule::in(self::TOPIK)],
            'deskripsi' => ['nullable', 'string', 'max:1000'],
            'jenis_konsultasi' => ['required', Rule::in(array_keys(PermintaanKonsultasi::LABEL_METODE))],
            'persetujuan' => ['accepted'],
        ], [
            'id_jadwal.required' => 'Pilih jadwal konsultasi terlebih dahulu.',
            'id_jadwal.exists' => 'Jadwal yang dipilih tidak ditemukan.',
            'nama_panggilan.required' => 'Nama panggilan wajib diisi.',
            'nama_panggilan.max' => 'Nama panggilan maksimal 50 karakter.',
            'topik.required' => 'Pilih topik yang ingin dibahas.',
            'topik.in' => 'Topik yang dipilih tidak valid.',
            'deskripsi.max' => 'Hal yang ingin disampaikan maksimal 1000 karakter.',
            'jenis_konsultasi.required' => 'Pilih metode sesi.',
            'jenis_konsultasi.in' => 'Metode sesi tidak valid.',
            'persetujuan.accepted' => 'Centang persetujuan sebelum mengajukan konsultasi.',
        ]);

        $hasil = DB::transaction(function () use ($data, $pengguna) {
            // Kunci baris jadwal agar dua pengajuan bersamaan tidak melebihi kuota
            $jadwal = JadwalKonsultasi::whereKey($data['id_jadwal'])->lockForUpdate()->first();

            if (! $jadwal || $jadwal->status_jadwal !== 'tersedia' || $jadwal->sudahLewat()) {
                return ['gagal' => 'Jadwal ini sudah tidak tersedia. Silakan pilih jadwal lain.'];
            }

            $sudahMengajukan = PermintaanKonsultasi::where('id_pengguna', $pengguna->id_pengguna)
                ->where('id_jadwal', $jadwal->id_jadwal)
                ->whereIn('status_permintaan', PermintaanKonsultasi::STATUS_AKTIF)
                ->exists();
            if ($sudahMengajukan) {
                return ['gagal' => 'Kamu sudah mengajukan konsultasi pada jadwal ini.'];
            }

            $terisi = $jadwal->jumlahPermintaanAktif();
            if ($terisi >= $jadwal->kapasitas) {
                return ['gagal' => 'Kuota jadwal ini sudah penuh. Silakan pilih jadwal lain.'];
            }

            // Baris pertama = topik (dipakai sebagai judul di dashboard psikolog)
            $deskripsi = $data['topik']
                . "\n\nNama panggilan: " . $data['nama_panggilan'];
            if (! empty($data['deskripsi'])) {
                $deskripsi .= "\n\n" . $data['deskripsi'];
            }

            $permintaan = PermintaanKonsultasi::create([
                'id_pengguna' => $pengguna->id_pengguna,
                'id_jadwal' => $jadwal->id_jadwal,
                'jenis_konsultasi' => $data['jenis_konsultasi'],
                'deskripsi_konsultasi' => $deskripsi,
                'status_permintaan' => 'menunggu',
            ]);

            if ($terisi + 1 >= $jadwal->kapasitas) {
                $jadwal->update(['status_jadwal' => 'penuh']);
            }

            return ['permintaan' => $permintaan];
        });

        if (isset($hasil['gagal'])) {
            return back()->withInput()->with('error', $hasil['gagal']);
        }

        $permintaan = $hasil['permintaan']->load('jadwal');

        return redirect()
            ->route('pengguna.konsultasi.detail', $permintaan->id_permintaan)
            ->with('success', 'Permintaan konsultasi ' . $permintaan->kode . ' berhasil dikirim. Status akan berubah setelah dikonfirmasi pendamping.');
    }

    /**
     * Daftar konsultasi milik pengguna beserta statusnya.
     */
    public function saya(Request $request)
    {
        Carbon::setLocale('id');
        $pengguna = $this->penggunaAktif();

        $cari = trim((string) $request->query('cari', ''));
        $status = (string) $request->query('status', '');
        $rentang = (string) $request->query('rentang', '');

        $basis = PermintaanKonsultasi::where('id_pengguna', $pengguna->id_pengguna);

        $jumlah = (clone $basis)
            ->selectRaw('status_permintaan, count(*) as total')
            ->groupBy('status_permintaan')
            ->pluck('total', 'status_permintaan');

        $hariIni = Carbon::today()->toDateString();

        $permintaans = (clone $basis)
            ->with('jadwal.psikolog')
            ->when(array_key_exists($status, PermintaanKonsultasi::LABEL_STATUS),
                fn ($q) => $q->where('status_permintaan', $status))
            ->when($rentang === 'mendatang',
                fn ($q) => $q->whereHas('jadwal', fn ($j) => $j->whereDate('tanggal_konsultasi', '>=', $hariIni)))
            ->when($rentang === 'lampau',
                fn ($q) => $q->whereHas('jadwal', fn ($j) => $j->whereDate('tanggal_konsultasi', '<', $hariIni)))
            ->when($cari !== '', function ($q) use ($cari) {
                $q->where(function ($q2) use ($cari) {
                    $q2->whereHas('jadwal.psikolog', fn ($p) => $p->where('nama_psikolog', 'like', "%{$cari}%"));
                    // Cari berdasarkan ID, contoh: KSL-2026-0086, P-0086, atau 86
                    if (preg_match('/(\d+)\s*$/', $cari, $m)) {
                        $q2->orWhere('id_permintaan', (int) $m[1]);
                    }
                });
            })
            ->orderByDesc('id_permintaan')
            ->paginate(10)
            ->withQueryString();

        return view('user.konsultasi.saya', compact(
            'pengguna',
            'permintaans',
            'jumlah',
            'cari',
            'status',
            'rentang'
        ));
    }

    /**
     * Detail satu permintaan konsultasi (tanpa catatan klinis).
     */
    public function detail($id_permintaan)
    {
        Carbon::setLocale('id');
        $pengguna = $this->penggunaAktif();
        $permintaan = $this->permintaanMilik($pengguna, $id_permintaan);

        return view('user.konsultasi.detail', compact('pengguna', 'permintaan'));
    }

    /**
     * Membatalkan permintaan yang masih menunggu atau terkonfirmasi.
     */
    public function batal($id_permintaan)
    {
        $pengguna = $this->penggunaAktif();
        $permintaan = $this->permintaanMilik($pengguna, $id_permintaan);

        if (! $permintaan->bisaDibatalkan()) {
            return back()->with('error', 'Konsultasi ' . $permintaan->kode . ' tidak dapat dibatalkan.');
        }

        DB::transaction(function () use ($permintaan) {
            $permintaan->update(['status_permintaan' => 'dibatalkan']);

            // Lepaskan kembali slot jadwal jika kuotanya kini tersedia
            $jadwal = JadwalKonsultasi::whereKey($permintaan->id_jadwal)->lockForUpdate()->first();
            if ($jadwal && $jadwal->status_jadwal === 'penuh'
                && $jadwal->jumlahPermintaanAktif() < $jadwal->kapasitas) {
                $jadwal->update(['status_jadwal' => 'tersedia']);
            }
        });

        return redirect()
            ->route('pengguna.konsultasi.detail', $permintaan->id_permintaan)
            ->with('success', 'Konsultasi ' . $permintaan->kode . ' berhasil dibatalkan dan slot jadwal telah dilepas.');
    }

    /**
     * Pengguna yang sedang login, dengan pola yang sama seperti
     * DashboardPenggunaController dan KomunitasController:
     * guard "web" lebih dulu, lalu sesi simulasi saat login luring.
     * Jika belum login, pengguna diarahkan ke halaman masuk.
     */
    protected function penggunaAktif(): Pengguna
    {
        $pengguna = Auth::guard('web')->user();
        if ($pengguna instanceof Pengguna) {
            return $pengguna;
        }

        if (session()->has('pengguna_simulasi')) {
            $email = session('pengguna_simulasi.email');
            $cocok = $email ? Pengguna::where('email', $email)->first() : null;
            if ($cocok) {
                return $cocok;
            }
        }

        throw new HttpResponseException(
            redirect()->route('login')->with('error', 'Silakan masuk terlebih dahulu untuk mengakses konsultasi.')
        );
    }

    // Hanya pemilik yang boleh melihat / membatalkan permintaannya
    protected function permintaanMilik(Pengguna $pengguna, $id_permintaan): PermintaanKonsultasi
    {
        return PermintaanKonsultasi::with('jadwal.psikolog')
            ->where('id_pengguna', $pengguna->id_pengguna)
            ->findOrFail($id_permintaan);
    }
}
