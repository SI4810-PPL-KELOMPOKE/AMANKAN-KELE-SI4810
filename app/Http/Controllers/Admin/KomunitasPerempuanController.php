<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\KomunitasPerempuan;
use App\Models\KeanggotaanKomunitas;

class KomunitasPerempuanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
    $komunitas = KomunitasPerempuan::with('keanggotaan')->get();

    return view('komunitas.index', compact('komunitas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('komunitas.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_komunitas' => 'required|string|max:200',
            'deskripsi' => 'nullable|string',
            'wilayah' => 'required|string',
            'kontak' => 'nullable|string',
            'status_komunitas' => 'required|in:aktif,nonaktif',
        ]);
        $validated['id_admin'] = auth()->id() ?? 1;
        KomunitasPerempuan::create($validated);
        return redirect()->route('adminkomunitas.index')->with('Success', 'Komunitas berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id_komunitas)
    {
        $komunitas = KomunitasPerempuan::findOrFail($id_komunitas);
        return view('komunitas.show', compact('komunitas'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id_komunitas)
    {
        $komunitas = KomunitasPerempuan::find($id_komunitas) ?? new KomunitasPerempuan([
            'nama_komunitas' => 'Ruang Tumbuh Bandung',
            'wilayah' => 'Kota Bandung',
            'deskripsi' => 'Ruang dukungan sebaya untuk belajar mengenali emosi, menetapkan batas sehat, dan berbagi langkah kecil dalam suasana saling menghormati.',
            'status_komunitas' => 'aktif',
            'kontak' => 'Tim komunitas Bandung',
        ]);
        $komunitas->id_komunitas = $id_komunitas;
        return view('komunitas.edit', compact('komunitas'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id_komunitas)
    {
        $request->validate([
            'nama_komunitas' => 'required|string|max:200',
            'deskripsi' => 'nullable|string',
            'wilayah' => 'required|string',
            'kontak' => 'nullable|string',
            'status_komunitas' => 'required|in:aktif,nonaktif',
        ]);
        $komunitas = KomunitasPerempuan::findOrFail($id_komunitas);
        $komunitas->update([
            'nama_komunitas' => $request->nama_komunitas,
            'deskripsi' => $request->deskripsi,
            'wilayah' => $request->wilayah,
            'kontak' => $request->kontak,
            'status_komunitas' => $request->status_komunitas,
        ]);
        return redirect()->route('adminkomunitas.index')->with('succes', 'Data komunitas berhasil diperbaharui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id_komunitas)
    {
        $komunitas = KomunitasPerempuan::findOrFail($id_komunitas);
        $komunitas->delete();
        return redirect()->route('adminkomunitas.index')->with('succes', 'Data komunitas berhasil dihapus.');
    }

    public function anggota(string $id_komunitas)
    {
        $komunitas = KomunitasPerempuan::findOrFail($id_komunitas);
        $anggota = $komunitas->keanggotaan;
        return view('komunitas.anggota', compact('komunitas', 'anggota'));
    }

    public function statusAnggota(string $id_keanggotaan)
    {
        $anggota = KeanggotaanKomunitas::findOrFail($id_keanggotaan);
        $anggota->update(['status_keanggotaan' => 'aktif']);
        return back()->with('Succes', 'Permintaan keanggotaan berhasil disetujui');
    }

    /**
     * Tampilkan daftar komunitas beserta jumlah permintaan anggota yang menunggu.
     */
    public function daftarPermintaan()
    {
        $komunitasList = KomunitasPerempuan::withCount([
            'keanggotaan as total_anggota' => fn($q) => $q->where('status_keanggotaan', 'aktif'),
            'keanggotaan as total_menunggu' => fn($q) => $q->where('status_keanggotaan', 'menunggu'),
        ])->get();

        return view('komunitas.permintaan_komunitas', compact('komunitasList'));
    }

    /**
     * Tampilkan daftar permintaan anggota untuk komunitas tertentu.
     */
    public function permintaanAnggota(string $id_komunitas)
    {
        $komunitas = KomunitasPerempuan::withCount([
            'keanggotaan as total_anggota' => fn($q) => $q->where('status_keanggotaan', 'aktif'),
            'keanggotaan as total_menunggu' => fn($q) => $q->where('status_keanggotaan', 'menunggu'),
        ])->findOrFail($id_komunitas);

        $permintaan = $komunitas->keanggotaan()
            ->with('pengguna')
            ->where('status_keanggotaan', 'menunggu')
            ->get()
            ->map(function ($item) {
                $item->alias_code = 'K-' . str_pad($item->id_keanggotaan, 4, '0', STR_PAD_LEFT);
                return $item;
            });

        return view('komunitas.permintaan', compact('komunitas', 'permintaan'));
    }

    public function tolakAnggota(Request $request, $id_keanggotaan)
{
        $request->validate([
        'alasan_penolakan' => 'required|string|max:500',
        'pilihan_dukungan' => 'nullable|string',
         ]);

        $anggota = Keanggotaan::findOrFail($id_keanggotaan);

        $anggota->update([
        'status_keanggotaan' => 'ditolak',   // sesuaikan dengan nilai status di databasemu
        'alasan_penolakan'   => $request->alasan_penolakan,
        ]);

        return back()->with('success', 'Permintaan keanggotaan telah ditolak.');
}
}
