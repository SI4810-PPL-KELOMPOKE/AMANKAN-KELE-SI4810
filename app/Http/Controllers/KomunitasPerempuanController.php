<?php

namespace App\Http\Controllers;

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
        $komunitas = KomunitasPerempuan::all();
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
        $komunitas = KomunitasPerempuan::findOrFail($id_komunitas);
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
        return redirect()->route('adminkomunitas.index') -> with('succes', 'Data komunitas berhasil diperbaharui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id_komunitas)
    {
        $komunitas = KomunitasPerempuan::findOrFail($id_komunitas);
        $komunitas->delete();
        return redirect()->route('adminkomunitas.index') -> with('succes', 'Data komunitas berhasil dihapus.');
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

    public function permintaanAnggota(string $id_komunitas)
    {
        $komunitas = KomunitasPerempuan::findOrFail($id_komunitas);
        $permintaan = $komunitas->keanggotaan()->where('status_keanggotaan' , 'menunggu')->get();
        return view ('komunitas.permintaan', compact('komunitas', 'permintaan'));
    }
}
