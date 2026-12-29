<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\PertanyaanLaporan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PertanyaanLaporanController extends Controller
{
    // menampilkan daftar pertanyaan formulir laporan
    public function index()
    {
        $daftarPertanyaan = PertanyaanLaporan::orderBy('urutan', 'asc')
            ->orderBy('id_pertanyaan', 'asc')
            ->get();

        return view('admin.pertanyaan.index', compact('daftarPertanyaan'));
    }

    // menampilkan form tambah pertanyaan baru
    public function create()
    {
        $pertanyaan = null;
        $urutanBerikutnya = (PertanyaanLaporan::max('urutan') ?? 6) + 1;

        return view('admin.pertanyaan.form', compact('pertanyaan', 'urutanBerikutnya'));
    }

    // menyimpan pertanyaan baru ke database
    public function store(Request $request)
    {
        $validated = $request->validate([
            'teks_pertanyaan' => 'required|string|max:500',
            'tipe_isian'      => 'required|in:teks,paragraf,pilihan_ganda,checkbox,tanggal,angka',
            'pilihan_jawaban' => 'nullable|string',
            'wajib_diisi'     => 'nullable|boolean',
            'urutan'          => 'nullable|integer|min:1',
            'status_aktif'    => 'nullable|boolean',
        ], [
            'teks_pertanyaan.required' => 'Label pertanyaan wajib diisi.',
            'tipe_isian.required'      => 'Tipe jawaban wajib dipilih.',
        ]);

        // ubah daftar pilihan jadi format JSON
        $pilihanJson = null;
        if (in_array($validated['tipe_isian'], ['pilihan_ganda', 'checkbox']) && !empty($validated['pilihan_jawaban'])) {
            $barisOpsi = array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $validated['pilihan_jawaban']))));
            $pilihanJson = json_encode($barisOpsi, JSON_UNESCAPED_UNICODE);
        }

        $idAdmin = Auth::guard('admin')->id() ?? Admin::value('id_admin') ?? 1;

        PertanyaanLaporan::create([
            'id_admin'        => $idAdmin,
            'teks_pertanyaan' => $validated['teks_pertanyaan'],
            'tipe_isian'      => $validated['tipe_isian'],
            'pilihan_jawaban' => $pilihanJson,
            'wajib_diisi'     => (bool) ($validated['wajib_diisi'] ?? false),
            'urutan'          => $validated['urutan'] ?? ((PertanyaanLaporan::max('urutan') ?? 6) + 1),
            'status_aktif'    => (bool) ($validated['status_aktif'] ?? true),
        ]);

        return redirect()
            ->route('admin.pertanyaan.index')
            ->with('success', 'Pertanyaan formulir berhasil ditambahkan.');
    }

    // menampilkan form edit pertanyaan
    public function edit($id)
    {
        $pertanyaan = PertanyaanLaporan::findOrFail($id);
        $urutanBerikutnya = $pertanyaan->urutan;

        return view('admin.pertanyaan.form', compact('pertanyaan', 'urutanBerikutnya'));
    }

    // mengubah data pertanyaan di database
    public function update(Request $request, $id)
    {
        $pertanyaan = PertanyaanLaporan::findOrFail($id);

        $validated = $request->validate([
            'teks_pertanyaan' => 'required|string|max:500',
            'tipe_isian'      => 'required|in:teks,paragraf,pilihan_ganda,checkbox,tanggal,angka',
            'pilihan_jawaban' => 'nullable|string',
            'wajib_diisi'     => 'nullable|boolean',
            'urutan'          => 'nullable|integer|min:1',
            'status_aktif'    => 'nullable|boolean',
        ], [
            'teks_pertanyaan.required' => 'Label pertanyaan wajib diisi.',
            'tipe_isian.required'      => 'Tipe jawaban wajib dipilih.',
        ]);

        $pilihanJson = null;
        if (in_array($validated['tipe_isian'], ['pilihan_ganda', 'checkbox']) && !empty($validated['pilihan_jawaban'])) {
            $barisOpsi = array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $validated['pilihan_jawaban']))));
            $pilihanJson = json_encode($barisOpsi, JSON_UNESCAPED_UNICODE);
        }

        $pertanyaan->update([
            'teks_pertanyaan' => $validated['teks_pertanyaan'],
            'tipe_isian'      => $validated['tipe_isian'],
            'pilihan_jawaban' => $pilihanJson,
            'wajib_diisi'     => (bool) ($validated['wajib_diisi'] ?? false),
            'urutan'          => $validated['urutan'] ?? $pertanyaan->urutan,
            'status_aktif'    => (bool) ($validated['status_aktif'] ?? $pertanyaan->status_aktif),
        ]);

        return redirect()
            ->route('admin.pertanyaan.index')
            ->with('success', 'Pertanyaan formulir berhasil diperbarui.');
    }

    // menghapus pertanyaan tambahan
    public function destroy($id)
    {
        $pertanyaan = PertanyaanLaporan::findOrFail($id);
        $pertanyaan->delete();

        return redirect()
            ->route('admin.pertanyaan.index')
            ->with('success', 'Pertanyaan formulir berhasil dihapus.');
    }

    // mengubah status aktif pertanyaan
    public function toggleStatus($id)
    {
        $pertanyaan = PertanyaanLaporan::findOrFail($id);
        $pertanyaan->update([
            'status_aktif' => !$pertanyaan->status_aktif,
        ]);

        return redirect()
            ->route('admin.pertanyaan.index')
            ->with('success', 'Status aktif pertanyaan berhasil diperbarui.');
    }
}
