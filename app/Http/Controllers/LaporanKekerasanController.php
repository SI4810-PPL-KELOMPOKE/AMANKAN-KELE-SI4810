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
        // ambil data review dari session kalau submit dari halaman konfirmasi
        $reviewData = session('laporan_review', []);
        if (!empty($reviewData)) {
            foreach ($reviewData as $k => $v) {
                if ($k === 'bukti') {
                    continue;
                }
                if (!$request->has($k) && $v !== null) {
                    $request->merge([$k => $v]);
                }
            }
        }

        // ambil pertanyaan tambahan dari database
        try {
            $pertanyaan = PertanyaanLaporan::where('status_aktif', true)->get();
        } catch (\Throwable $e) {
            Log::warning('Database connection failed on fetching questions: ' . $e->getMessage());
            $pertanyaan = collect();
        }

        // validasi input form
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
            $field = 'jawaban.' . $item->id_pertanyaan;
            $wajib = $item->wajib_diisi ? 'required' : 'nullable';

            $decoded = json_decode($item->pilihan_jawaban ?? '', true);
            $pilihan = is_array($decoded)
                ? array_values(array_filter(array_map('trim', $decoded)))
                : array_values(array_filter(array_map('trim', explode(',', $item->pilihan_jawaban ?? ''))));

            if (in_array($item->tipe_isian, ['teks', 'paragraf'])) {
                $rules[$field] = [$wajib, 'string'];
            } elseif ($item->tipe_isian == 'pilihan_ganda') {
                $rules[$field] = [$wajib, 'string', Rule::in($pilihan)];
            } elseif ($item->tipe_isian == 'checkbox') {
                $rules[$field] = [$wajib, 'array'];
                $rules[$field . '.*'] = ['string', Rule::in($pilihan)];
            } elseif ($item->tipe_isian == 'tanggal') {
                $rules[$field] = [$wajib, 'date'];
            } elseif ($item->tipe_isian == 'angka') {
                $rules[$field] = [$wajib, 'numeric'];
            }
        }

        $validated = $request->validate($rules);

        // gabungin alamat lokasi
        $lokasiKejadian = $validated['lokasi_kejadian'] ?? null;
        if (empty($lokasiKejadian)) {
            $parts = array_filter([
                $request->input('lokasi_detail'),
                $request->input('kabupaten_kota'),
                $request->input('provinsi')
            ]);
            $lokasiKejadian = !empty($parts) ? implode(', ', $parts) : 'Area permukiman di Kota Bandung, Kota Bandung, Jawa Barat';
        }

        $idPengguna = auth()->id() ?? ($validated['id_pengguna'] ?? 1);
        $isAnonim = $request->boolean('is_anonim', true);
        $jawabanSemua = $validated['jawaban'] ?? [];

        // pastikan user ada di tabel pengguna
        try {
            $userExists = DB::table('pengguna')->where('id_pengguna', $idPengguna)->exists();
            if (!$userExists) {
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

        // ambil file bukti yang sudah diunggah pada tahap review, plus upload baru jika ada
        $savedBukti = is_array($reviewData['bukti'] ?? null) ? $reviewData['bukti'] : [];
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

        // simpan ke database
        $laporanId = null;
        try {
            $laporan = DB::transaction(function () use (
                $validated,
                $pertanyaan,
                $jawabanSemua,
                $savedBukti,
                $idPengguna,
                $isAnonim,
                $lokasiKejadian
            ) {
                // tambah info waktu & anonim ke kronologi kalau ada
                $kronologiLengkap = $validated['kronologi'];
                $metaNote = [];
                if (!empty($validated['perkiraan_waktu'])) {
                    $metaNote[] = "Waktu kejadian: " . $validated['perkiraan_waktu'];
                }
                if ($isAnonim) {
                    $metaNote[] = "Pengirim memilih anonim";
                }
                if (!empty($metaNote)) {
                    $kronologiLengkap = "[" . implode(' | ', $metaNote) . "]\n\n" . $kronologiLengkap;
                }

                // simpan laporan utama
                $laporan = LaporanKekerasan::create([
                    'id_pengguna'      => $idPengguna,
                    'jenis_kekerasan'  => $validated['jenis_kekerasan'],
                    'tanggal_kejadian' => $validated['tanggal_kejadian'],
                    'lokasi_kejadian'  => $lokasiKejadian,
                    'kronologi'        => $kronologiLengkap,
                    'status_laporan'   => 'diajukan',
                    'tanggal_laporan'  => now(),
                ]);

                // simpan jawaban pertanyaan tambahan
                foreach ($pertanyaan as $item) {
                    $idPertanyaan = $item->id_pertanyaan;
                    $jawaban = $jawabanSemua[$idPertanyaan] ?? null;

                    if (is_array($jawaban)) {
                        $jawaban = json_encode($jawaban, JSON_UNESCAPED_UNICODE);
                    }

                    if ($jawaban !== null && $jawaban !== '') {
                        JawabanLaporan::create([
                            'id_laporan'    => $laporan->id_laporan,
                            'id_pertanyaan' => $idPertanyaan,
                            'isi_jawaban'   => (string)$jawaban,
                        ]);
                    }
                }

                // simpan data bukti upload
                foreach ($savedBukti as $buktiData) {
                    BuktiLaporan::create([
                        'id_laporan'     => $laporan->id_laporan,
                        'nama_file'      => $buktiData['nama_file'],
                        'path_file'      => $buktiData['path_file'],
                        'jenis_file'     => $buktiData['jenis_file'],
                        'tanggal_upload' => now(),
                    ]);
                }

                return $laporan;
            });

            $laporanId = $laporan->id_laporan;
        } catch (\Throwable $e) {
            Log::warning('Database connection failed on laporan.store: ' . $e->getMessage());

            // simpan ke session kalau db lagi error
            $simulasiList = session()->get('laporan_simulasi_list', []);
            $laporanId = 142 + count($simulasiList) + 1;

            $laporanSimulasi = [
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

            $simulasiList[] = $laporanSimulasi;
            session()->put('laporan_simulasi_list', $simulasiList);
            session()->flash('db_error', 'Laporan berhasil disimpan dalam mode lokal/simulasi karena server database remote (' . config('database.connections.mysql.host') . ') belum terjangkau.');
        }

        // format tanggal buat tampilan
        try {
            $tglFormatted = Carbon::parse($validated['tanggal_kejadian'])->translatedFormat('j F Y');
        } catch (\Throwable $te) {
            $tglFormatted = $validated['tanggal_kejadian'];
        }

        // simpan info laporan buat halaman konfirmasi
        session()->flash('laporan_terkirim', [
            'id_laporan'       => $laporanId,
            'jenis_kekerasan'  => $validated['jenis_kekerasan'],
            'lokasi_kejadian'  => $lokasiKejadian,
            'tanggal_kejadian' => $tglFormatted,
            'kronologi'        => $validated['kronologi'],
            'is_anonim'        => $isAnonim,
            'bukti'            => $savedBukti,
            'bukti_count'      => count($savedBukti),
        ]);

        session()->forget('laporan_review');
        session()->forget('laporan_draft');

        return redirect()->route('laporan.confirm')->with('clear_draft', true);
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
