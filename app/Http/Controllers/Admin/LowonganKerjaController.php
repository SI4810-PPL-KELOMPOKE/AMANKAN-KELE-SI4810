<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\LowonganKerja;
use App\Models\PendaftaranLowongan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class LowonganKerjaController extends Controller
{
    private const KATEGORI_STORAGE_PATH = 'lowongan_kategori.json';

    public const JENIS_PEKERJAAN_OPTIONS = [
        'Penuh waktu',
        'Paruh waktu',
        'Kontrak',
    ];

    public const STATUS_LAMARAN_OPTIONS = [
        'dikirim' => 'Diterima sistem',
        'diseleksi' => 'Ditinjau',
        'diterima' => 'Diterima',
        'ditolak' => 'Tidak lolos',
    ];

    /**
     * Ambil daftar kategori pekerjaan dari storage lokal (atau default bawaan).
     *
     * @return array<int, array{slug: string, nama: string, aktif: bool}>
     */
    private function loadKategoriList(): array
    {
        $defaults = [
            ['slug' => 'administrasi', 'nama' => 'Administrasi', 'aktif' => true],
            ['slug' => 'operasional', 'nama' => 'Operasional', 'aktif' => true],
            ['slug' => 'produksi', 'nama' => 'Produksi', 'aktif' => true],
            ['slug' => 'lainnya', 'nama' => 'Lainnya', 'aktif' => false],
        ];

        try {
            if (!Storage::disk('local')->exists(self::KATEGORI_STORAGE_PATH)) {
                return $defaults;
            }

            $decoded = json_decode((string) Storage::disk('local')->get(self::KATEGORI_STORAGE_PATH), true);

            return is_array($decoded) && !empty($decoded) ? $decoded : $defaults;
        } catch (\Throwable $e) {
            return $defaults;
        }
    }

    /**
     * Simpan daftar kategori pekerjaan ke storage lokal.
     */
    private function saveKategoriList(array $list): void
    {
        Storage::disk('local')->put(
            self::KATEGORI_STORAGE_PATH,
            json_encode(array_values($list), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
        );
    }

    /**
     * Daftar kategori aktif untuk dropdown form & filter.
     */
    private function activeKategoriNames(): array
    {
        $names = collect($this->loadKategoriList())
            ->where('aktif', true)
            ->pluck('nama')
            ->values()
            ->all();

        return !empty($names) ? $names : ['Administrasi', 'Operasional', 'Produksi'];
    }

    /**
     * Screen 2 — Daftar lowongan.
     */
    public function index(Request $request)
    {
        $all = LowonganKerja::withCount('pendaftaran')->get();

        $totalLowongan = $all->count();
        $totalAktif = $all->filter(fn (LowonganKerja $l) => $l->status_key === 'aktif')->count();
        $totalDraf = $all->filter(fn (LowonganKerja $l) => $l->status_key === 'draf')->count();
        $totalDitutup = $all->filter(fn (LowonganKerja $l) => $l->status_key === 'ditutup')->count();

        $query = LowonganKerja::withCount('pendaftaran');

        if ($request->filled('q')) {
            $search = trim((string) $request->q);
            $angkaId = preg_replace('/\D/', '', $search);
            $query->where(function ($sub) use ($search, $angkaId) {
                $sub->where('judul_lowongan', 'like', "%{$search}%")
                    ->orWhere('nama_perusahaan', 'like', "%{$search}%")
                    ->orWhere('lokasi_kerja', 'like', "%{$search}%");
                if ($angkaId !== '') {
                    $sub->orWhere('id_lowongan', (int) $angkaId);
                }
            });
        }

        if ($request->filled('kategori')) {
            $kategori = trim((string) $request->kategori);
            $query->where('lokasi_kerja', 'like', "%{$kategori}%");
        }

        if ($request->filled('status')) {
            $status = $request->status;
            if ($status === 'aktif') {
                $query->where('status_lowongan', 'dibuka');
            } elseif ($status === 'draf') {
                $query->where('status_lowongan', 'ditutup')
                    ->where('deskripsi_pekerjaan', 'like', LowonganKerja::DRAFT_MARKER . '%');
            } elseif ($status === 'ditutup') {
                $query->where('status_lowongan', 'ditutup')
                    ->where('deskripsi_pekerjaan', 'not like', LowonganKerja::DRAFT_MARKER . '%');
            }
        }

        $urutkan = $request->query('urutkan', 'terbaru');
        if ($urutkan === 'terlama') {
            $query->orderBy('id_lowongan', 'asc');
        } elseif ($urutkan === 'nama') {
            $query->orderBy('judul_lowongan', 'asc');
        } else {
            $query->orderByDesc('id_lowongan');
        }

        $lowongans = $query->paginate(5)->withQueryString();
        $kategoriOptions = collect($this->loadKategoriList())->pluck('nama')->values()->all();

        return view('admin.lowongan.index', compact(
            'lowongans',
            'totalLowongan',
            'totalAktif',
            'totalDraf',
            'totalDitutup',
            'kategoriOptions'
        ));
    }

    /**
     * Screen 1 — Kategori pekerjaan.
     */
    public function kategori()
    {
        $aktifJobs = LowonganKerja::where('status_lowongan', 'dibuka')->get();

        $kategoriList = collect($this->loadKategoriList())->map(function (array $item) use ($aktifJobs) {
            $jumlahAktif = $aktifJobs->filter(
                fn (LowonganKerja $job) => strcasecmp($job->kategori_pekerjaan, $item['nama']) === 0
            )->count();

            return (object) [
                'slug' => $item['slug'],
                'nama' => $item['nama'],
                'aktif' => (bool) $item['aktif'],
                'lowongan_aktif' => $jumlahAktif,
            ];
        })->values();

        return view('admin.lowongan.kategori', compact('kategoriList'));
    }

    public function storeKategori(Request $request)
    {
        $validated = $request->validate([
            'nama_kategori' => ['required', 'string', 'max:60'],
            'status_kategori' => ['required', 'in:aktif,tidak_aktif'],
        ], [
            'nama_kategori.required' => 'Nama kategori wajib diisi.',
        ]);

        $list = $this->loadKategoriList();
        $slug = Str::slug($validated['nama_kategori']);

        foreach ($list as $item) {
            if ($item['slug'] === $slug || strcasecmp($item['nama'], trim($validated['nama_kategori'])) === 0) {
                return back()->with('error', 'Kategori "' . $validated['nama_kategori'] . '" sudah terdaftar.');
            }
        }

        $list[] = [
            'slug' => $slug ?: 'kategori-' . (count($list) + 1),
            'nama' => trim($validated['nama_kategori']),
            'aktif' => $validated['status_kategori'] === 'aktif',
        ];
        $this->saveKategoriList($list);

        return redirect()
            ->route('admin.lowongan.kategori')
            ->with('success', 'Kategori "' . trim($validated['nama_kategori']) . '" berhasil ditambahkan.');
    }

    public function updateKategori(Request $request, string $slug)
    {
        $validated = $request->validate([
            'nama_kategori' => ['required', 'string', 'max:60'],
            'status_kategori' => ['required', 'in:aktif,tidak_aktif'],
        ], [
            'nama_kategori.required' => 'Nama kategori wajib diisi.',
        ]);

        $list = $this->loadKategoriList();
        $found = false;
        foreach ($list as $idx => $item) {
            if ($item['slug'] === $slug) {
                $list[$idx]['nama'] = trim($validated['nama_kategori']);
                $list[$idx]['aktif'] = $validated['status_kategori'] === 'aktif';
                $found = true;
                break;
            }
        }

        if (!$found) {
            return redirect()->route('admin.lowongan.kategori')->with('error', 'Kategori tidak ditemukan.');
        }

        $this->saveKategoriList($list);

        return redirect()
            ->route('admin.lowongan.kategori')
            ->with('success', 'Perubahan kategori berhasil disimpan.');
    }

    public function destroyKategori(string $slug)
    {
        $list = $this->loadKategoriList();
        $target = collect($list)->firstWhere('slug', $slug);

        if (!$target) {
            return redirect()->route('admin.lowongan.kategori')->with('error', 'Kategori tidak ditemukan.');
        }

        $usedCount = LowonganKerja::where('status_lowongan', 'dibuka')
            ->get()
            ->filter(fn (LowonganKerja $job) => strcasecmp($job->kategori_pekerjaan, $target['nama']) === 0)
            ->count();

        if ($usedCount > 0) {
            return redirect()
                ->route('admin.lowongan.kategori')
                ->with('error', 'Kategori "' . $target['nama'] . '" tidak dapat dihapus karena masih digunakan oleh ' . $usedCount . ' lowongan aktif.');
        }

        $remaining = array_values(array_filter($list, fn (array $item) => $item['slug'] !== $slug));
        $this->saveKategoriList($remaining);

        return redirect()
            ->route('admin.lowongan.kategori')
            ->with('success', 'Kategori "' . $target['nama'] . '" berhasil dihapus.');
    }

    /**
     * Screen 3 — Tambah lowongan.
     */
    public function create()
    {
        $lastId = LowonganKerja::max('id_lowongan') ?? 0;
        $nextCode = 'LW-' . str_pad((string) ($lastId + 1), 3, '0', STR_PAD_LEFT);
        $kategoriOptions = $this->activeKategoriNames();
        $jenisOptions = self::JENIS_PEKERJAAN_OPTIONS;

        return view('admin.lowongan.create', compact('nextCode', 'kategoriOptions', 'jenisOptions'));
    }

    /**
     * Simpan lowongan baru sebagai draf (sesuai tombol "Simpan sebagai draf").
     */
    public function store(Request $request)
    {
        $validated = $this->validateLowongan($request);
        $idAdmin = Auth::guard('admin')->id() ?? Admin::value('id_admin') ?? 1;

        $lowongan = LowonganKerja::create([
            'id_admin' => $idAdmin,
            'judul_lowongan' => $validated['judul_lowongan'],
            'nama_perusahaan' => $validated['nama_perusahaan'],
            'deskripsi_pekerjaan' => LowonganKerja::composeDeskripsiPekerjaan(
                $validated['deskripsi_pekerjaan'],
                $validated['benefit'] ?? null,
                $validated['kontak_rekrutmen'] ?? null,
                true
            ),
            'persyaratan' => $validated['persyaratan'],
            'lokasi_kerja' => LowonganKerja::composeLokasiKerja(
                $validated['lokasi'],
                $validated['kategori'],
                $validated['jenis_pekerjaan']
            ),
            'batas_pendaftaran' => $validated['batas_pendaftaran'],
            'status_lowongan' => 'ditutup',
        ]);

        return redirect()
            ->route('admin.lowongan.show', $lowongan->id_lowongan)
            ->with('success', 'Draf lowongan ' . $lowongan->kode_lowongan . ' berhasil disimpan.');
    }

    /**
     * Screen 4 — Detail lowongan.
     */
    public function show($id)
    {
        $lowongan = LowonganKerja::withCount('pendaftaran')->findOrFail($id);

        return view('admin.lowongan.show', compact('lowongan'));
    }

    /**
     * Publikasikan draf / buka kembali lowongan ke status Aktif ('dibuka').
     */
    public function publish($id)
    {
        $lowongan = LowonganKerja::findOrFail($id);

        $cleanDeskripsi = LowonganKerja::composeDeskripsiPekerjaan(
            $lowongan->deskripsi_inti,
            $lowongan->benefit,
            $lowongan->kontak_rekrutmen,
            false
        );

        $lowongan->update([
            'deskripsi_pekerjaan' => $cleanDeskripsi,
            'status_lowongan' => 'dibuka',
        ]);

        return redirect()
            ->route('admin.lowongan.show', $lowongan->id_lowongan)
            ->with('success', 'Lowongan ' . $lowongan->kode_lowongan . ' berhasil dipublikasikan.');
    }

    /**
     * Tutup lowongan aktif (menjadi 'ditutup' non-draf).
     */
    public function close($id)
    {
        $lowongan = LowonganKerja::findOrFail($id);

        $cleanDeskripsi = LowonganKerja::composeDeskripsiPekerjaan(
            $lowongan->deskripsi_inti,
            $lowongan->benefit,
            $lowongan->kontak_rekrutmen,
            false
        );

        $lowongan->update([
            'deskripsi_pekerjaan' => $cleanDeskripsi,
            'status_lowongan' => 'ditutup',
        ]);

        return redirect()
            ->route('admin.lowongan.show', $lowongan->id_lowongan)
            ->with('success', 'Lowongan ' . $lowongan->kode_lowongan . ' telah ditutup.');
    }

    /**
     * Screen 5 — Edit lowongan.
     */
    public function edit($id)
    {
        $lowongan = LowonganKerja::findOrFail($id);
        $kategoriOptions = collect($this->activeKategoriNames())
            ->push($lowongan->kategori_pekerjaan)
            ->unique()
            ->values()
            ->all();
        $jenisOptions = self::JENIS_PEKERJAAN_OPTIONS;

        return view('admin.lowongan.edit', compact('lowongan', 'kategoriOptions', 'jenisOptions'));
    }

    /**
     * Simpan perubahan lowongan.
     */
    public function update(Request $request, $id)
    {
        $lowongan = LowonganKerja::findOrFail($id);
        $validated = $this->validateLowongan($request);
        $keepDraft = $lowongan->is_draf;

        $lowongan->update([
            'judul_lowongan' => $validated['judul_lowongan'],
            'nama_perusahaan' => $validated['nama_perusahaan'],
            'deskripsi_pekerjaan' => LowonganKerja::composeDeskripsiPekerjaan(
                $validated['deskripsi_pekerjaan'],
                $validated['benefit'] ?? null,
                $validated['kontak_rekrutmen'] ?? null,
                $keepDraft
            ),
            'persyaratan' => $validated['persyaratan'],
            'lokasi_kerja' => LowonganKerja::composeLokasiKerja(
                $validated['lokasi'],
                $validated['kategori'],
                $validated['jenis_pekerjaan']
            ),
            'batas_pendaftaran' => $validated['batas_pendaftaran'],
        ]);

        return redirect()
            ->route('admin.lowongan.show', $lowongan->id_lowongan)
            ->with('success', 'Perubahan lowongan ' . $lowongan->kode_lowongan . ' berhasil disimpan.');
    }

    /**
     * Screen 6 — Halaman konfirmasi hapus lowongan.
     */
    public function confirmDelete($id)
    {
        $lowongan = LowonganKerja::withCount('pendaftaran')->findOrFail($id);

        return view('admin.lowongan.delete', compact('lowongan'));
    }

    /**
     * Hapus lowongan (ditolak apabila sudah memiliki pelamar terdaftar).
     */
    public function destroy($id)
    {
        $lowongan = LowonganKerja::withCount('pendaftaran')->findOrFail($id);

        if ($lowongan->pendaftaran_count > 0) {
            return redirect()
                ->route('admin.lowongan.show', $lowongan->id_lowongan)
                ->with('error', 'Lowongan dengan pelamar tidak dapat dihapus. Gunakan tombol Tutup lowongan.');
        }

        $kode = $lowongan->kode_lowongan;
        $lowongan->delete();

        return redirect()
            ->route('admin.lowongan.index')
            ->with('success', 'Lowongan ' . $kode . ' berhasil dihapus.');
    }

    /**
     * Daftar pelamar & seleksi (seluruh lowongan atau spesifik 1 lowongan).
     */
    public function pelamar(Request $request, $id = null)
    {
        $lowongan = $id ? LowonganKerja::findOrFail($id) : null;

        $query = PendaftaranLowongan::with(['pengguna', 'lowongan']);
        if ($lowongan) {
            $query->where('id_lowongan', $lowongan->id_lowongan);
        }

        if ($request->filled('status') && array_key_exists($request->status, self::STATUS_LAMARAN_OPTIONS)) {
            $query->where('status_lamaran', $request->status);
        }

        $lamarans = $query->orderByDesc('id_lamaran')->paginate(10)->withQueryString();
        $statusOptions = self::STATUS_LAMARAN_OPTIONS;

        return view('admin.lowongan.pelamar', compact('lowongan', 'lamarans', 'statusOptions'));
    }

    public function updateStatusLamaran(Request $request, $id_lamaran)
    {
        $validated = $request->validate([
            'status_lamaran' => ['required', 'in:dikirim,diseleksi,diterima,ditolak'],
        ]);

        $lamaran = PendaftaranLowongan::findOrFail($id_lamaran);
        $lamaran->update(['status_lamaran' => $validated['status_lamaran']]);

        return back()->with('success', 'Status lamaran ' . $lamaran->kode_lamaran . ' diperbarui menjadi "' . $lamaran->status_label . '".');
    }

    public function lihatCv($id_lamaran)
    {
        $lamaran = PendaftaranLowongan::findOrFail($id_lamaran);

        if (empty($lamaran->berkas_cv) || !Storage::disk('public')->exists($lamaran->berkas_cv)) {
            abort(404, 'Berkas CV tidak ditemukan.');
        }

        $safeFilename = str_replace(['"', '\\', "\r", "\n"], '', basename($lamaran->nama_berkas_cv));

        return response()->file(
            Storage::disk('public')->path($lamaran->berkas_cv),
            ['Content-Disposition' => 'inline; filename="' . $safeFilename . '"']
        );
    }

    private function validateLowongan(Request $request): array
    {
        return $request->validate([
            'nama_perusahaan' => ['required', 'string', 'max:150'],
            'judul_lowongan' => ['required', 'string', 'max:150'],
            'kategori' => ['required', 'string', 'max:60'],
            'lokasi' => ['required', 'string', 'max:80'],
            'jenis_pekerjaan' => ['required', 'in:Penuh waktu,Paruh waktu,Kontrak'],
            'batas_pendaftaran' => ['required', 'date'],
            'deskripsi_pekerjaan' => ['required', 'string'],
            'persyaratan' => ['required', 'string'],
            'benefit' => ['nullable', 'string'],
            'kontak_rekrutmen' => ['nullable', 'string', 'max:150'],
        ], [
            'nama_perusahaan.required' => 'Nama perusahaan wajib diisi.',
            'judul_lowongan.required' => 'Posisi pekerjaan wajib diisi.',
            'kategori.required' => 'Kategori wajib dipilih.',
            'lokasi.required' => 'Lokasi wajib diisi.',
            'jenis_pekerjaan.required' => 'Jenis pekerjaan wajib dipilih.',
            'batas_pendaftaran.required' => 'Batas lamaran wajib diisi.',
            'deskripsi_pekerjaan.required' => 'Deskripsi pekerjaan wajib diisi.',
            'persyaratan.required' => 'Kualifikasi wajib diisi.',
        ]);
    }
}
