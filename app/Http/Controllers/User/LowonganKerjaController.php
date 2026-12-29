<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\LowonganKerja;
use App\Models\PendaftaranLowongan;
use App\Models\Pengguna;
use Carbon\Carbon;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class LowonganKerjaController extends Controller
{
    public const PENDIDIKAN_OPTIONS = [
        'SMA/SMK sederajat',
        'Diploma (D1/D2/D3)',
        'Sarjana (S1/D4)',
        'Pascasarjana (S2)',
        'Lainnya',
    ];

    /**
     * Ambil akun Pengguna yang sedang login (guard web/pengguna atau sesi simulasi).
     */
    private function resolvePengguna(): ?Pengguna
    {
        foreach (['web', 'pengguna'] as $guard) {
            $user = Auth::guard($guard)->user();
            if ($user instanceof Pengguna) {
                return $user;
            }
        }

        if (session()->has('pengguna_simulasi')) {
            $sim = session('pengguna_simulasi');
            $matched = !empty($sim['id_pengguna'])
                ? Pengguna::find($sim['id_pengguna'])
                : (!empty($sim['email']) ? Pengguna::where('email', $sim['email'])->first() : null);

            if ($matched) {
                return $matched;
            }

            $pengguna = new Pengguna([
                'nama_pengguna' => $sim['nama_pengguna'] ?? 'Nara',
                'email' => $sim['email'] ?? 'nara@email.com',
            ]);
            $pengguna->id_pengguna = $sim['id_pengguna'] ?? 1;

            return $pengguna;
        }

        return null;
    }

    /**
     * Daftar data contoh lowongan ramah perempuan (aktif bila tabel lowongan_kerja masih kosong).
     */
    private function sampleLowonganCollection(): Collection
    {
        $items = [
            [
                'id_lowongan' => 101,
                'kode_lowongan' => 'LW-101',
                'judul_lowongan' => 'Staf administrasi',
                'nama_perusahaan' => 'Koperasi Tumbuh Bersama',
                'lokasi_kerja' => 'Kota Bandung · Penuh waktu',
                'lokasi_ringkas' => 'Kota Bandung',
                'jenis_pekerjaan' => 'Penuh waktu',
                'mode_kerja' => 'Di lokasi',
                'ramah_pemula' => true,
                'tagline' => 'Bertumbuh bersama tim yang kolaboratif.',
                'jadwal_kerja' => 'Kota Bandung · Senin–Jumat, 08.00–16.00 WIB',
                'kompensasi' => 'Dijelaskan oleh pemberi kerja pada proses seleksi',
                'deskripsi_pekerjaan' => "Membantu administrasi kegiatan dan pencatatan koperasi. Posisi ini cocok untuk kamu yang teliti, senang merapikan informasi, dan ingin mengembangkan kemampuan kerja bersama tim.\n\nTanggung jawab:\n• Mencatat transaksi dan mengarsipkan dokumen\n• Membantu penjadwalan kegiatan anggota\n• Menyusun laporan administrasi sederhana\n• Berkomunikasi dengan anggota secara ramah",
                'persyaratan' => "• Pendidikan minimal SMA/SMK atau sederajat\n• Mampu menggunakan pengolah kata dan spreadsheet dasar\n• Teliti, terbuka untuk belajar, dan mampu bekerja sama\n• Pengalaman organisasi atau komunitas dapat dicantumkan",
                'persyaratan_ringkas' => 'SMA/SMK · Pengolah kata & spreadsheet',
                'batas_pendaftaran' => '2026-11-20',
                'status_lowongan' => 'dibuka',
                'is_sample' => true,
            ],
            [
                'id_lowongan' => 102,
                'kode_lowongan' => 'LW-102',
                'judul_lowongan' => 'Admin toko daring',
                'nama_perusahaan' => 'Studio Reka Perempuan',
                'lokasi_kerja' => 'Jarak jauh · Paruh waktu',
                'lokasi_ringkas' => 'Jarak jauh',
                'jenis_pekerjaan' => 'Paruh waktu',
                'mode_kerja' => 'Jarak jauh',
                'ramah_pemula' => true,
                'tagline' => 'Jam kerja fleksibel dari rumah dengan pendampingan awal.',
                'jadwal_kerja' => 'Jarak jauh · Senin–Sabtu, 4 jam/hari (fleksibel)',
                'kompensasi' => 'Dijelaskan oleh pemberi kerja pada proses seleksi',
                'deskripsi_pekerjaan' => "Mengelola pesan pelanggan, memperbarui katalog produk, serta mencatat pesanan masuk pada toko daring komunitas.\n\nTanggung jawab:\n• Membalas pertanyaan pelanggan dengan ramah dan jelas\n• Memperbarui stok dan deskripsi produk harian\n• Merekap pesanan harian untuk tim pengemasan",
                'persyaratan' => "• Komunikasi tertulis yang baik dan sabar\n• Memahami penggunaan dasar marketplace dan media sosial\n• Memiliki akses ponsel atau laptop dengan internet stabil",
                'persyaratan_ringkas' => 'Komunikasi tertulis · Dasar marketplace',
                'batas_pendaftaran' => '2026-11-25',
                'status_lowongan' => 'dibuka',
                'is_sample' => true,
            ],
            [
                'id_lowongan' => 103,
                'kode_lowongan' => 'LW-103',
                'judul_lowongan' => 'Asisten produksi kriya',
                'nama_perusahaan' => 'Rumah Kriya Lestari',
                'lokasi_kerja' => 'Kabupaten Bandung · Kontrak',
                'lokasi_ringkas' => 'Kabupaten Bandung',
                'jenis_pekerjaan' => 'Kontrak',
                'mode_kerja' => 'Di lokasi',
                'ramah_pemula' => true,
                'tagline' => 'Lingkungan kerja aman dengan pelatihan keterampilan tangan.',
                'jadwal_kerja' => 'Kabupaten Bandung · Senin–Jumat, 08.30–15.30 WIB',
                'kompensasi' => 'Dijelaskan oleh pemberi kerja pada proses seleksi',
                'deskripsi_pekerjaan' => "Membantu penyiapan bahan, perakitan produk kerajinan tangan ramah lingkungan, serta pemeriksaan kualitas sebelum pengiriman.\n\nTanggung jawab:\n• Menyiapkan bahan baku sesuai pola kerja\n• Membantu perakitan dan finishing produk kriya\n• Menjaga kerapian area kerja bersama tim produksi",
                'persyaratan' => "• Teliti dan rapi dalam pekerjaan tangan\n• Memiliki minat pada kerajinan tangan / kriya\n• Terbuka untuk pemula yang bersedia mengikuti pelatihan awal",
                'persyaratan_ringkas' => 'Teliti · Minat pada kerajinan tangan',
                'batas_pendaftaran' => '2026-11-28',
                'status_lowongan' => 'dibuka',
                'is_sample' => true,
            ],
        ];

        return collect($items)->map(function (array $row) {
            $obj = (object) $row;
            $obj->batas_pendaftaran_label = Carbon::parse($row['batas_pendaftaran'])
                ->locale('id')
                ->translatedFormat('j F Y');
            $obj->is_masih_dibuka = true;

            return $obj;
        });
    }

    /**
     * Format objek LowonganKerja DB agar konsisten dengan objek tampilan view.
     */
    private function normalizeDbLowongan(LowonganKerja $model): object
    {
        return (object) [
            'id_lowongan' => $model->id_lowongan,
            'kode_lowongan' => $model->kode_lowongan,
            'judul_lowongan' => $model->judul_lowongan,
            'nama_perusahaan' => $model->nama_perusahaan,
            'lokasi_kerja' => $model->lokasi_kerja,
            'lokasi_ringkas' => $model->lokasi_ringkas,
            'jenis_pekerjaan' => $model->jenis_pekerjaan,
            'mode_kerja' => str_contains(strtolower($model->lokasi_kerja ?? ''), 'jarak jauh') ? 'Jarak jauh' : 'Di lokasi',
            'ramah_pemula' => true,
            'tagline' => 'Peluang kerja aman dan inklusif bersama mitra AMANKAN.',
            'jadwal_kerja' => $model->lokasi_kerja ?: '-',
            'kompensasi' => 'Dijelaskan oleh pemberi kerja pada proses seleksi',
            'deskripsi_pekerjaan' => $model->deskripsi_inti,
            'persyaratan' => $model->persyaratan ?: '-',
            'persyaratan_ringkas' => Str::limit(str_replace(["\r", "\n", "•"], [' ', ' ', '·'], (string) ($model->persyaratan ?: '-')), 80),
            'batas_pendaftaran' => $model->batas_pendaftaran?->format('Y-m-d'),
            'batas_pendaftaran_label' => $model->batas_pendaftaran_label,
            'status_lowongan' => $model->status_lowongan,
            'is_masih_dibuka' => $model->is_masih_dibuka,
            'is_sample' => false,
        ];
    }

    /**
     * Ambil seluruh lowongan (dari DB bila sudah ada, atau sample data bila DB masih kosong).
     *
     * @return array{items: Collection, isSampleMode: bool}
     */
    private function loadLowonganPool(bool $onlyOpen = true): array
    {
        try {
            $totalDb = LowonganKerja::count();
            if ($totalDb > 0) {
                $query = LowonganKerja::query();
                if ($onlyOpen) {
                    $query->where('status_lowongan', 'dibuka');
                }
                $rows = $query->orderBy('batas_pendaftaran', 'asc')
                    ->orderByDesc('id_lowongan')
                    ->get()
                    ->map(fn (LowonganKerja $item) => $this->normalizeDbLowongan($item));

                return ['items' => $rows, 'isSampleMode' => false];
            }
        } catch (\Throwable $e) {
            // Fallback ke data contoh jika koneksi DB terganggu
        }

        return ['items' => $this->sampleLowonganCollection(), 'isSampleMode' => true];
    }

    /**
     * Ambil lamaran milik pengguna dari DB + simulasi session (jika mode contoh).
     */
    private function loadLamaranPengguna(Pengguna $pengguna): Collection
    {
        $list = collect();

        try {
            $dbLamaran = PendaftaranLowongan::with('lowongan')
                ->where('id_pengguna', $pengguna->id_pengguna)
                ->orderByDesc('id_lamaran')
                ->get()
                ->map(function (PendaftaranLowongan $item) {
                    return $this->normalizeDbLamaran($item);
                });

            $list = $list->concat($dbLamaran);
        } catch (\Throwable $e) {
            // Abaikan bila DB tidak terjangkau
        }

        $simItems = collect(array_reverse(session('lamaran_simulasi', [])))
            ->filter(fn ($row) => (int) ($row['id_pengguna'] ?? 0) === (int) $pengguna->id_pengguna)
            ->map(fn ($row) => $this->normalizeSimLamaran($row));

        return $list->concat($simItems)->values();
    }

    private function normalizeDbLamaran(PendaftaranLowongan $item): object
    {
        $lowongan = $item->lowongan;

        return (object) [
            'id_lamaran' => $item->id_lamaran,
            'kode_lamaran' => $item->kode_lamaran,
            'id_lowongan' => $item->id_lowongan,
            'id_pengguna' => $item->id_pengguna,
            'judul_lowongan' => $lowongan->judul_lowongan ?? 'Lowongan Kerja',
            'nama_perusahaan' => $lowongan->nama_perusahaan ?? '-',
            'lokasi_kerja' => $lowongan->lokasi_ringkas ?? '-',
            'persyaratan_ringkas' => $lowongan ? Str::limit(str_replace(["\r", "\n"], ' · ', (string) $lowongan->persyaratan), 90) : '-',
            'tanggal_daftar' => $item->tanggal_daftar?->format('Y-m-d'),
            'tanggal_daftar_label' => $item->tanggal_daftar_label,
            'pendidikan_terakhir' => $item->pendidikan_terakhir,
            'pengalaman_kerja' => $item->pengalaman_kerja,
            'berkas_cv' => $item->berkas_cv,
            'nama_berkas_cv' => $item->nama_berkas_cv,
            'ukuran_cv_label' => $this->resolveFileSizeLabel($item->berkas_cv),
            'status_lamaran' => $item->status_lamaran,
            'status_label' => $item->status_label,
            'bisa_ganti_cv' => $item->status_lamaran === 'dikirim',
            'is_sample' => false,
        ];
    }

    private function normalizeSimLamaran(array $row): object
    {
        $statusLabel = match ($row['status_lamaran'] ?? 'dikirim') {
            'diseleksi' => 'Ditinjau',
            'diterima' => 'Diterima',
            'ditolak' => 'Tidak lolos',
            default => 'Diterima sistem',
        };

        return (object) [
            'id_lamaran' => $row['id_lamaran'],
            'kode_lamaran' => 'LM-' . str_pad((string) $row['id_lamaran'], 4, '0', STR_PAD_LEFT),
            'id_lowongan' => $row['id_lowongan'],
            'id_pengguna' => $row['id_pengguna'],
            'judul_lowongan' => $row['judul_lowongan'],
            'nama_perusahaan' => $row['nama_perusahaan'],
            'lokasi_kerja' => $row['lokasi_kerja'],
            'persyaratan_ringkas' => $row['persyaratan_ringkas'] ?? '-',
            'tanggal_daftar' => $row['tanggal_daftar'],
            'tanggal_daftar_label' => Carbon::parse($row['tanggal_daftar'])->locale('id')->translatedFormat('j F Y'),
            'pendidikan_terakhir' => $row['pendidikan_terakhir'],
            'pengalaman_kerja' => $row['pengalaman_kerja'],
            'berkas_cv' => $row['berkas_cv'],
            'nama_berkas_cv' => $row['nama_berkas_cv'],
            'ukuran_cv_label' => $row['ukuran_cv_label'] ?? $this->resolveFileSizeLabel($row['berkas_cv'] ?? ''),
            'status_lamaran' => $row['status_lamaran'] ?? 'dikirim',
            'status_label' => $statusLabel,
            'bisa_ganti_cv' => ($row['status_lamaran'] ?? 'dikirim') === 'dikirim',
            'is_sample' => true,
        ];
    }

    private function resolveFileSizeLabel(?string $path): string
    {
        if (empty($path)) {
            return 'PDF';
        }

        if (Storage::disk('public')->exists($path)) {
            $bytes = Storage::disk('public')->size($path);
            $kb = max(1, (int) round($bytes / 1024));
            if ($kb >= 1024) {
                return number_format($kb / 1024, 1) . ' MB';
            }

            return $kb . ' KB';
        }

        return 'PDF';
    }

    private function maskEmail(string $email): string
    {
        $parts = explode('@', $email, 2);
        if (count($parts) !== 2) {
            return $email;
        }
        $local = $parts[0];
        $domain = $parts[1];
        $prefix = mb_substr($local, 0, min(2, mb_strlen($local)));

        return $prefix . '•••@' . $domain;
    }

    /**
     * Halaman utama daftar lowongan kerja (UI: Lowongan pekerjaan.png).
     */
    public function index(Request $request)
    {
        $pengguna = $this->resolvePengguna();
        if (!$pengguna) {
            return redirect()->route('login')
                ->with('error', 'Silakan masuk terlebih dahulu untuk mengakses lowongan pekerjaan.');
        }

        ['items' => $lowongans, 'isSampleMode' => $isSampleMode] = $this->loadLowonganPool(true);

        $lokasiOptions = $lowongans->pluck('lokasi_ringkas')->filter()->unique()->values();
        $jenisOptions = $lowongans->pluck('jenis_pekerjaan')->filter()->unique()->values();

        $lamaranPengguna = $this->loadLamaranPengguna($pengguna);
        $lamaranTerbaru = $lamaranPengguna->first();
        $appliedLowonganIds = $lamaranPengguna->pluck('id_lowongan')->map(fn ($id) => (int) $id)->all();

        return view('user.lowongan.index', [
            'pengguna' => $pengguna,
            'lowongans' => $lowongans,
            'isSampleMode' => $isSampleMode,
            'lokasiOptions' => $lokasiOptions,
            'jenisOptions' => $jenisOptions,
            'lamaranTerbaru' => $lamaranTerbaru,
            'totalLamaran' => $lamaranPengguna->count(),
            'appliedLowonganIds' => $appliedLowonganIds,
        ]);
    }

    /**
     * Halaman detail lowongan & formulir lamaran (UI: Detail lowongan dan formulir lamaran.png).
     */
    public function show($id)
    {
        $pengguna = $this->resolvePengguna();
        if (!$pengguna) {
            return redirect()->route('login')
                ->with('error', 'Silakan masuk terlebih dahulu untuk melihat detail dan melamar lowongan.');
        }

        ['items' => $pool, 'isSampleMode' => $isSampleMode] = $this->loadLowonganPool(false);
        $lowongan = $pool->firstWhere('id_lowongan', (int) $id);

        if (!$lowongan) {
            abort(404, 'Lowongan pekerjaan tidak ditemukan.');
        }

        $lamaranPengguna = $this->loadLamaranPengguna($pengguna);
        $lamaranTerkait = $lamaranPengguna->firstWhere('id_lowongan', (int) $lowongan->id_lowongan);

        return view('user.lowongan.show', [
            'pengguna' => $pengguna,
            'lowongan' => $lowongan,
            'isSampleMode' => $isSampleMode,
            'lamaranTerkait' => $lamaranTerkait,
            'pendidikanOptions' => self::PENDIDIKAN_OPTIONS,
        ]);
    }

    /**
     * Proses simpan lamaran lowongan pekerjaan (USR-09).
     */
    public function lamar(Request $request, $id)
    {
        $pengguna = $this->resolvePengguna();
        if (!$pengguna) {
            return redirect()->route('login')
                ->with('error', 'Silakan masuk terlebih dahulu untuk mengirim lamaran.');
        }

        $validated = $request->validate([
            'nama_pelamar' => ['required', 'string', 'max:100'],
            'email_kontak' => ['required', 'email', 'max:100'],
            'wilayah_domisili' => ['required', 'string', 'max:150'],
            'pendidikan_terakhir' => ['nullable', 'string', 'max:50'],
            'pengalaman_kerja' => ['required', 'string', 'min:10', 'max:2000'],
            'berkas_cv' => ['required', 'file', 'mimes:pdf', 'max:5120'],
            'persetujuan_lamaran' => ['required', 'accepted'],
        ], [
            'nama_pelamar.required' => 'Nama untuk lamaran wajib diisi.',
            'email_kontak.required' => 'Email kontak wajib diisi.',
            'email_kontak.email' => 'Format email kontak belum sesuai.',
            'wilayah_domisili.required' => 'Wilayah domisili wajib diisi.',
            'pengalaman_kerja.required' => 'Perkenalan singkat wajib diisi.',
            'pengalaman_kerja.min' => 'Perkenalan singkat minimal 10 karakter.',
            'berkas_cv.required' => 'Berkas CV (PDF) wajib diunggah.',
            'berkas_cv.mimes' => 'Berkas CV harus berformat PDF.',
            'berkas_cv.max' => 'Ukuran berkas CV melebihi batas maksimal 5 MB.',
            'persetujuan_lamaran.accepted' => 'Kamu harus menyetujui penggunaan informasi dan CV untuk melanjutkan.',
        ]);

        $pendidikanTerakhir = !empty($validated['pendidikan_terakhir'])
            ? $validated['pendidikan_terakhir']
            : 'Sesuai CV';

        ['items' => $pool, 'isSampleMode' => $isSampleMode] = $this->loadLowonganPool(false);
        $lowonganTarget = $pool->firstWhere('id_lowongan', (int) $id);

        if (!$lowonganTarget) {
            return redirect()->route('lowongan.index')
                ->with('error', 'Lowongan pekerjaan tidak ditemukan.');
        }

        if (!$lowonganTarget->is_masih_dibuka) {
            return back()
                ->withInput()
                ->with('error', 'Lowongan ini sudah ditutup atau melewati batas pendaftaran.');
        }

        $file = $request->file('berkas_cv');
        $safeOriginal = preg_replace('/[^a-zA-Z0-9._-]/', '_', $file->getClientOriginalName());
        $storedName = time() . '_' . $safeOriginal;
        $storedPath = $file->storeAs('cv-lamaran', $storedName, 'public');
        $fileSizeKb = max(1, (int) round($file->getSize() / 1024));
        $fileSizeLabel = $fileSizeKb >= 1024
            ? number_format($fileSizeKb / 1024, 1) . ' MB'
            : $fileSizeKb . ' KB';

        $catatanPengalaman = "Pelamar: {$validated['nama_pelamar']} ({$validated['email_kontak']})\n"
            . "Domisili: {$validated['wilayah_domisili']}\n\n"
            . trim($validated['pengalaman_kerja']);

        // Mode Data Contoh (saat tabel lowongan_kerja belum terisi oleh ADM-10)
        if ($isSampleMode || !empty($lowonganTarget->is_sample)) {
            $simList = session('lamaran_simulasi', []);
            $already = collect($simList)->first(
                fn ($r) => (int) ($r['id_lowongan'] ?? 0) === (int) $lowonganTarget->id_lowongan
                    && (int) ($r['id_pengguna'] ?? 0) === (int) $pengguna->id_pengguna
            );

            if ($already) {
                Storage::disk('public')->delete($storedPath);

                return back()
                    ->withInput()
                    ->with('error', 'Kamu sudah pernah mengirim lamaran pada lowongan ini.');
            }

            $nextSimId = 42 + count($simList);
            $simList[] = [
                'id_lamaran' => $nextSimId,
                'id_lowongan' => (int) $lowonganTarget->id_lowongan,
                'id_pengguna' => (int) $pengguna->id_pengguna,
                'judul_lowongan' => $lowonganTarget->judul_lowongan,
                'nama_perusahaan' => $lowonganTarget->nama_perusahaan,
                'lokasi_kerja' => $lowonganTarget->lokasi_ringkas,
                'persyaratan_ringkas' => $lowonganTarget->persyaratan_ringkas,
                'tanggal_daftar' => now()->toDateString(),
                'pendidikan_terakhir' => $pendidikanTerakhir,
                'pengalaman_kerja' => $catatanPengalaman,
                'berkas_cv' => $storedPath,
                'nama_berkas_cv' => $file->getClientOriginalName(),
                'ukuran_cv_label' => $fileSizeLabel,
                'status_lamaran' => 'dikirim',
            ];
            session()->put('lamaran_simulasi', $simList);

            return redirect()
                ->route('lowongan.show', $lowonganTarget->id_lowongan)
                ->with('success', 'Lamaran berhasil dikirim dan dicatat (mode contoh) dengan nomor LM-' . str_pad((string) $nextSimId, 4, '0', STR_PAD_LEFT) . '.');
        }

        // Mode Database Nyata
        try {
            $lamaranBaru = DB::transaction(function () use ($lowonganTarget, $pengguna, $pendidikanTerakhir, $catatanPengalaman, $storedPath) {
                $lockedLowongan = DB::table('lowongan_kerja')
                    ->where('id_lowongan', $lowonganTarget->id_lowongan)
                    ->lockForUpdate()
                    ->first();

                if (!$lockedLowongan || $lockedLowongan->status_lowongan !== 'dibuka') {
                    throw ValidationException::withMessages([
                        'lowongan' => 'Lowongan sudah ditutup dan tidak menerima lamaran baru.',
                    ]);
                }

                if (!empty($lockedLowongan->batas_pendaftaran) && Carbon::parse($lockedLowongan->batas_pendaftaran)->endOfDay()->lt(now())) {
                    throw ValidationException::withMessages([
                        'lowongan' => 'Batas waktu pendaftaran lowongan ini telah berakhir.',
                    ]);
                }

                $sudahMelamar = DB::table('pendaftaran_lowongan')
                    ->where('id_lowongan', $lowonganTarget->id_lowongan)
                    ->where('id_pengguna', $pengguna->id_pengguna)
                    ->exists();

                if ($sudahMelamar) {
                    throw ValidationException::withMessages([
                        'lowongan' => 'Kamu sudah mengirim lamaran untuk posisi ini sebelumnya.',
                    ]);
                }

                return PendaftaranLowongan::create([
                    'id_lowongan' => $lowonganTarget->id_lowongan,
                    'id_pengguna' => $pengguna->id_pengguna,
                    'tanggal_daftar' => now()->toDateString(),
                    'pendidikan_terakhir' => $pendidikanTerakhir,
                    'pengalaman_kerja' => $catatanPengalaman,
                    'berkas_cv' => $storedPath,
                    'status_lamaran' => 'dikirim',
                ]);
            }, 3);

            return redirect()
                ->route('lowongan.show', $lowonganTarget->id_lowongan)
                ->with('success', 'Lamaran berhasil dikirim dan tercatat dengan nomor ' . $lamaranBaru->kode_lamaran . '.');
        } catch (ValidationException $e) {
            Storage::disk('public')->delete($storedPath);
            throw $e;
        } catch (QueryException $e) {
            Storage::disk('public')->delete($storedPath);
            if ((string) $e->getCode() === '23000') {
                return back()->withInput()->with('error', 'Kamu sudah terdaftar pada lowongan ini.');
            }
            throw $e;
        } catch (\Throwable $e) {
            Storage::disk('public')->delete($storedPath);
            throw $e;
        }
    }

    /**
     * Halaman U25 — Lamaran saya & detail status + ganti CV.
     */
    public function lamaranSaya(Request $request)
    {
        $pengguna = $this->resolvePengguna();
        if (!$pengguna) {
            return redirect()->route('login')
                ->with('error', 'Silakan masuk terlebih dahulu untuk melihat riwayat lamaran.');
        }

        $semuaLamaran = $this->loadLamaranPengguna($pengguna);
        $keyword = trim((string) $request->query('q', ''));
        $statusFilter = trim((string) $request->query('status', ''));

        $filteredLamaran = $semuaLamaran->filter(function ($item) use ($keyword, $statusFilter) {
            $matchKeyword = $keyword === '' ||
                str_contains(strtolower($item->kode_lamaran), strtolower($keyword)) ||
                str_contains(strtolower($item->judul_lowongan), strtolower($keyword)) ||
                str_contains(strtolower($item->nama_perusahaan), strtolower($keyword));

            $matchStatus = $statusFilter === '' || $item->status_lamaran === $statusFilter;

            return $matchKeyword && $matchStatus;
        })->values();

        $selectedId = (int) $request->query('lamaran', 0);
        $selectedLamaran = $selectedId
            ? ($filteredLamaran->firstWhere('id_lamaran', $selectedId) ?? $semuaLamaran->firstWhere('id_lamaran', $selectedId))
            : $filteredLamaran->first();

        return view('user.lowongan.lamaran', [
            'pengguna' => $pengguna,
            'maskedEmail' => $this->maskEmail((string) ($pengguna->email ?? 'nara@email.com')),
            'lamaranList' => $filteredLamaran,
            'totalLamaran' => $semuaLamaran->count(),
            'selectedLamaran' => $selectedLamaran,
            'filterSearch' => $keyword,
            'filterStatus' => $statusFilter,
        ]);
    }

    /**
     * Mengganti berkas CV selama status lamaran masih 'dikirim' (belum ditinjau).
     */
    public function gantiCv(Request $request, $id_lamaran)
    {
        $pengguna = $this->resolvePengguna();
        if (!$pengguna) {
            return redirect()->route('login')
                ->with('error', 'Silakan masuk terlebih dahulu.');
        }

        $request->validate([
            'berkas_cv_pengganti' => ['required', 'file', 'mimes:pdf', 'max:5120'],
            'persetujuan_ganti_cv' => ['required', 'accepted'],
        ], [
            'berkas_cv_pengganti.required' => 'Pilih berkas PDF pengganti terlebih dahulu.',
            'berkas_cv_pengganti.mimes' => 'Berkas pengganti harus berformat PDF.',
            'berkas_cv_pengganti.max' => 'Berkas terlalu besar. Pilih PDF maksimal 5 MB.',
            'persetujuan_ganti_cv.accepted' => 'Persetujuan wajib dipilih sebelum mengganti CV.',
        ]);

        $file = $request->file('berkas_cv_pengganti');
        $safeOriginal = preg_replace('/[^a-zA-Z0-9._-]/', '_', $file->getClientOriginalName());
        $storedName = time() . '_' . $safeOriginal;
        $storedPath = $file->storeAs('cv-lamaran', $storedName, 'public');
        $fileSizeKb = max(1, (int) round($file->getSize() / 1024));
        $fileSizeLabel = $fileSizeKb >= 1024
            ? number_format($fileSizeKb / 1024, 1) . ' MB'
            : $fileSizeKb . ' KB';

        // Cek apakah berasal dari data DB nyata
        $dbLamaran = PendaftaranLowongan::where('id_lamaran', (int) $id_lamaran)
            ->where('id_pengguna', $pengguna->id_pengguna)
            ->first();

        if ($dbLamaran) {
            if ($dbLamaran->status_lamaran !== 'dikirim') {
                Storage::disk('public')->delete($storedPath);

                return back()->with('error', 'CV tidak dapat diganti karena lamaran sudah masuk tahap peninjauan.');
            }

            $oldPath = $dbLamaran->berkas_cv;
            $dbLamaran->update(['berkas_cv' => $storedPath]);

            if (!empty($oldPath) && Storage::disk('public')->exists($oldPath)) {
                Storage::disk('public')->delete($oldPath);
            }

            return redirect()
                ->route('lowongan.lamaran.index', ['lamaran' => $dbLamaran->id_lamaran])
                ->with('success', 'Berkas CV untuk ' . $dbLamaran->kode_lamaran . ' berhasil diperbarui.');
        }

        // Cek pada mode simulasi
        $simList = session('lamaran_simulasi', []);
        $updated = false;
        foreach ($simList as $idx => $row) {
            if ((int) ($row['id_lamaran'] ?? 0) === (int) $id_lamaran && (int) ($row['id_pengguna'] ?? 0) === (int) $pengguna->id_pengguna) {
                if (($row['status_lamaran'] ?? 'dikirim') !== 'dikirim') {
                    Storage::disk('public')->delete($storedPath);

                    return back()->with('error', 'CV tidak dapat diganti karena lamaran sudah ditinjau.');
                }
                if (!empty($row['berkas_cv']) && Storage::disk('public')->exists($row['berkas_cv'])) {
                    Storage::disk('public')->delete($row['berkas_cv']);
                }
                $simList[$idx]['berkas_cv'] = $storedPath;
                $simList[$idx]['nama_berkas_cv'] = $file->getClientOriginalName();
                $simList[$idx]['ukuran_cv_label'] = $fileSizeLabel;
                $updated = true;
                break;
            }
        }

        if ($updated) {
            session()->put('lamaran_simulasi', $simList);

            return redirect()
                ->route('lowongan.lamaran.index', ['lamaran' => $id_lamaran])
                ->with('success', 'Berkas CV pengganti berhasil disimpan.');
        }

        Storage::disk('public')->delete($storedPath);

        return back()->with('error', 'Data lamaran tidak ditemukan.');
    }

    /**
     * Melihat / mengunduh berkas CV milik pelamar sendiri secara aman.
     */
    public function unduhCv($id_lamaran)
    {
        $pengguna = $this->resolvePengguna();
        if (!$pengguna) {
            return redirect()->route('login');
        }

        $lamaran = $this->loadLamaranPengguna($pengguna)->firstWhere('id_lamaran', (int) $id_lamaran);
        if (!$lamaran || empty($lamaran->berkas_cv) || !Storage::disk('public')->exists($lamaran->berkas_cv)) {
            abort(404, 'Berkas CV tidak ditemukan.');
        }

        $safeFilename = str_replace(['"', '\\', "\r", "\n"], '', basename($lamaran->nama_berkas_cv));

        return response()->file(
            Storage::disk('public')->path($lamaran->berkas_cv),
            ['Content-Disposition' => 'inline; filename="' . $safeFilename . '"']
        );
    }
}
