<?php

namespace App\Http\Controllers;

use App\Models\LaporanKekerasan;
use App\Models\PertanyaanLaporan;
use App\Models\JawabanLaporan;
use App\Models\BuktiLaporan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Carbon\Carbon;

class LaporanKekerasanController extends Controller
{
    public function index(Request $request)
    {
        $dbConnected = true;
        try {
            $laporan = LaporanKekerasan::orderByDesc('tanggal_laporan')
                ->when($request->filled('cari'), function ($q) use ($request) {
                    // cari nomor id laporan atau kata kunci
                    $cari = preg_replace('/^AMK-\d{4}-0*/i', '', $request->cari);
                    $q->where(function ($sub) use ($cari, $request) {
                        $sub->where('id_laporan', 'like', "%{$cari}%")
                            ->orWhere('jenis_kekerasan', 'like', "%{$request->cari}%")
                            ->orWhere('kronologi', 'like', "%{$request->cari}%");
                    });
                })
                ->when($request->filled('status'), function ($q) use ($request) {
                    $status = $request->status;
                    if ($status === 'diajukan') {
                        $q->whereIn('status_laporan', ['diajukan', 'dalam_peninjauan', 'diverifikasi']);
                    } else {
                        $q->where('status_laporan', $status);
                    }
                })
                ->when($request->filled('tanggal'), function ($q) use ($request) {
                    if ($request->tanggal === 'current_month') {
                        $q->whereMonth('tanggal_laporan', now()->month)
                          ->whereYear('tanggal_laporan', now()->year);
                    } elseif ($request->tanggal === 'last_month') {
                        $q->whereMonth('tanggal_laporan', now()->subMonth()->month)
                          ->whereYear('tanggal_laporan', now()->subMonth()->year);
                    }
                })
                ->get();
        } catch (\Throwable $e) {
            $dbConnected = false;
            Log::warning('Database connection failed on laporan.index: ' . $e->getMessage());
            $laporan = collect();
            session()->flash('db_error', 'Tidak dapat terhubung ke database server (' . config('database.connections.mysql.host') . '). Menampilkan data lokal/simulasi.');
        }

        // data dummy kalau database offline
        if (!$dbConnected) {
            $simulasiList = session()->get('laporan_simulasi_list', []);

            // contoh data awal
            if (empty($simulasiList)) {
                $simulasiList = [
                    [
                        'id_laporan'       => 142,
                        'id_pengguna'      => 1,
                        'jenis_kekerasan'  => 'Kekerasan psikis',
                        'tanggal_kejadian' => '2026-11-01',
                        'lokasi_kejadian'  => 'Area permukiman di Kota Bandung, Kota Bandung, Jawa Barat',
                        'kronologi'        => 'Pada 1 November 2026, saya menerima intimidasi dan tekanan berulang dalam percakapan di lingkungan sekitar.',
                        'is_anonim'        => true,
                        'status_laporan'   => 'diajukan',
                        'tanggal_laporan'  => '2026-11-01 19:42:00',
                    ],
                    [
                        'id_laporan'       => 138,
                        'id_pengguna'      => 1,
                        'jenis_kekerasan'  => 'Perundungan / Bullying',
                        'tanggal_kejadian' => '2026-10-24',
                        'lokasi_kejadian'  => 'Area kampus dan media daring',
                        'kronologi'        => 'Penyebaran pesan yang mengganggu di grup percakapan non-resmi kampus.',
                        'is_anonim'        => true,
                        'status_laporan'   => 'selesai',
                        'tanggal_laporan'  => '2026-10-25 09:15:00',
                    ],
                ];
            }

            // bungkus ke objek model
            $pool = collect($simulasiList)->map(function ($item) {
                $obj = new LaporanKekerasan([
                    'id_pengguna'      => $item['id_pengguna'] ?? 1,
                    'jenis_kekerasan'  => $item['jenis_kekerasan'],
                    'tanggal_kejadian' => $item['tanggal_kejadian'],
                    'lokasi_kejadian'  => $item['lokasi_kejadian'],
                    'kronologi'        => $item['kronologi'],
                    'status_laporan'   => $item['status_laporan'] ?? 'diajukan',
                    'tanggal_laporan'  => $item['tanggal_laporan'] ?? now(),
                ]);
                $obj->id_laporan = $item['id_laporan'];
                $obj->perkiraan_waktu = $item['perkiraan_waktu'] ?? null;
                $obj->is_anonim = $item['is_anonim'] ?? true;
                return $obj;
            });

            // filter search
            if ($request->filled('cari')) {
                $cari = strtolower(trim(preg_replace('/^AMK-\d{4}-0*/i', '', $request->cari)));
                $pool = $pool->filter(function ($item) use ($cari) {
                    return str_contains(strtolower((string)$item->id_laporan), $cari) ||
                           str_contains(strtolower($item->jenis_kekerasan ?? ''), $cari) ||
                           str_contains(strtolower($item->kronologi ?? ''), $cari);
                });
            }

            // filter status
            if ($request->filled('status')) {
                $status = $request->status;
                if ($status === 'diajukan') {
                    $pool = $pool->whereIn('status_laporan', ['diajukan', 'dalam_peninjauan', 'diverifikasi']);
                } else {
                    $pool = $pool->where('status_laporan', $status);
                }
            }

            // filter tanggal
            if ($request->filled('tanggal')) {
                if ($request->tanggal === 'current_month') {
                    $pool = $pool->filter(function ($item) {
                        $tgl = Carbon::parse($item->tanggal_laporan ?? $item->tanggal_kejadian);
                        return $tgl->month === now()->month && $tgl->year === now()->year;
                    });
                } elseif ($request->tanggal === 'last_month') {
                    $pool = $pool->filter(function ($item) {
                        $tgl = Carbon::parse($item->tanggal_laporan ?? $item->tanggal_kejadian);
                        return $tgl->month === now()->subMonth()->month && $tgl->year === now()->subMonth()->year;
                    });
                }
            }

            $laporan = $pool->values();
        }

        return view('laporan.index', compact('laporan'));
    }

    // halaman form laporan baru
    public function create()
    {
        try {
            $pertanyaan = PertanyaanLaporan::where('status_aktif', true)
                ->orderBy('urutan')
                ->get();
        } catch (\Throwable $e) {
            Log::warning('Database connection failed on laporan.create: ' . $e->getMessage());
            $pertanyaan = collect();
        }

        $draftSession = session()->get('laporan_draft', []);

        return view('laporan.create', compact('pertanyaan', 'draftSession'));
    }

    // proses simpan laporan
    public function store(Request $request)
    {
        $reviewData = $this->mergeReviewSession($request);
        $pertanyaan = $this->fetchActivePertanyaan();
        $validated  = $request->validate($this->buildStoreValidationRules($pertanyaan));

        $lokasiKejadian = $this->resolveLokasiKejadian($request, $validated);
        $idPengguna     = auth()->id() ?? ($validated['id_pengguna'] ?? 1);
        $isAnonim       = $request->boolean('is_anonim', true);
        $jawabanSemua   = $validated['jawaban'] ?? [];

        $this->ensurePenggunaExists($idPengguna);
        $savedBukti = $this->collectBuktiFiles($request, $reviewData);

        try {
            $laporanId = $this->persistLaporanToDatabase(
                $validated,
                $pertanyaan,
                $jawabanSemua,
                $savedBukti,
                $idPengguna,
                $isAnonim,
                $lokasiKejadian
            );
        } catch (\Throwable $e) {
            Log::warning('Database connection failed on laporan.store: ' . $e->getMessage());
            $laporanId = $this->saveLaporanSimulasi(
                $validated,
                $savedBukti,
                $idPengguna,
                $isAnonim,
                $lokasiKejadian
            );
        }

        session()->flash('laporan_terkirim', [
            'id_laporan'       => $laporanId,
            'jenis_kekerasan'  => $validated['jenis_kekerasan'],
            'lokasi_kejadian'  => $lokasiKejadian,
            'tanggal_kejadian' => $this->formatTanggalKejadian($validated['tanggal_kejadian']),
            'kronologi'        => $validated['kronologi'],
            'is_anonim'        => $isAnonim,
            'bukti'            => $savedBukti,
            'bukti_count'      => count($savedBukti),
        ]);

        session()->forget(['laporan_review', 'laporan_draft']);

        return redirect()->route('laporan.confirm')->with('clear_draft', true);
    }

    // menggabungkan data review dari session ke request
    private function mergeReviewSession(Request $request): array
    {
        $reviewData = session('laporan_review', []);
        foreach ($reviewData as $key => $value) {
            if ($key !== 'bukti' && !$request->has($key) && $value !== null) {
                $request->merge([$key => $value]);
            }
        }

        return $reviewData;
    }

    // mengambil pertanyaan tambahan aktif dari database
    private function fetchActivePertanyaan()
    {
        try {
            return PertanyaanLaporan::where('status_aktif', true)->get();
        } catch (\Throwable $e) {
            Log::warning('Database connection failed on fetching questions: ' . $e->getMessage());
            return collect();
        }
    }

    // menyusun aturan validasi form laporan
    private function buildStoreValidationRules($pertanyaan): array
    {
        $rules = [
            'id_pengguna'      => 'nullable|integer',
            'jenis_kekerasan'  => 'required|string|max:100',
            'tanggal_kejadian' => 'required',
            'perkiraan_waktu'  => 'nullable|string|max:50',
            'provinsi'         => 'nullable|string|max:100',
            'kabupaten_kota'   => 'nullable|string|max:100',
            'lokasi_detail'    => 'nullable|string|max:255',
            'lokasi_kejadian'  => 'nullable|string|max:255',
            'kronologi'        => 'required|string|min:5',
            'is_anonim'        => 'nullable',
            'persetujuan'      => 'nullable',
            'jawaban'          => 'nullable|array',
            'bukti'            => 'nullable|array|max:5',
            'bukti.*'          => 'file|mimes:jpg,jpeg,png,pdf,mp3|max:10240',
        ];

        foreach ($pertanyaan as $item) {
            $this->appendPertanyaanRule($rules, $item);
        }

        return $rules;
    }

    // menambahkan rule validasi untuk satu pertanyaan tambahan
    private function appendPertanyaanRule(array &$rules, $item): void
    {
        $field   = 'jawaban.' . $item->id_pertanyaan;
        $wajib   = $item->wajib_diisi ? 'required' : 'nullable';
        $pilihan = $this->parsePilihanJawaban($item->pilihan_jawaban);

        match ($item->tipe_isian) {
            'teks', 'paragraf' => $rules[$field] = [$wajib, 'string'],
            'pilihan_ganda'    => $rules[$field] = [$wajib, 'string', Rule::in($pilihan)],
            'checkbox'         => [
                $rules[$field] = [$wajib, 'array'],
                $rules[$field . '.*'] = ['string', Rule::in($pilihan)],
            ],
            'tanggal'          => $rules[$field] = [$wajib, 'date'],
            'angka'            => $rules[$field] = [$wajib, 'numeric'],
            default            => null,
        };
    }

    // mengurai pilihan jawaban dari JSON atau teks dipisah koma
    private function parsePilihanJawaban(?string $raw): array
    {
        $decoded = json_decode($raw ?? '', true);
        $list    = is_array($decoded) ? $decoded : explode(',', $raw ?? '');

        return array_values(array_filter(array_map('trim', $list)));
    }

    // menggabungkan alamat lokasi kejadian
    private function resolveLokasiKejadian(Request $request, array $validated): string
    {
        if (!empty($validated['lokasi_kejadian'])) {
            return $validated['lokasi_kejadian'];
        }

        $parts = array_filter([
            $request->input('lokasi_detail'),
            $request->input('kabupaten_kota'),
            $request->input('provinsi'),
        ]);

        return !empty($parts)
            ? implode(', ', $parts)
            : 'Area permukiman di Kota Bandung, Kota Bandung, Jawa Barat';
    }

    // memastikan data pengguna tersedia di tabel pengguna
    private function ensurePenggunaExists(int $idPengguna): void
    {
        try {
            if (!DB::table('pengguna')->where('id_pengguna', $idPengguna)->exists()) {
                DB::table('pengguna')->insertOrIgnore([
                    'id_pengguna'   => $idPengguna,
                    'nama_pengguna' => 'Nara',
                    'email'         => 'nara@amankankele.com',
                    'kata_sandi'    => bcrypt('password123'),
                    'nomor_hp'      => '081234567890',
                ]);
            }
        } catch (\Throwable $e) {
            Log::warning('Check/create pengguna failed: ' . $e->getMessage());
        }
    }

    // mengumpulkan berkas bukti dari review dan upload baru
    private function collectBuktiFiles(Request $request, array $reviewData): array
    {
        $savedBukti = is_array($reviewData['bukti'] ?? null) ? $reviewData['bukti'] : [];
        if (!$request->hasFile('bukti')) {
            return $savedBukti;
        }

        foreach ($request->file('bukti') as $file) {
            if ($file && $file->isValid()) {
                $savedBukti[] = [
                    'nama_file'  => $file->getClientOriginalName(),
                    'path_file'  => $file->store('bukti-laporan', 'public'),
                    'jenis_file' => $file->getClientMimeType(),
                ];
            }
        }

        return $savedBukti;
    }

    // menyusun teks kronologi beserta catatan waktu dan anonim
    private function formatKronologi(array $validated, bool $isAnonim): string
    {
        $metaNote = [];
        if (!empty($validated['perkiraan_waktu'])) {
            $metaNote[] = 'Waktu kejadian: ' . $validated['perkiraan_waktu'];
        }
        if ($isAnonim) {
            $metaNote[] = 'Pengirim memilih anonim';
        }

        return empty($metaNote)
            ? $validated['kronologi']
            : '[' . implode(' | ', $metaNote) . "]\n\n" . $validated['kronologi'];
    }

    // menyimpan laporan, jawaban, dan bukti ke database dalam satu transaksi
    private function persistLaporanToDatabase(
        array $validated,
        $pertanyaan,
        array $jawabanSemua,
        array $savedBukti,
        int $idPengguna,
        bool $isAnonim,
        string $lokasiKejadian
    ): int {
        $laporan = DB::transaction(function () use (
            $validated,
            $pertanyaan,
            $jawabanSemua,
            $savedBukti,
            $idPengguna,
            $isAnonim,
            $lokasiKejadian
        ) {
            $laporan = LaporanKekerasan::create([
                'id_pengguna'      => $idPengguna,
                'jenis_kekerasan'  => $validated['jenis_kekerasan'],
                'tanggal_kejadian' => $validated['tanggal_kejadian'],
                'lokasi_kejadian'  => $lokasiKejadian,
                'kronologi'        => $this->formatKronologi($validated, $isAnonim),
                'status_laporan'   => 'diajukan',
                'tanggal_laporan'  => now(),
            ]);

            $this->saveJawabanLaporan($laporan->id_laporan, $pertanyaan, $jawabanSemua);
            $this->saveBuktiLaporan($laporan->id_laporan, $savedBukti);

            return $laporan;
        });

        return $laporan->id_laporan;
    }

    // menyimpan jawaban pertanyaan tambahan
    private function saveJawabanLaporan(int $idLaporan, $pertanyaan, array $jawabanSemua): void
    {
        foreach ($pertanyaan as $item) {
            $jawaban = $jawabanSemua[$item->id_pertanyaan] ?? null;
            if (is_array($jawaban)) {
                $jawaban = json_encode($jawaban, JSON_UNESCAPED_UNICODE);
            }
            if ($jawaban !== null && $jawaban !== '') {
                JawabanLaporan::create([
                    'id_laporan'    => $idLaporan,
                    'id_pertanyaan' => $item->id_pertanyaan,
                    'isi_jawaban'   => (string) $jawaban,
                ]);
            }
        }
    }

    // menyimpan daftar bukti laporan
    private function saveBuktiLaporan(int $idLaporan, array $savedBukti): void
    {
        foreach ($savedBukti as $buktiData) {
            BuktiLaporan::create([
                'id_laporan'     => $idLaporan,
                'nama_file'      => $buktiData['nama_file'],
                'path_file'      => $buktiData['path_file'],
                'jenis_file'     => $buktiData['jenis_file'],
                'tanggal_upload' => now(),
            ]);
        }
    }

    // menyimpan laporan ke session sebagai fallback saat database offline
    private function saveLaporanSimulasi(
        array $validated,
        array $savedBukti,
        int $idPengguna,
        bool $isAnonim,
        string $lokasiKejadian
    ): int {
        $simulasiList = session()->get('laporan_simulasi_list', []);
        $laporanId    = 142 + count($simulasiList) + 1;

        $simulasiList[] = [
            'id_laporan'       => $laporanId,
            'id_pengguna'      => $idPengguna,
            'jenis_kekerasan'  => $validated['jenis_kekerasan'],
            'tanggal_kejadian' => $validated['tanggal_kejadian'],
            'perkiraan_waktu'  => $validated['perkiraan_waktu'] ?? null,
            'lokasi_kejadian'  => $lokasiKejadian,
            'kronologi'        => $validated['kronologi'],
            'is_anonim'        => $isAnonim,
            'status_laporan'   => 'diajukan',
            'tanggal_laporan'  => now()->toDateTimeString(),
            'bukti'            => $savedBukti,
        ];

        session()->put('laporan_simulasi_list', $simulasiList);
        session()->flash(
            'db_error',
            'Laporan berhasil disimpan dalam mode lokal/simulasi karena server database remote (' . config('database.connections.mysql.host') . ') belum terjangkau.'
        );

        return $laporanId;
    }

    // memformat tanggal kejadian untuk tampilan konfirmasi
    private function formatTanggalKejadian(string $tanggal): string
    {
        try {
            return Carbon::parse($tanggal)->translatedFormat('j F Y');
        } catch (\Throwable $e) {
            return $tanggal;
        }
    }

    // halaman konfirmasi laporan
    public function confirm(Request $request)
    {
        if ($request->isMethod('post')) {
            return $this->review($request);
        }

        $laporanTerkirim = session('laporan_terkirim', []);
        $laporanReview   = session('laporan_review', []);

        return view('laporan.confirm', compact('laporanTerkirim', 'laporanReview'));
    }

    // proses review sebelum kirim final
    public function review(Request $request)
    {
        $validated = $request->validate([
            'id_pengguna'      => 'nullable|integer',
            'jenis_kekerasan'  => 'required|string|max:100',
            'tanggal_kejadian' => 'required',
            'perkiraan_waktu'  => 'nullable|string|max:50',
            'provinsi'         => 'nullable|string|max:100',
            'kabupaten_kota'   => 'nullable|string|max:100',
            'lokasi_detail'    => 'nullable|string|max:255',
            'lokasi_kejadian'  => 'nullable|string|max:255',
            'kronologi'        => 'required|string|min:5',
            'is_anonim'        => 'nullable',
            'persetujuan'      => 'nullable',
            'jawaban'          => 'nullable|array',
            'bukti'            => 'nullable|array|max:5',
            'bukti.*'          => 'file|mimes:jpg,jpeg,png,pdf,mp3|max:10240',
        ]);

        $lokasiKejadian = $validated['lokasi_kejadian'] ?? null;
        if (empty($lokasiKejadian)) {
            $parts = array_filter([
                $request->input('lokasi_detail'),
                $request->input('kabupaten_kota'),
                $request->input('provinsi')
            ]);
            $lokasiKejadian = !empty($parts) ? implode(', ', $parts) : 'Area permukiman di Kota Bandung, Kota Bandung, Jawa Barat';
        }

        $savedBukti = [];
        if ($request->hasFile('bukti')) {
            foreach ($request->file('bukti') as $file) {
                if ($file && $file->isValid()) {
                    $path = $file->store('bukti-laporan', 'public');
                    $savedBukti[] = [
                        'nama_file'  => $file->getClientOriginalName(),
                        'path_file'  => $path,
                        'jenis_file' => $file->getClientMimeType(),
                    ];
                }
            }
        }

        try {
            $tglFormatted = Carbon::parse($validated['tanggal_kejadian'])->translatedFormat('j F Y');
        } catch (\Throwable $te) {
            $tglFormatted = $validated['tanggal_kejadian'];
        }

        $reviewData = [
            'id_pengguna'      => auth()->id() ?? ($validated['id_pengguna'] ?? 1),
            'jenis_kekerasan'  => $validated['jenis_kekerasan'],
            'tanggal_kejadian' => $validated['tanggal_kejadian'],
            'tanggal_kejadian_formatted' => $tglFormatted,
            'perkiraan_waktu'  => $validated['perkiraan_waktu'] ?? null,
            'provinsi'         => $request->input('provinsi'),
            'kabupaten_kota'   => $request->input('kabupaten_kota'),
            'lokasi_detail'    => $request->input('lokasi_detail'),
            'lokasi_kejadian'  => $lokasiKejadian,
            'kronologi'        => $validated['kronologi'],
            'is_anonim'        => $request->boolean('is_anonim', true),
            'jawaban'          => $validated['jawaban'] ?? [],
            'bukti'            => $savedBukti,
        ];

        session()->put('laporan_review', $reviewData);
        session()->put('laporan_draft', $reviewData);

        return redirect()->route('laporan.confirm');
    }

    // halaman detail laporan
    public function show($id)
    {
        try {
            $laporan = LaporanKekerasan::with([
                'buktiLaporan',
                'jawabanLaporan.pertanyaanLaporan'
            ])->findOrFail($id);
        } catch (\Throwable $e) {
            Log::warning('Database connection failed on laporan.show: ' . $e->getMessage());

            // cek dari session kalau db lagi offline
            $simulasiList = session()->get('laporan_simulasi_list', []);
            $found = collect($simulasiList)->firstWhere('id_laporan', (int)$id);

            if ($found) {
                $laporan = new LaporanKekerasan([
                    'id_pengguna'      => $found['id_pengguna'] ?? 1,
                    'jenis_kekerasan'  => $found['jenis_kekerasan'],
                    'tanggal_kejadian' => $found['tanggal_kejadian'],
                    'lokasi_kejadian'  => $found['lokasi_kejadian'],
                    'kronologi'        => $found['kronologi'],
                    'status_laporan'   => $found['status_laporan'] ?? 'diajukan',
                    'tanggal_laporan'  => $found['tanggal_laporan'] ?? now(),
                ]);
                $laporan->id_laporan = $found['id_laporan'];
                $laporan->perkiraan_waktu = $found['perkiraan_waktu'] ?? null;
                $laporan->is_anonim = $found['is_anonim'] ?? true;

                $buktiModels = collect($found['bukti'] ?? [])->map(function ($b, $idx) use ($id) {
                    $bukti = new BuktiLaporan([
                        'nama_file'  => $b['nama_file'],
                        'path_file'  => $b['path_file'],
                        'jenis_file' => $b['jenis_file'] ?? 'image/jpeg',
                    ]);
                    $bukti->id_bukti = $idx + 1;
                    $bukti->id_laporan = $id;
                    return $bukti;
                });

                $laporan->setRelation('buktiLaporan', $buktiModels);
                $laporan->setRelation('jawabanLaporan', collect());
            } else {
                // data cadangan default
                $laporan = new LaporanKekerasan([
                    'id_pengguna'      => 142,
                    'jenis_kekerasan'  => 'Kekerasan psikis',
                    'tanggal_kejadian' => '2026-11-01',
                    'lokasi_kejadian'  => 'Area permukiman di Kota Bandung, Kota Bandung, Jawa Barat',
                    'kronologi'        => "Pada 1 November 2026, saya menerima ucapan merendahkan dan tekanan berulang dalam percakapan di lingkungan tempat tinggal. Saya merasa tidak nyaman dan ingin memperoleh pendampingan untuk menentukan langkah selanjutnya.",
                    'status_laporan'   => 'dalam_peninjauan',
                ]);
                $laporan->id_laporan = $id;
                $laporan->setRelation('buktiLaporan', collect());
                $laporan->setRelation('jawabanLaporan', collect());
            }
        }

        return view('laporan.show', compact('laporan'));
    }
}
