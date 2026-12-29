<?php

namespace App\Http\Controllers;

use App\Models\LaporanKekerasan;
use App\Services\LaporanSimulasiService;
use App\Services\LaporanSubmissionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class LaporanKekerasanController extends Controller
{
    public function __construct(
        private LaporanSubmissionService $submissionService,
        private LaporanSimulasiService $simulasiService
    ) {
    }

    public function index(Request $request)
    {
        try {
            $laporan = $this->queryLaporanFromDatabase($request);
        } catch (\Throwable $e) {
            Log::warning('Database connection failed on laporan.index: ' . $e->getMessage());
            session()->flash('db_error', 'Tidak dapat terhubung ke database server (' . config('database.connections.mysql.host') . '). Menampilkan data lokal/simulasi.');
            $laporan = $this->simulasiService->getFilteredList($request);
        }

        return view('laporan.index', compact('laporan'));
    }

    // halaman form laporan baru
    public function create()
    {
        $pertanyaan = $this->submissionService->fetchActivePertanyaan();
        $draftSession = session()->get('laporan_draft', []);

        return view('laporan.create', compact('pertanyaan', 'draftSession'));
    }

    // proses simpan laporan
    public function store(Request $request)
    {
        $reviewData = $this->mergeReviewSession($request);
        $pertanyaan = $this->submissionService->fetchActivePertanyaan();
        $validated = $request->validate($this->submissionService->buildStoreRules($pertanyaan));

        $payload = [
            'validated'       => $validated,
            'pertanyaan'      => $pertanyaan,
            'jawaban'         => $validated['jawaban'] ?? [],
            'saved_bukti'     => $this->submissionService->collectBukti($request, $reviewData),
            'id_pengguna'     => auth()->id() ?? ($validated['id_pengguna'] ?? 1),
            'is_anonim'       => $request->boolean('is_anonim', true),
            'lokasi_kejadian' => $this->submissionService->resolveLokasi($request, $validated),
        ];

        try {
            $laporanId = $this->submissionService->persist($payload);
        } catch (\Throwable $e) {
            Log::warning('Database connection failed on laporan.store: ' . $e->getMessage());
            $laporanId = $this->simulasiService->save($payload);
        }

        session()->flash('laporan_terkirim', [
            'id_laporan'       => $laporanId,
            'jenis_kekerasan'  => $validated['jenis_kekerasan'],
            'lokasi_kejadian'  => $payload['lokasi_kejadian'],
            'tanggal_kejadian' => $this->submissionService->formatTanggal($validated['tanggal_kejadian']),
            'kronologi'        => $validated['kronologi'],
            'is_anonim'        => $payload['is_anonim'],
            'bukti'            => $payload['saved_bukti'],
            'bukti_count'      => count($payload['saved_bukti']),
        ]);

        session()->forget(['laporan_review', 'laporan_draft']);

        return redirect()->route('laporan.confirm')->with('clear_draft', true);
    }

    // halaman konfirmasi laporan
    public function confirm(Request $request)
    {
        if ($request->isMethod('post')) {
            return $this->review($request);
        }

        $laporanTerkirim = session('laporan_terkirim', []);
        $laporanReview = session('laporan_review', []);

        return view('laporan.confirm', compact('laporanTerkirim', 'laporanReview'));
    }

    // proses review sebelum kirim final
    public function review(Request $request)
    {
        $validated = $request->validate($this->submissionService->buildBaseRules());

        $reviewData = [
            'id_pengguna'                => auth()->id() ?? ($validated['id_pengguna'] ?? 1),
            'jenis_kekerasan'            => $validated['jenis_kekerasan'],
            'tanggal_kejadian'           => $validated['tanggal_kejadian'],
            'tanggal_kejadian_formatted' => $this->submissionService->formatTanggal($validated['tanggal_kejadian']),
            'perkiraan_waktu'            => $validated['perkiraan_waktu'] ?? null,
            'provinsi'                   => $request->input('provinsi'),
            'kabupaten_kota'             => $request->input('kabupaten_kota'),
            'lokasi_detail'              => $request->input('lokasi_detail'),
            'lokasi_kejadian'            => $this->submissionService->resolveLokasi($request, $validated),
            'kronologi'                  => $validated['kronologi'],
            'is_anonim'                  => $request->boolean('is_anonim', true),
            'jawaban'                    => $validated['jawaban'] ?? [],
            'bukti'                      => $this->submissionService->collectBukti($request),
        ];

        session()->put('laporan_review', $reviewData);
        session()->put('laporan_draft', $reviewData);

        return redirect()->route('laporan.confirm');
    }

    // halaman detail laporan
    public function show($id)
    {
        try {
            $query = LaporanKekerasan::with([
                'buktiLaporan',
                'jawabanLaporan.pertanyaanLaporan',
                'riwayatPenanganan' => fn ($q) => $q->with('admin')->orderByDesc('waktu_penanganan'),
            ]);

            if (auth()->check()) {
                $query->where('id_pengguna', auth()->id());
            }

            $laporan = $query->findOrFail($id);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            throw $e;
        } catch (\Throwable $e) {
            Log::warning('Database connection failed on laporan.show: ' . $e->getMessage());
            $laporan = $this->simulasiService->findById((int) $id);
        }

        return view('laporan.show', compact('laporan'));
    }

    // mengambil dan memfilter daftar laporan dari database
    private function queryLaporanFromDatabase(Request $request)
    {
        $query = LaporanKekerasan::orderByDesc('tanggal_laporan');

        if (auth()->check()) {
            $query->where('id_pengguna', auth()->id());
        }

        if ($request->filled('cari')) {
            $cari = preg_replace('/^AMK-\d{4}-0*/i', '', $request->cari);
            $query->where(function ($sub) use ($cari, $request) {
                $sub->where('id_laporan', 'like', "%{$cari}%")
                    ->orWhere('jenis_kekerasan', 'like', "%{$request->cari}%")
                    ->orWhere('kronologi', 'like', "%{$request->cari}%");
            });
        }

        if ($request->filled('status')) {
            $this->applyStatusFilter($query, $request->status);
        }

        if ($request->filled('tanggal')) {
            $this->applyTanggalFilter($query, $request->tanggal);
        }

        return $query->get();
    }

    // menerapkan filter status pada query database
    private function applyStatusFilter($query, string $status): void
    {
        if ($status === 'diajukan') {
            $query->whereIn('status_laporan', ['diajukan', 'dalam_peninjauan', 'diverifikasi']);
            return;
        }

        $query->where('status_laporan', $status);
    }

    // menerapkan filter periode tanggal pada query database
    private function applyTanggalFilter($query, string $periode): void
    {
        $target = match ($periode) {
            'current_month' => now(),
            'last_month'    => now()->subMonth(),
            default         => null,
        };

        if ($target) {
            $query->whereMonth('tanggal_laporan', $target->month)
                ->whereYear('tanggal_laporan', $target->year);
        }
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
}
