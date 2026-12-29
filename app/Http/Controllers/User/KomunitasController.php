<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\KomunitasPerempuan;
use App\Models\KeanggotaanKomunitas;
use App\Models\Pengguna;

class KomunitasController extends Controller
{
    /**
     * Ambil pengguna yang sedang login atau fallback ke data pengguna simulasi / pertama.
     */
    private function resolvePengguna(): ?Pengguna
    {
        $user = Auth::guard('web')->user();
        if ($user instanceof Pengguna) {
            return $user;
        }

        if (session()->has('pengguna_simulasi')) {
            $simEmail = session('pengguna_simulasi.email');
            if ($simEmail) {
                $matched = Pengguna::where('email', $simEmail)->first();
                if ($matched) {
                    return $matched;
                }
            }
        }

        return Pengguna::first();
    }

    /**
     * Ambil peta keanggotaan pengguna saat ini keyed by id_komunitas.
     */
    private function getKeanggotaanMap(?Pengguna $pengguna)
    {
        if (!$pengguna) {
            return collect();
        }

        return KeanggotaanKomunitas::where('id_pengguna', $pengguna->id_pengguna)
            ->orderByDesc('id_keanggotaan')
            ->get()
            ->keyBy('id_komunitas');
    }

    // Menampilkan daftar komunitas aktif
    public function index(Request $request)
    {
        $pengguna = $this->resolvePengguna();

        $komunitas = KomunitasPerempuan::where('status_komunitas', 'aktif')
            ->withCount([
                'keanggotaan as total_anggota' => fn ($q) => $q->where('status_keanggotaan', 'aktif'),
            ])
            ->get();

        $wilayahList = $komunitas->pluck('wilayah')->filter()->unique()->values();

        $selectedId = $request->query('komunitas');
        $selectedKomunitas = $selectedId
            ? ($komunitas->firstWhere('id_komunitas', $selectedId) ?? $komunitas->first())
            : $komunitas->first();

        $keanggotaanMap = $this->getKeanggotaanMap($pengguna);

        return view('user.komunitas.index', compact(
            'komunitas',
            'wilayahList',
            'selectedKomunitas',
            'pengguna',
            'keanggotaanMap'
        ));
    }

    // Menampilkan detail komunitas
    public function show($id_komunitas)
    {
        $pengguna = $this->resolvePengguna();

        $komunitas = KomunitasPerempuan::where('status_komunitas', 'aktif')
            ->withCount([
                'keanggotaan as total_anggota' => fn ($q) => $q->where('status_keanggotaan', 'aktif'),
            ])
            ->findOrFail($id_komunitas);

        $keanggotaanMap = $this->getKeanggotaanMap($pengguna);
        $keanggotaan = $keanggotaanMap->get($komunitas->id_komunitas);

        $komunitasLain = KomunitasPerempuan::where('status_komunitas', 'aktif')
            ->where('id_komunitas', '!=', $komunitas->id_komunitas)
            ->withCount([
                'keanggotaan as total_anggota' => fn ($q) => $q->where('status_keanggotaan', 'aktif'),
            ])
            ->take(3)
            ->get();

        return view('user.komunitas.detail', compact(
            'komunitas',
            'pengguna',
            'keanggotaan',
            'keanggotaanMap',
            'komunitasLain'
        ));
    }

    // Menampilkan halaman Form Ajukan Keanggotaan (U12)
    public function ajukanForm($id_komunitas = null)
    {
        $pengguna = $this->resolvePengguna();

        $komunitasList = KomunitasPerempuan::where('status_komunitas', 'aktif')
            ->withCount([
                'keanggotaan as total_anggota' => fn ($q) => $q->where('status_keanggotaan', 'aktif'),
            ])
            ->get();

        $keanggotaanMap = $this->getKeanggotaanMap($pengguna);

        if ($id_komunitas !== null) {
            $komunitas = $komunitasList->firstWhere('id_komunitas', (int) $id_komunitas)
                ?? KomunitasPerempuan::where('status_komunitas', 'aktif')
                    ->withCount([
                        'keanggotaan as total_anggota' => fn ($q) => $q->where('status_keanggotaan', 'aktif'),
                    ])
                    ->findOrFail($id_komunitas);
        } else {
            $komunitas = $komunitasList->first(function ($item) use ($keanggotaanMap) {
                return !$keanggotaanMap->has($item->id_komunitas);
            }) ?? $komunitasList->first();
        }

        $wilayahOptions = $komunitasList->pluck('wilayah')
            ->merge(['Kota Bandung, Jawa Barat', 'Kota Cimahi, Jawa Barat', 'Kabupaten Garut, Jawa Barat', 'Daring · Jawa Barat'])
            ->filter()
            ->unique()
            ->values();

        return view('user.komunitas.ajukan', compact(
            'komunitas',
            'komunitasList',
            'pengguna',
            'keanggotaanMap',
            'wilayahOptions'
        ));
    }

    // Menampilkan daftar komunitas yang diikuti / diajukan oleh pengguna (U13)
    public function komunitasSaya()
    {
        $pengguna = $this->resolvePengguna();

        $keanggotaanList = $pengguna
            ? KeanggotaanKomunitas::with('komunitas')
                ->where('id_pengguna', $pengguna->id_pengguna)
                ->whereHas('komunitas')
                ->orderByDesc('id_keanggotaan')
                ->get()
            : collect();

        $counts = [
            'semua' => $keanggotaanList->count(),
            'menunggu' => $keanggotaanList->where('status_keanggotaan', 'menunggu')->count(),
            'aktif' => $keanggotaanList->where('status_keanggotaan', 'aktif')->count(),
            'ditolak' => $keanggotaanList->where('status_keanggotaan', 'ditolak')->count(),
        ];

        $wilayahList = $keanggotaanList
            ->pluck('komunitas.wilayah')
            ->filter()
            ->unique()
            ->values();

        return view('user.komunitas.saya', compact(
            'pengguna',
            'keanggotaanList',
            'counts',
            'wilayahList'
        ));
    }

    // Mengajukan permintaan bergabung
    public function join(Request $request, $id_komunitas)
    {
        $request->validate([
            'nama_panggilan' => 'required|string|max:100',
            'wilayah_domisili' => 'required|string|max:120',
            'alasan_bergabung' => 'required|string|min:5|max:1000',
            'setuju_privasi' => 'accepted',
        ], [
            'nama_panggilan.required' => 'Nama panggilan wajib diisi.',
            'wilayah_domisili.required' => 'Wilayah domisili wajib diisi.',
            'alasan_bergabung.required' => 'Tuliskan setidaknya satu kalimat tentang minatmu.',
            'alasan_bergabung.min' => 'Tuliskan setidaknya satu kalimat tentang minatmu.',
            'setuju_privasi.accepted' => 'Persetujuan menjaga privasi wajib dipilih.',
        ]);

        $pengguna = $this->resolvePengguna();
        if (!$pengguna) {
            return back()->with('error', 'Data pengguna tidak ditemukan.')->withInput();
        }

        $komunitas = KomunitasPerempuan::where('status_komunitas', 'aktif')
            ->findOrFail($id_komunitas);

        $existingMembership = KeanggotaanKomunitas::where('id_pengguna', $pengguna->id_pengguna)
            ->where('id_komunitas', $id_komunitas)
            ->first();

        if ($existingMembership) {
            if ($existingMembership->status_keanggotaan === 'ditolak') {
                $existingMembership->update([
                    'status_keanggotaan' => 'menunggu',
                ]);

                return redirect()
                    ->route('pengguna.komunitas.saya')
                    ->with('success', 'Permintaan bergabung ke ' . $komunitas->nama_komunitas . ' berhasil dikirim ulang. Tunggu konfirmasi admin.');
            }

            $statusText = $existingMembership->status_keanggotaan === 'aktif'
                ? 'Anda sudah terdaftar sebagai anggota aktif di komunitas ini.'
                : 'Permintaan bergabung Anda ke komunitas ini masih menunggu persetujuan.';

            return back()->with('error', $statusText)->withInput();
        }

        KeanggotaanKomunitas::create([
            'id_pengguna' => $pengguna->id_pengguna,
            'id_komunitas' => $komunitas->id_komunitas,
            'status_keanggotaan' => 'menunggu',
        ]);

        return redirect()
            ->route('pengguna.komunitas.saya')
            ->with('success', 'Permintaan bergabung ke ' . $komunitas->nama_komunitas . ' berhasil dikirim. Tunggu konfirmasi admin.');
    }

    // Keluar dari keanggotaan komunitas
    public function keluar($id_keanggotaan)
    {
        $pengguna = $this->resolvePengguna();
        if (!$pengguna) {
            return back()->with('error', 'Data pengguna tidak ditemukan.');
        }

        $keanggotaan = KeanggotaanKomunitas::with('komunitas')
            ->where('id_keanggotaan', $id_keanggotaan)
            ->where('id_pengguna', $pengguna->id_pengguna)
            ->firstOrFail();

        $namaKomunitas = $keanggotaan->komunitas->nama_komunitas ?? 'komunitas';
        $keanggotaan->delete();

        return redirect()
            ->route('pengguna.komunitas.saya')
            ->with('success', 'Keanggotaan Anda di ' . $namaKomunitas . ' telah diakhiri.');
    }
}
