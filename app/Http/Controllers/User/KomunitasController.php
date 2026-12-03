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
     * Ambil pengguna yang sedang login atau fallback ke data pengguna pertama untuk pratinjau.
     */
    private function resolvePengguna(): ?Pengguna
    {
        $user = Auth::user();
        if ($user instanceof Pengguna) {
            return $user;
        }

        return Pengguna::first();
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

        $keanggotaanMap = $pengguna
            ? KeanggotaanKomunitas::where('id_pengguna', $pengguna->id_pengguna)
                ->orderByDesc('id_keanggotaan')
                ->get()
                ->keyBy('id_komunitas')
            : collect();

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

        $keanggotaanMap = $pengguna
            ? KeanggotaanKomunitas::where('id_pengguna', $pengguna->id_pengguna)
                ->orderByDesc('id_keanggotaan')
                ->get()
                ->keyBy('id_komunitas')
            : collect();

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

    // Mengajukan permintaan bergabung
    public function join(Request $request, $id_komunitas)
    {
        $request->validate([
            'nama_panggilan' => 'required|string|max:100',
            'wilayah_domisili' => 'required|string|max:120',
            'alasan_bergabung' => 'required|string|max:1000',
            'setuju_privasi' => 'accepted',
        ], [
            'nama_panggilan.required' => 'Nama panggilan wajib diisi.',
            'wilayah_domisili.required' => 'Wilayah domisili wajib diisi.',
            'alasan_bergabung.required' => 'Alasan bergabung wajib diisi.',
            'setuju_privasi.accepted' => 'Kamu perlu menyetujui kesepakatan privasi komunitas.',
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
            if ($existingMembership->status_keanggotaan === 'keluar') {
                $existingMembership->update([
                    'status_keanggotaan' => 'menunggu',
                ]);

                return back()->with('success', 'Permintaan bergabung ke ' . $komunitas->nama_komunitas . ' berhasil dikirim. Tunggu konfirmasi admin.');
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

        return back()->with('success', 'Permintaan bergabung ke ' . $komunitas->nama_komunitas . ' berhasil dikirim. Tunggu konfirmasi admin.');
    }
}
