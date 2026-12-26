<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\LayananBantuan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class LayananBantuanController extends Controller
{
    public const JENIS_OPTIONS = [
        'Rumah sakit',
        'Polisi',
        'Ambulans',
        'Pemadam kebakaran',
        'Lembaga bantuan hukum',
        'Konseling psikologis',
        'Lainnya',
    ];

    public const WILAYAH_OPTIONS = [
        'Bandung',
        'Cimahi',
        'Bandung Barat',
        'Garut',
        'Tasikmalaya',
        'Lainnya',
    ];

    public function index(Request $request): View
    {
        $allItems = LayananBantuan::query()
            ->orderByDesc('id_layanan')
            ->get();

        $totalEntri = $allItems->count();
        $totalAktif = $allItems->filter(fn (LayananBantuan $item) => $item->status_key === 'aktif')->count();
        $totalPerluPemeriksaan = $allItems->filter(fn (LayananBantuan $item) => $item->status_key === 'perlu_pemeriksaan')->count();
        $totalDiarsipkan = $allItems->filter(fn (LayananBantuan $item) => $item->status_key === 'arsip')->count();

        $search = trim((string) $request->query('q', ''));
        $kategori = trim((string) $request->query('kategori', ''));
        $wilayah = trim((string) $request->query('wilayah', ''));
        $status = trim((string) $request->query('status', ''));

        $filtered = $allItems->filter(function (LayananBantuan $item) use ($search, $kategori, $wilayah, $status) {
            if ($search !== '') {
                $needle = mb_strtolower($search);
                $haystack = mb_strtolower(implode(' ', [
                    $item->kode_layanan,
                    $item->nama_layanan,
                    $item->kategori_layanan,
                    $item->wilayah,
                    $item->kontak_simulasi,
                ]));
                if (!str_contains($haystack, $needle)) {
                    return false;
                }
            }

            if ($kategori !== '' && mb_strtolower($item->kategori_layanan) !== mb_strtolower($kategori)) {
                return false;
            }

            if ($wilayah !== '' && mb_strtolower($item->wilayah) !== mb_strtolower($wilayah)) {
                return false;
            }

            if ($status !== '' && $item->status_key !== $status) {
                return false;
            }

            return true;
        })->values();

        $perPage = 5;
        $currentPage = LengthAwarePaginator::resolveCurrentPage();
        $pageItems = $filtered->slice(($currentPage - 1) * $perPage, $perPage)->values();

        $layanans = new LengthAwarePaginator(
            $pageItems,
            $filtered->count(),
            $perPage,
            $currentPage,
            [
                'path' => $request->url(),
                'query' => $request->query(),
            ]
        );

        $jenisOptions = collect(self::JENIS_OPTIONS)
            ->merge($allItems->pluck('kategori_layanan')->filter())
            ->unique()
            ->values()
            ->all();

        $wilayahOptions = collect(self::WILAYAH_OPTIONS)
            ->merge($allItems->map(fn (LayananBantuan $item) => $item->wilayah)->filter())
            ->unique()
            ->values()
            ->all();

        $hasActiveFilters = $search !== '' || $kategori !== '' || $wilayah !== '' || $status !== '';

        return view('admin.layanan.index', compact(
            'layanans',
            'totalEntri',
            'totalAktif',
            'totalPerluPemeriksaan',
            'totalDiarsipkan',
            'jenisOptions',
            'wilayahOptions',
            'hasActiveFilters'
        ));
    }

    public function create(): View
    {
        $layanan = null;
        $jenisOptions = self::JENIS_OPTIONS;
        $wilayahOptions = self::WILAYAH_OPTIONS;

        return view('admin.layanan.form', compact('layanan', 'jenisOptions', 'wilayahOptions'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateLayanan($request);
        $adminId = Auth::guard('admin')->id() ?? Admin::query()->value('id_admin');

        $layanan = LayananBantuan::create([
            'id_admin' => $adminId,
            'nama_layanan' => $validated['nama_layanan'],
            'kategori_layanan' => $validated['kategori_layanan'],
            'deskripsi' => LayananBantuan::composeDeskripsi(
                $validated['deskripsi'] ?? '',
                $this->buildMetaPayload($validated)
            ),
            'alamat' => $validated['alamat'],
            'nomor_telepon' => LayananBantuan::extractNomorTeleponForDb($validated['kontak_simulasi']),
            'jam_operasional' => $validated['jam_operasional'],
            'status_layanan' => $validated['status_entri'] === 'aktif' ? 'aktif' : 'nonaktif',
        ]);

        return redirect()
            ->route('admin.layanan.index')
            ->with('success', $layanan->kode_layanan . ' · ' . $layanan->nama_layanan . ' berhasil disimpan ke direktori.');
    }

    public function edit(int $id): View
    {
        $layanan = LayananBantuan::findOrFail($id);

        $jenisOptions = collect(self::JENIS_OPTIONS)
            ->push($layanan->kategori_layanan)
            ->filter()
            ->unique()
            ->values()
            ->all();

        $wilayahOptions = collect(self::WILAYAH_OPTIONS)
            ->push($layanan->wilayah)
            ->filter()
            ->unique()
            ->values()
            ->all();

        return view('admin.layanan.form', compact('layanan', 'jenisOptions', 'wilayahOptions'));
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $layanan = LayananBantuan::findOrFail($id);
        $validated = $this->validateLayanan($request);

        $layanan->update([
            'nama_layanan' => $validated['nama_layanan'],
            'kategori_layanan' => $validated['kategori_layanan'],
            'deskripsi' => LayananBantuan::composeDeskripsi(
                $validated['deskripsi'] ?? '',
                $this->buildMetaPayload($validated)
            ),
            'alamat' => $validated['alamat'],
            'nomor_telepon' => LayananBantuan::extractNomorTeleponForDb($validated['kontak_simulasi']),
            'jam_operasional' => $validated['jam_operasional'],
            'status_layanan' => $validated['status_entri'] === 'aktif' ? 'aktif' : 'nonaktif',
        ]);

        return redirect()
            ->route('admin.layanan.index')
            ->with('success', 'Perubahan pada ' . $layanan->kode_layanan . ' · ' . $layanan->nama_layanan . ' berhasil disimpan.');
    }

    public function toggleArchive(int $id): RedirectResponse
    {
        $layanan = LayananBantuan::findOrFail($id);
        $meta = $layanan->parseMeta();

        if ($layanan->status_key === 'arsip') {
            $meta['status_detail'] = 'aktif';
            $layanan->update([
                'status_layanan' => 'aktif',
                'deskripsi' => LayananBantuan::composeDeskripsi($layanan->keterangan_bersih, $meta),
            ]);
            $pesan = $layanan->kode_layanan . ' · ' . $layanan->nama_layanan . ' dipulihkan ke direktori aktif.';
        } else {
            $meta['status_detail'] = 'arsip';
            $layanan->update([
                'status_layanan' => 'nonaktif',
                'deskripsi' => LayananBantuan::composeDeskripsi($layanan->keterangan_bersih, $meta),
            ]);
            $pesan = $layanan->kode_layanan . ' · ' . $layanan->nama_layanan . ' berhasil diarsipkan.';
        }

        return redirect()
            ->back()
            ->with('success', $pesan);
    }

    /**
     * @return array<string, mixed>
     */
    private function validateLayanan(Request $request): array
    {
        return $request->validate([
            'kategori_layanan' => ['required', 'string', 'max:50'],
            'nama_layanan' => ['required', 'string', 'max:150'],
            'alamat' => ['required', 'string', 'max:255'],
            'wilayah' => ['required', 'string', 'max:60'],
            'jam_operasional' => ['required', 'string', 'max:100'],
            'deskripsi' => ['nullable', 'string', 'max:3000'],
            'kontak_simulasi' => ['required', 'string', 'max:100'],
            'sumber_informasi' => ['required', 'string', 'max:200'],
            'tanggal_pemeriksaan' => ['nullable', 'string', 'max:60'],
            'pemeriksa' => ['nullable', 'string', 'max:100'],
            'status_entri' => ['required', 'in:aktif,perlu_pemeriksaan,arsip'],
            'konfirmasi_simulasi' => ['accepted'],
        ], [
            'kategori_layanan.required' => 'Jenis layanan wajib dipilih.',
            'nama_layanan.required' => 'Nama layanan wajib diisi.',
            'alamat.required' => 'Alamat wajib diisi.',
            'wilayah.required' => 'Wilayah wajib dipilih.',
            'jam_operasional.required' => 'Jam layanan wajib diisi.',
            'kontak_simulasi.required' => 'Kontak simulasi wajib diisi.',
            'sumber_informasi.required' => 'Sumber informasi wajib diisi.',
            'konfirmasi_simulasi.accepted' => 'Centang pernyataan simulasi sebelum menyimpan layanan.',
        ]);
    }

    /**
     * @param  array<string, mixed>  $validated
     * @return array<string, string>
     */
    private function buildMetaPayload(array $validated): array
    {
        return [
            'wilayah' => (string) $validated['wilayah'],
            'kontak_simulasi' => (string) $validated['kontak_simulasi'],
            'sumber_informasi' => (string) $validated['sumber_informasi'],
            'tanggal_pemeriksaan' => (string) ($validated['tanggal_pemeriksaan'] ?? ''),
            'pemeriksa' => (string) ($validated['pemeriksa'] ?? 'Admin layanan (contoh)'),
            'status_detail' => (string) $validated['status_entri'],
        ];
    }
}
