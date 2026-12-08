<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ArtikelEdukasi;
use Database\Seeders\ArtikelEdukasiSeeder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ArtikelController extends Controller
{
    /**
     * Daftar kategori standar artikel edukasi AMANKAN.
     */
    public const KATEGORI_LIST = [
        'Relasi aman',
        'Kesejahteraan diri',
        'Pemberdayaan',
        'Dukungan sosial',
        'Perlindungan diri',
        'Kesehatan mental',
        'Kemandirian',
    ];

    /**
     * Pastikan skema kolom tambahan dan data contoh awal tersedia.
     */
    protected function ensureInitialized(): void
    {
        try {
            ArtikelEdukasi::ensureSchema();

            if (ArtikelEdukasi::count() === 0 && !session('artikel_seeded_once')) {
                (new ArtikelEdukasiSeeder())->run();
                session(['artikel_seeded_once' => true]);
            }
        } catch (\Throwable $e) {
            // Abaikan bila database belum siap
        }
    }

    /**
     * Tampilkan halaman Daftar Artikel Edukasi (A15).
     */
    public function index(Request $request)
    {
        $this->ensureInitialized();

        $allArtikels = ArtikelEdukasi::orderBy('id_artikel', 'asc')->get();

        // Hitung 4 kartu metrik sesuai mockup A15
        $totalArtikel = $allArtikels->count();
        $totalDraft = $allArtikels->where('status_artikel', 'draft')->count();
        $totalTerbit = $allArtikels->where('status_artikel', 'terbit')->count();
        $totalArsip = $allArtikels->where('status_artikel', 'arsip')->count();

        $kategoriList = self::KATEGORI_LIST;

        return view('admin.artikel', [
            'artikels' => $allArtikels,
            'totalArtikel' => $totalArtikel,
            'totalDraft' => $totalDraft,
            'totalTerbit' => $totalTerbit,
            'totalArsip' => $totalArsip,
            'kategoriList' => $kategoriList,
            'filterStatus' => $request->query('status', ''),
            'filterKategori' => $request->query('kategori', ''),
            'filterSearch' => $request->query('q', ''),
        ]);
    }

    /**
     * Tampilkan halaman Editor Artikel Baru (A16).
     */
    public function create()
    {
        $this->ensureInitialized();

        $maxId = ArtikelEdukasi::max('id_artikel') ?? 0;
        $nextCode = 'AR-' . str_pad($maxId + 1, 3, '0', STR_PAD_LEFT);

        return view('admin.artikel_editor', [
            'isEdit' => false,
            'artikel' => null,
            'nextCode' => $nextCode,
            'kategoriList' => self::KATEGORI_LIST,
        ]);
    }

    /**
     * Simpan artikel edukasi baru ke database.
     */
    public function store(Request $request)
    {
        $this->ensureInitialized();

        $request->validate([
            'judul_artikel' => 'required|string|max:200',
            'kategori_artikel' => 'required|string|max:50',
            'penulis' => 'required|string|max:150',
            'ringkasan' => 'required|string|max:600',
            'isi_artikel' => 'required|string',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ], [
            'judul_artikel.required' => 'Judul artikel wajib diisi.',
            'kategori_artikel.required' => 'Kategori artikel wajib dipilih.',
            'penulis.required' => 'Nama penulis wajib diisi.',
            'ringkasan.required' => 'Ringkasan artikel wajib diisi.',
            'isi_artikel.required' => 'Isi artikel wajib diisi.',
        ]);

        $action = $request->input('action', 'draft');
        $status = match ($action) {
            'publish' => 'terbit',
            'archive' => 'arsip',
            default => 'draft',
        };

        $gambarPath = null;
        if ($request->hasFile('gambar')) {
            $dir = public_path('assets/images/articles');
            if (!is_dir($dir)) {
                @mkdir($dir, 0755, true);
            }
            $file = $request->file('gambar');
            $filename = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '_', $file->getClientOriginalName());
            $file->move($dir, $filename);
            $gambarPath = 'assets/images/articles/' . $filename;
        }

        $adminId = DB::table('admin')->value('id_admin') ?? 1;

        $data = [
            'id_admin' => $adminId,
            'judul_artikel' => $request->judul_artikel,
            'kategori_artikel' => $request->kategori_artikel,
            'isi_artikel' => $request->isi_artikel,
            'gambar' => $gambarPath,
            'status_artikel' => $status,
        ];

        if (Schema::hasColumn('artikel_edukasi', 'penulis')) {
            $data['penulis'] = $request->penulis;
        }
        if (Schema::hasColumn('artikel_edukasi', 'ringkasan')) {
            $data['ringkasan'] = $request->ringkasan;
        }
        if (Schema::hasColumn('artikel_edukasi', 'tanggal_diperbarui')) {
            $data['tanggal_diperbarui'] = now();
        }

        ArtikelEdukasi::create($data);

        $pesan = $status === 'terbit'
            ? 'Artikel berhasil diterbitkan.'
            : 'Draf artikel berhasil disimpan.';

        return redirect()->route('admin.artikel.index')->with('success', $pesan);
    }

    /**
     * Tampilkan halaman Editor Artikel (A16) untuk mengubah artikel yang ada.
     */
    public function edit($id)
    {
        $this->ensureInitialized();

        $artikel = ArtikelEdukasi::findOrFail($id);
        $nextCode = 'AR-' . str_pad($artikel->id_artikel, 3, '0', STR_PAD_LEFT);

        return view('admin.artikel_editor', [
            'isEdit' => true,
            'artikel' => $artikel,
            'nextCode' => $nextCode,
            'kategoriList' => self::KATEGORI_LIST,
        ]);
    }

    /**
     * Perbarui data artikel edukasi di database.
     */
    public function update(Request $request, $id)
    {
        $this->ensureInitialized();

        $artikel = ArtikelEdukasi::findOrFail($id);

        $request->validate([
            'judul_artikel' => 'required|string|max:200',
            'kategori_artikel' => 'required|string|max:50',
            'penulis' => 'required|string|max:150',
            'ringkasan' => 'required|string|max:600',
            'isi_artikel' => 'required|string',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ], [
            'judul_artikel.required' => 'Judul artikel wajib diisi.',
            'kategori_artikel.required' => 'Kategori artikel wajib dipilih.',
            'penulis.required' => 'Nama penulis wajib diisi.',
            'ringkasan.required' => 'Ringkasan artikel wajib diisi.',
            'isi_artikel.required' => 'Isi artikel wajib diisi.',
        ]);

        $action = $request->input('action', '');
        if ($action === 'publish') {
            $status = 'terbit';
        } elseif ($action === 'draft') {
            $status = 'draft';
        } elseif ($action === 'archive') {
            $status = 'arsip';
        } else {
            $status = $request->input('status_artikel', $artikel->status_artikel);
        }

        $gambarPath = $artikel->gambar;
        if ($request->hasFile('gambar')) {
            if ($gambarPath && file_exists(public_path($gambarPath))) {
                @unlink(public_path($gambarPath));
            }
            $dir = public_path('assets/images/articles');
            if (!is_dir($dir)) {
                @mkdir($dir, 0755, true);
            }
            $file = $request->file('gambar');
            $filename = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '_', $file->getClientOriginalName());
            $file->move($dir, $filename);
            $gambarPath = 'assets/images/articles/' . $filename;
        }

        $data = [
            'judul_artikel' => $request->judul_artikel,
            'kategori_artikel' => $request->kategori_artikel,
            'isi_artikel' => $request->isi_artikel,
            'gambar' => $gambarPath,
            'status_artikel' => $status,
        ];

        if (Schema::hasColumn('artikel_edukasi', 'penulis')) {
            $data['penulis'] = $request->penulis;
        }
        if (Schema::hasColumn('artikel_edukasi', 'ringkasan')) {
            $data['ringkasan'] = $request->ringkasan;
        }
        if (Schema::hasColumn('artikel_edukasi', 'tanggal_diperbarui')) {
            $data['tanggal_diperbarui'] = now();
        }

        $artikel->update($data);

        $pesan = match ($status) {
            'terbit' => 'Artikel berhasil diterbitkan.',
            'arsip' => 'Artikel berhasil diarsipkan.',
            default => 'Perubahan draf artikel berhasil disimpan.',
        };

        return redirect()->route('admin.artikel.index')->with('success', $pesan);
    }

    /**
     * Arsipkan atau pulihkan status artikel dari daftar editorial.
     */
    public function archive(Request $request, $id)
    {
        $this->ensureInitialized();

        $artikel = ArtikelEdukasi::findOrFail($id);

        if ($artikel->status_artikel === 'arsip') {
            $targetStatus = $request->input('target_status', 'draft');
            $artikel->status_artikel = in_array($targetStatus, ['draft', 'terbit'], true) ? $targetStatus : 'draft';
            $pesan = 'Artikel "' . $artikel->judul_artikel . '" berhasil dipulihkan ke draf.';
        } else {
            $artikel->status_artikel = 'arsip';
            $pesan = 'Artikel "' . $artikel->judul_artikel . '" berhasil diarsipkan dan tidak tampil di daftar publik.';
        }

        if (Schema::hasColumn('artikel_edukasi', 'tanggal_diperbarui')) {
            $artikel->tanggal_diperbarui = now();
        }

        $artikel->save();

        return redirect()->route('admin.artikel.index')->with('success', $pesan);
    }

    /**
     * Hapus artikel dari daftar editorial.
     */
    public function destroy($id)
    {
        $this->ensureInitialized();

        $artikel = ArtikelEdukasi::findOrFail($id);
        $judul = $artikel->judul_artikel;

        if ($artikel->gambar && file_exists(public_path($artikel->gambar))) {
            @unlink(public_path($artikel->gambar));
        }

        $artikel->delete();

        return redirect()->route('admin.artikel.index')
            ->with('success', 'Artikel "' . $judul . '" berhasil dihapus dari daftar editorial.');
    }

    /**
     * Tampilkan halaman Pratinjau / Baca Artikel (U19).
     */
    public function show($id)
    {
        $this->ensureInitialized();

        $artikel = ArtikelEdukasi::findOrFail($id);

        $artikelTerkait = ArtikelEdukasi::where('id_artikel', '!=', $artikel->id_artikel)
            ->where('status_artikel', 'terbit')
            ->limit(3)
            ->get();

        return view('admin.artikel_preview', [
            'artikel' => $artikel,
            'artikelTerkait' => $artikelTerkait,
            'isAdminPreview' => request()->routeIs('admin.artikel.*'),
        ]);
    }

    /**
     * Tampilkan halaman Katalog Publik Artikel Edukasi.
     */
    public function publicIndex(Request $request)
    {
        $this->ensureInitialized();

        $artikels = ArtikelEdukasi::where('status_artikel', 'terbit')
            ->orderBy('id_artikel', 'asc')
            ->get();

        $unggulan = $artikels->firstWhere('judul_artikel', 'Mengenali kekerasan yang tak selalu terlihat')
            ?? $artikels->first();

        return view('admin.artikel_katalog', [
            'artikels' => $artikels,
            'unggulan' => $unggulan,
            'kategoriList' => self::KATEGORI_LIST,
        ]);
    }
}
