<?php

namespace App\Http\Controllers\Psikolog;

use App\Http\Controllers\Controller;
use App\Models\MateriPsikoedukasi;
use App\Models\Psikolog;
use Database\Seeders\MateriPsikoedukasiSeeder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class MateriPsikoedukasiController extends Controller
{
    public const KATEGORI_LIST = [
        'Pengelolaan emosi',
        'Pengelolaan stres',
        'Relasi & komunikasi',
        'Regulasi diri',
        'Relasi sosial',
    ];

    public const AUDIENCE_LIST = [
        'Pengguna AMANKAN',
        'Peserta sesi konsultasi',
    ];

    /**
     * Ambil profil psikolog aktif atau fallback default sesuai mockup (Dina Prameswari, M.Psi.).
     */
    protected function resolvePsikolog(): Psikolog
    {
        $psikolog = null;
        try {
            $psikolog = Psikolog::find(1) ?? Psikolog::first();
        } catch (\Throwable $e) {
            // Fallback objek jika tabel belum siap
        }

        if (!$psikolog) {
            $psikolog = new Psikolog();
            $psikolog->id_psikolog = 1;
            $psikolog->nama_psikolog = 'Dina Prameswari, M.Psi.';
            $psikolog->email = 'dina.prameswari@amankankele.com';
            $psikolog->spesialisasi = 'Klinis Dewasa & Relasi';
        }

        return $psikolog;
    }

    /**
     * Pastikan skema kolom tambahan dan data contoh awal tersedia.
     */
    protected function ensureInitialized(): void
    {
        try {
            MateriPsikoedukasi::ensureSchema();

            if (MateriPsikoedukasi::count() === 0 && !session('materi_psikoedukasi_seeded_once')) {
                (new MateriPsikoedukasiSeeder())->run();
                session(['materi_psikoedukasi_seeded_once' => true]);
            }
        } catch (\Throwable $e) {
            // Abaikan bila koneksi DB belum tersedia
        }
    }

    /**
     * P08 — Daftar Materi Psikoedukasi.
     */
    public function index(Request $request)
    {
        $this->ensureInitialized();
        $psikolog = $this->resolvePsikolog();

        $materis = MateriPsikoedukasi::orderBy('id_materi', 'asc')->get();

        $materiTerbitUnggulan = $materis->firstWhere('status_materi', 'terbit');
        $materiDraftUnggulan = $materis->firstWhere('status_materi', 'draft');

        return view('psikolog.materi.index', [
            'psikolog' => $psikolog,
            'materis' => $materis,
            'materiTerbitUnggulan' => $materiTerbitUnggulan,
            'materiDraftUnggulan' => $materiDraftUnggulan,
            'kategoriList' => self::KATEGORI_LIST,
            'filterSearch' => $request->query('q', ''),
            'filterKategori' => $request->query('kategori', ''),
            'filterStatus' => $request->query('status', ''),
        ]);
    }

    /**
     * P10 — Form Tambah Materi Psikoedukasi Baru.
     */
    public function create()
    {
        $this->ensureInitialized();
        $psikolog = $this->resolvePsikolog();

        return view('psikolog.materi.create', [
            'psikolog' => $psikolog,
            'kategoriList' => self::KATEGORI_LIST,
            'audienceList' => self::AUDIENCE_LIST,
        ]);
    }

    /**
     * Simpan Materi Psikoedukasi Baru sebagai Draf (P10).
     */
    public function store(Request $request)
    {
        $this->ensureInitialized();
        $psikolog = $this->resolvePsikolog();

        $request->validate([
            'judul_materi' => 'required|string|max:200',
            'kategori_materi' => 'required|string|max:50',
            'ringkasan_materi' => 'required|string|max:600',
            'isi_materi' => 'required|string',
            'audience' => 'required|string|max:100',
            'lampiran' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:10240',
        ], [
            'judul_materi.required' => 'Judul materi wajib diisi.',
            'kategori_materi.required' => 'Kategori materi wajib dipilih.',
            'ringkasan_materi.required' => 'Ringkasan singkat materi wajib diisi.',
            'isi_materi.required' => 'Isi materi wajib diisi.',
            'lampiran.mimes' => 'Format lampiran harus berupa PDF, JPG, atau PNG.',
            'lampiran.max' => 'Ukuran berkas lampiran melebihi batas maksimal 10 MB.',
        ]);

        $fileName = null;
        $fileSizeKb = null;

        if ($request->hasFile('lampiran')) {
            $file = $request->file('lampiran');
            $fileSizeKb = max(1, (int) round($file->getSize() / 1024));
            $safeOriginal = preg_replace('/[^a-zA-Z0-9._-]/', '_', $file->getClientOriginalName());
            $fileName = time() . '_' . $safeOriginal;
            $destination = public_path('uploads/materi');
            if (!is_dir($destination)) {
                @mkdir($destination, 0755, true);
            }
            $file->move($destination, $fileName);
        }

        $data = [
            'id_psikolog' => $psikolog->id_psikolog ?? 1,
            'judul_materi' => $request->judul_materi,
            'kategori_materi' => $request->kategori_materi,
            'isi_materi' => $request->isi_materi,
            'lampiran' => $fileName,
            'status_materi' => 'draft',
        ];

        if (Schema::hasColumn('materi_psikoedukasi', 'ringkasan_materi')) {
            $data['ringkasan_materi'] = $request->ringkasan_materi;
        }
        if (Schema::hasColumn('materi_psikoedukasi', 'audience')) {
            $data['audience'] = $request->audience;
        }
        if (Schema::hasColumn('materi_psikoedukasi', 'ukuran_lampiran_kb')) {
            $data['ukuran_lampiran_kb'] = $fileSizeKb;
        }
        if (Schema::hasColumn('materi_psikoedukasi', 'tanggal_diperbarui')) {
            $data['tanggal_diperbarui'] = now();
        }

        MateriPsikoedukasi::create($data);

        return redirect()->route('psikolog.materi.index')
            ->with('success', 'Draf materi "' . $request->judul_materi . '" berhasil disimpan.');
    }

    /**
     * P09 — Lihat / Preview Materi Psikoedukasi.
     */
    public function show($id)
    {
        $this->ensureInitialized();
        $psikolog = $this->resolvePsikolog();
        $materi = MateriPsikoedukasi::findOrFail($id);

        return view('psikolog.materi.show', [
            'psikolog' => $psikolog,
            'materi' => $materi,
        ]);
    }

    /**
     * P11 — Form Edit & Publikasi Materi Psikoedukasi.
     */
    public function edit($id)
    {
        $this->ensureInitialized();
        $psikolog = $this->resolvePsikolog();
        $materi = MateriPsikoedukasi::findOrFail($id);

        return view('psikolog.materi.edit', [
            'psikolog' => $psikolog,
            'materi' => $materi,
            'kategoriList' => self::KATEGORI_LIST,
            'audienceList' => self::AUDIENCE_LIST,
        ]);
    }

    /**
     * Perbarui atau Publikasikan Materi Psikoedukasi (P11).
     */
    public function update(Request $request, $id)
    {
        $this->ensureInitialized();
        $materi = MateriPsikoedukasi::findOrFail($id);

        $request->validate([
            'judul_materi' => 'required|string|max:200',
            'kategori_materi' => 'required|string|max:50',
            'ringkasan_materi' => 'nullable|string|max:600',
            'isi_materi' => 'required|string',
            'audience' => 'required|string|max:100',
            'lampiran' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:10240',
        ], [
            'judul_materi.required' => 'Judul materi wajib diisi.',
            'kategori_materi.required' => 'Kategori materi wajib dipilih.',
            'isi_materi.required' => 'Isi materi wajib diisi.',
            'lampiran.mimes' => 'Format lampiran harus berupa PDF, JPG, atau PNG.',
            'lampiran.max' => 'Ukuran berkas lampiran melebihi batas maksimal 10 MB.',
        ]);

        $action = $request->input('action', 'save');
        $status = $materi->status_materi;
        if ($action === 'publish') {
            $status = 'terbit';
        } elseif ($action === 'draft') {
            $status = 'draft';
        } elseif ($action === 'archive') {
            $status = 'arsip';
        }

        $fileName = $materi->lampiran;
        $fileSizeKb = $materi->ukuran_lampiran_kb;

        if ($request->hasFile('lampiran')) {
            if ($fileName && file_exists(public_path('uploads/materi/' . basename($fileName)))) {
                @unlink(public_path('uploads/materi/' . basename($fileName)));
            }
            $file = $request->file('lampiran');
            $fileSizeKb = max(1, (int) round($file->getSize() / 1024));
            $safeOriginal = preg_replace('/[^a-zA-Z0-9._-]/', '_', $file->getClientOriginalName());
            $fileName = time() . '_' . $safeOriginal;
            $destination = public_path('uploads/materi');
            if (!is_dir($destination)) {
                @mkdir($destination, 0755, true);
            }
            $file->move($destination, $fileName);
        }

        $data = [
            'judul_materi' => $request->judul_materi,
            'kategori_materi' => $request->kategori_materi,
            'isi_materi' => $request->isi_materi,
            'lampiran' => $fileName,
            'status_materi' => $status,
        ];

        if (Schema::hasColumn('materi_psikoedukasi', 'ringkasan_materi') && $request->filled('ringkasan_materi')) {
            $data['ringkasan_materi'] = $request->ringkasan_materi;
        }
        if (Schema::hasColumn('materi_psikoedukasi', 'audience')) {
            $data['audience'] = $request->audience;
        }
        if (Schema::hasColumn('materi_psikoedukasi', 'ukuran_lampiran_kb')) {
            $data['ukuran_lampiran_kb'] = $fileSizeKb;
        }
        if (Schema::hasColumn('materi_psikoedukasi', 'tanggal_diperbarui')) {
            $data['tanggal_diperbarui'] = now();
        }

        $materi->update($data);

        $pesan = $action === 'publish'
            ? 'Materi "' . $materi->judul_materi . '" berhasil dipublikasikan untuk ' . $request->audience . '.'
            : 'Perubahan materi "' . $materi->judul_materi . '" berhasil disimpan.';

        return redirect()->route('psikolog.materi.index')->with('success', $pesan);
    }

    /**
     * Publikasikan langsung materi dari daftar atau halaman detail.
     */
    public function publish($id)
    {
        $this->ensureInitialized();
        $materi = MateriPsikoedukasi::findOrFail($id);
        $materi->status_materi = 'terbit';

        if (Schema::hasColumn('materi_psikoedukasi', 'tanggal_diperbarui')) {
            $materi->tanggal_diperbarui = now();
        }

        $materi->save();

        return redirect()->route('psikolog.materi.index')
            ->with('success', 'Materi "' . $materi->judul_materi . '" berhasil dipublikasikan.');
    }

    /**
     * Arsipkan atau pulihkan materi psikoedukasi (P08 & P09).
     */
    public function archive(Request $request, $id)
    {
        $this->ensureInitialized();
        $materi = MateriPsikoedukasi::findOrFail($id);

        if ($materi->status_materi === 'arsip') {
            $materi->status_materi = 'draft';
            $pesan = 'Materi "' . $materi->judul_materi . '" dipulihkan menjadi Draf.';
        } else {
            $materi->status_materi = 'arsip';
            $pesan = 'Materi "' . $materi->judul_materi . '" berhasil diarsipkan dan tidak lagi tampil di pustaka pengguna.';
        }

        if (Schema::hasColumn('materi_psikoedukasi', 'tanggal_diperbarui')) {
            $materi->tanggal_diperbarui = now();
        }

        $materi->save();

        return redirect()->route('psikolog.materi.index')->with('success', $pesan);
    }

    /**
     * Hapus materi psikoedukasi (P08 & P11).
     */
    public function destroy($id)
    {
        $this->ensureInitialized();
        $materi = MateriPsikoedukasi::findOrFail($id);
        $judul = $materi->judul_materi;

        if ($materi->lampiran && file_exists(public_path('uploads/materi/' . basename($materi->lampiran)))) {
            @unlink(public_path('uploads/materi/' . basename($materi->lampiran)));
        }

        $materi->delete();

        return redirect()->route('psikolog.materi.index')
            ->with('success', 'Materi "' . $judul . '" berhasil dihapus dari daftar pustaka.');
    }
}

