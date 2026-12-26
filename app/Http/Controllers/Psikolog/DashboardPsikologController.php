<?php

namespace App\Http\Controllers\Psikolog;

use App\Http\Controllers\Controller;
use App\Models\Psikolog;
use App\Models\JadwalKonsultasi;
use App\Models\PermintaanKonsultasi;
use App\Models\CatatanKonsultasi;
use App\Models\MateriPsikoedukasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class DashboardPsikologController extends Controller
{
    public function index(Request $request)
    {
        Carbon::setLocale('id');

        // Mengambil profil psikolog yang sedang login (guard psikolog atau simulasi)
        $psikolog = Auth::guard('psikolog')->user();

        if (!$psikolog && session()->has('psikolog_simulasi')) {
            $sim = session('psikolog_simulasi');
            $psikolog = new Psikolog([
                'nama_psikolog' => $sim['nama_psikolog'] ?? 'Dina Prameswari, M.Psi.',
                'email' => $sim['email'] ?? 'dina.prameswari@amankankele.com',
                'spesialisasi' => $sim['spesialisasi'] ?? 'Klinis Dewasa & Relasi',
            ]);
            $psikolog->id_psikolog = $sim['id_psikolog'] ?? 1;
        }

        if (!$psikolog) {
            return redirect()->route('login');
        }

        $idPsikolog = $psikolog->id_psikolog;

        // Ucapan waktu berdasarkan jam saat ini
        $hour = Carbon::now()->hour;
        if ($hour < 11) {
            $salam = 'Selamat pagi';
        } elseif ($hour < 15) {
            $salam = 'Selamat siang';
        } elseif ($hour < 18) {
            $salam = 'Selamat sore';
        } else {
            $salam = 'Selamat malam';
        }

        // Tanggal minggu ini (Senin - Jumat)
        $now = Carbon::now();
        $startOfWeek = $now->copy()->startOfWeek(); // Senin
        $endOfWeek = $startOfWeek->copy()->addDays(4); // Jumat

        $weekDays = [];
        $dayLabels = ['Sen', 'Sel', 'Rab', 'Kam', 'Jum'];

        for ($i = 0; $i < 5; $i++) {
            $dayCarbon = $startOfWeek->copy()->addDays($i);
            $weekDays[] = [
                'day_name' => $dayLabels[$i],
                'date_num' => $dayCarbon->format('d'),
                'date_full' => $dayCarbon->format('Y-m-d'),
                'is_today' => $dayCarbon->isToday(),
            ];
        }

        // Tentukan tanggal aktif yang dipilih (default ke hari ini jika hari kerja, atau Kamis/Senin)
        $defaultSelectedDate = $weekDays[3]['date_full']; // Default ke Kamis sesuai desain figma, atau hari ini jika hari kerja
        foreach ($weekDays as $wDay) {
            if ($wDay['is_today']) {
                $defaultSelectedDate = $wDay['date_full'];
                break;
            }
        }
        $selectedDate = $request->query('tanggal', $defaultSelectedDate);

        // Statistik 1: Sesi minggu ini
        $sesiMingguIni = JadwalKonsultasi::where('id_psikolog', $idPsikolog)
            ->whereBetween('tanggal_konsultasi', [$startOfWeek->format('Y-m-d'), $endOfWeek->format('Y-m-d')])
            ->count();
        if ($sesiMingguIni === 0) {
            $sesiMingguIni = JadwalKonsultasi::where('id_psikolog', $idPsikolog)->count();
        }

        // Sesi pada tanggal aktif
        $selectedCarbon = Carbon::parse($selectedDate);
        $namaHariTerpilih = $selectedCarbon->translatedFormat('l');
        $sesiTanggalAktifCount = JadwalKonsultasi::where('id_psikolog', $idPsikolog)
            ->where('tanggal_konsultasi', $selectedDate)
            ->count();

        // Statistik 2: Permintaan baru
        $permintaanBaruCount = PermintaanKonsultasi::where('status_permintaan', 'menunggu')
            ->whereHas('jadwal', function ($q) use ($idPsikolog) {
                $q->where('id_psikolog', $idPsikolog);
            })->count();

        // Statistik 3: Catatan perlu dilengkapi (sesi selesai yang belum ada catatan atau total sesi selesai)
        $catatanPerluDilengkapiCount = PermintaanKonsultasi::where('status_permintaan', 'selesai')
            ->whereHas('jadwal', function ($q) use ($idPsikolog) {
                $q->where('id_psikolog', $idPsikolog);
            })->whereDoesntHave('catatan')->count();
        if ($catatanPerluDilengkapiCount === 0) {
            $catatanPerluDilengkapiCount = CatatanKonsultasi::where('id_psikolog', $idPsikolog)->count();
        }

        // Jadwal konsultasi pada hari terpilih (atau fallback jadwal minggu ini)
        $jadwalHariIni = JadwalKonsultasi::with(['permintaans.pengguna'])
            ->where('id_psikolog', $idPsikolog)
            ->where('tanggal_konsultasi', $selectedDate)
            ->orderBy('waktu_mulai')
            ->get();

        if ($jadwalHariIni->isEmpty()) {
            // Ambil jadwal terdekat jika hari terpilih kosong
            $jadwalHariIni = JadwalKonsultasi::with(['permintaans.pengguna'])
                ->where('id_psikolog', $idPsikolog)
                ->orderBy('tanggal_konsultasi')
                ->orderBy('waktu_mulai')
                ->take(3)
                ->get();
        }

        // Permintaan konsultasi yang sedang menunggu
        $permintaans = PermintaanKonsultasi::with(['jadwal', 'pengguna'])
            ->where('status_permintaan', 'menunggu')
            ->whereHas('jadwal', function ($q) use ($idPsikolog) {
                $q->where('id_psikolog', $idPsikolog);
            })
            ->orderBy('id_permintaan', 'asc')
            ->get();

        // Sesi untuk catatan klinis (ambil sesi selesai yang ada)
        $sesiSelesai = PermintaanKonsultasi::with(['jadwal', 'catatan', 'pengguna'])
            ->where('status_permintaan', 'selesai')
            ->whereHas('jadwal', function ($q) use ($idPsikolog) {
                $q->where('id_psikolog', $idPsikolog);
            })
            ->latest('id_permintaan')
            ->first();

        // Jika tidak ada sesi selesai, ambil salah satu permintaan aktif
        if (!$sesiSelesai) {
            $sesiSelesai = PermintaanKonsultasi::with(['jadwal', 'catatan', 'pengguna'])
                ->whereHas('jadwal', function ($q) use ($idPsikolog) {
                    $q->where('id_psikolog', $idPsikolog);
                })
                ->first();
        }

        $catatanAktif = $sesiSelesai?->catatan ?? CatatanKonsultasi::where('id_psikolog', $idPsikolog)->latest('id_catatan')->first();

        // Materi psikoedukasi tersimpan
        $materis = MateriPsikoedukasi::where('id_psikolog', $idPsikolog)
            ->orderBy('id_materi', 'desc')
            ->get();

        return view('psikolog.dashboard-psikolog', compact(
            'psikolog',
            'salam',
            'weekDays',
            'selectedDate',
            'namaHariTerpilih',
            'sesiMingguIni',
            'sesiTanggalAktifCount',
            'permintaanBaruCount',
            'catatanPerluDilengkapiCount',
            'jadwalHariIni',
            'permintaans',
            'sesiSelesai',
            'catatanAktif',
            'materis'
        ));
    }

    public function konfirmasiPermintaan(Request $request, $id)
    {
        $permintaan = PermintaanKonsultasi::findOrFail($id);
        $permintaan->status_permintaan = 'disetujui';
        $permintaan->save();

        if ($permintaan->jadwal) {
            $permintaan->jadwal->status_jadwal = 'penuh';
            $permintaan->jadwal->save();
        }

        return redirect()->route('psikolog.dashboard')
            ->with('success', 'Permintaan konsultasi P-' . str_pad($permintaan->id_permintaan, 4, '0', STR_PAD_LEFT) . ' berhasil dikonfirmasi.');
    }

    public function simpanCatatan(Request $request)
    {
        $request->validate([
            'id_permintaan' => 'required',
            'isi_catatan' => 'required|string',
            'tindak_lanjut' => 'nullable|string',
        ]);

        $psikolog = Psikolog::find(1) ?? Psikolog::first();
        $idPsikolog = $psikolog ? $psikolog->id_psikolog : 1;

        CatatanKonsultasi::updateOrCreate(
            ['id_permintaan' => $request->id_permintaan],
            [
                'id_psikolog' => $idPsikolog,
                'isi_catatan' => $request->isi_catatan,
                'tindak_lanjut' => $request->tindak_lanjut,
                'tanggal_catatan' => Carbon::now()->format('Y-m-d'),
            ]
        );

        $action = $request->input('action', 'simpan');
        $pesan = $action === 'draft' 
            ? 'Draf catatan sesi berhasil disimpan.' 
            : 'Catatan sesi klinis berhasil disimpan secara resmi ke database.';

        return redirect()->route('psikolog.dashboard')->with('success', $pesan);
    }

    public function simpanMateri(Request $request)
    {
        $request->validate([
            'judul_materi' => 'required|string|max:200',
            'kategori_materi' => 'required|string|max:50',
            'status_materi' => 'required|in:draft,terbit,arsip',
            'lampiran' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:10240',
        ]);

        $psikolog = Psikolog::find(1) ?? Psikolog::first();
        $idPsikolog = $psikolog ? $psikolog->id_psikolog : 1;

        $fileName = null;
        if ($request->hasFile('lampiran')) {
            $file = $request->file('lampiran');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $destination = public_path('uploads/materi');
            if (!file_exists($destination)) {
                mkdir($destination, 0755, true);
            }
            $file->move($destination, $fileName);
        }

        MateriPsikoedukasi::create([
            'id_psikolog' => $idPsikolog,
            'judul_materi' => $request->judul_materi,
            'isi_materi' => $request->isi_materi ?? $request->judul_materi,
            'kategori_materi' => $request->kategori_materi,
            'lampiran' => $fileName,
            'status_materi' => $request->status_materi,
        ]);

        return redirect()->route('psikolog.dashboard')
            ->with('success', 'Materi psikoedukasi "' . $request->judul_materi . '" berhasil disimpan.');
    }
}
