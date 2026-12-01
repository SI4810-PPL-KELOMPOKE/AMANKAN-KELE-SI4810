<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\PertanyaanLaporan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PertanyaanLaporanController extends Controller
{
    // tampilkan daftar pengaturan pertanyaan formulir laporan (Mockup A02)
    public function index()
    {
        $daftarPertanyaan = PertanyaanLaporan::orderBy('urutan', 'asc')
            ->orderBy('id_pertanyaan', 'asc')
            ->get();

        return view('admin.pertanyaan.index', compact('daftarPertanyaan'));
    }

    // tampilkan halaman form tambah pertanyaan baru (Mockup A03)
    public function create()
    {
        $pertanyaan = null;
        $urutanBerikutnya = (PertanyaanLaporan::max('urutan') ?? 6) + 1;

        return view('admin.pertanyaan.form', compact('pertanyaan', 'urutanBerikutnya'));
    }

    // simpan pertanyaan tambahan baru ke tabel pertanyaan_laporan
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

        // ubah pilihan jawaban per baris menjadi array JSON bila tipe pilihan_ganda / checkbox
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

    // tampilkan halaman form edit pertanyaan (Mockup A03)
    public function edit($id)
    {
        $pertanyaan = PertanyaanLaporan::findOrFail($id);
        $urutanBerikutnya = $pertanyaan->urutan;

        return view('admin.pertanyaan.form', compact('pertanyaan', 'urutanBerikutnya'));
    }

    // perbarui data pertanyaan di tabel pertanyaan_laporan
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

    // hapus pertanyaan tambahan dari formulir
    public function destroy($id)
    {
        $pertanyaan = PertanyaanLaporan::findOrFail($id);
        $pertanyaan->delete();

        return redirect()
            ->route('admin.pertanyaan.index')
            ->with('success', 'Pertanyaan formulir berhasil dihapus.');
    }

    // aktifkan atau nonaktifkan pertanyaan pada formulir pengguna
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
