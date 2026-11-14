<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProgramPemberdayaan;
use App\Models\PendaftaranProgram;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Carbon\Carbon;

class ProgramController extends Controller
{
    /**
     * Tampilan A04 – Manajemen Program (Daftar Program)
     */
    public function index(Request $request)
    {
        $query = ProgramPemberdayaan::query();

        // Filter pencarian judul, ID, fasilitator, atau jenis program
        if ($request->filled('q')) {
            $search = trim($request->q);
            $query->where(function($q) use ($search) {
                $q->where('nama_program', 'like', "%{$search}%")
                  ->orWhere('id_program', 'like', "%{$search}%")
                  ->orWhere('fasilitator', 'like', "%{$search}%")
                  ->orWhere('jenis_program', 'like', "%{$search}%");
            });
        }

        // Filter status program
        if ($request->filled('status') && $request->status !== 'all') {
            $query->where('status_program', $request->status);
        }

        // Filter periode bulan
        if ($request->filled('bulan') && $request->bulan !== 'all') {
            $query->whereRaw("DATE_FORMAT(tanggal_mulai, '%Y-%m') = ?", [$request->bulan]);
        }

        // Hitung peserta diterima & menunggu per program langsung dari database
        $query->withCount([
            'pendaftar as diterima' => function ($q) {
                $q->where('status_pendaftaran', 'diterima');
            },
            'pendaftar as menunggu' => function ($q) {
                $q->where('status_pendaftaran', 'menunggu');
            }
        ]);

        $query->orderBy('id_program', 'desc');

        // Hitung total ringkasan kartu metrik
        $totalAktif = ProgramPemberdayaan::whereIn('status_program', ['akan_datang', 'berlangsung'])->count();
        $totalSelesai = ProgramPemberdayaan::where('status_program', 'selesai')->count();
        $totalPeserta = PendaftaranProgram::where('status_pendaftaran', 'diterima')->count();
        $totalMenunggu = PendaftaranProgram::where('status_pendaftaran', 'menunggu')->count();

        // Ambil daftar bulan unik
        $rawBulan = ProgramPemberdayaan::selectRaw("DATE_FORMAT(tanggal_mulai, '%Y-%m') as periode, MIN(tanggal_mulai) as min_tgl")
            ->groupBy('periode')
            ->orderBy('periode', 'asc')
            ->get();

        $bulanList = [];
        $namaBulanIndo = [
            '01' => 'Januari', '02' => 'Februari', '03' => 'Maret', '04' => 'April',
            '05' => 'Mei', '06' => 'Juni', '07' => 'Juli', '08' => 'Agustus',
            '09' => 'September', '10' => 'Oktober', '11' => 'November', '12' => 'Desember'
        ];

        foreach ($rawBulan as $b) {
            $parts = explode('-', $b->periode);
            $tahun = $parts[0] ?? '2026';
            $bln = $parts[1] ?? '11';
            $label = ($namaBulanIndo[$bln] ?? $bln) . ' ' . $tahun;
            $bulanList[] = [
                'value' => $b->periode,
                'label' => $label
            ];
        }

        $programs = $query->paginate(10)->withQueryString();

        return view('admin.program', compact(
            'programs',
            'totalAktif',
            'totalSelesai',
            'totalPeserta',
            'totalMenunggu',
            'bulanList'
        ));
    }

    /**
     * Tampilan A05 – Tambah Program
     */
    public function create()
    {
        $lastProgram = ProgramPemberdayaan::orderBy('id_program', 'desc')->first();
        $nextId = $lastProgram ? ($lastProgram->id_program + 1) : 1;
        $nextCode = 'PG-' . str_pad($nextId, 3, '0', STR_PAD_LEFT);

        return view('admin.program_create', compact('nextCode'));
    }

    /**
     * Simpan Program Baru
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_program'       => 'required|string|max:150',
            'jenis_program'      => 'required|string|max:100',
            'fasilitator'        => 'required|string|max:150',
            'deskripsi'          => 'required|string',
            'syarat_peserta'     => 'nullable|string',
            'gambar'             => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'tanggal_mulai'      => 'required|date',
            'tanggal_selesai'    => 'nullable|date|after_or_equal:tanggal_mulai',
            'waktu_program'      => 'required|string',
            'metode_program'     => 'required|in:daring,luring',
            'lokasi_program'     => 'nullable|string|max:255',
            'link_webinar'       => 'nullable|string|max:255',
            'kapasitas'          => 'required|integer|min:1',
            'tenggat_pendaftaran'=> 'required|date',
            'status_program'     => 'nullable|in:draft,akan_datang,berlangsung,selesai,dibatalkan'
        ], [
            'tanggal_selesai.after_or_equal' => 'Tanggal selesai harus sama atau setelah tanggal mulai.',
            'kapasitas.min' => 'Kapasitas kuota minimal adalah 1 peserta.',
            'gambar.max' => 'Ukuran gambar maksimal 2MB.',
        ]);

        $validated['id_admin'] = auth('admin')->id() ?? auth()->id() ?? 1;

        // Upload Gambar jika ada
        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            $destPath = public_path('assets/images/programs');
            if (!File::isDirectory($destPath)) {
                File::makeDirectory($destPath, 0755, true, true);
            }
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move($destPath, $filename);
            $validated['gambar'] = $filename;
        }

        // Parsing waktu mulai dan waktu selesai
        $waktu = $validated['waktu_program'];
        if (preg_match_all('/(\d{1,2})[:.](\d{2})/', $waktu, $matches) && count($matches[0]) >= 1) {
            $waktu_mulai = sprintf('%02d:%02d:00', $matches[1][0], $matches[2][0]);
            $waktu_selesai = isset($matches[1][1]) ? sprintf('%02d:%02d:00', $matches[1][1], $matches[2][1]) : $waktu_mulai;
        } else {
            $waktu_mulai = '09:00:00';
            $waktu_selesai = '11:00:00';
        }
        $validated['waktu_mulai'] = $waktu_mulai;
        $validated['waktu_selesai'] = $waktu_selesai;
        unset($validated['waktu_program']);

        if (empty($validated['tanggal_selesai'])) {
            $validated['tanggal_selesai'] = $validated['tanggal_mulai'];
        }

        $validated['syarat_peserta'] = $validated['syarat_peserta'] ?? '-';

        if ($request->input('action') === 'draft') {
            $validated['status_program'] = 'draft';
        } else {
            $validated['status_program'] = $validated['status_program'] ?? 'akan_datang';
        }

        ProgramPemberdayaan::create($validated);

        return redirect()->route('admin.program.index')
            ->with('success', 'Program pemberdayaan berhasil diterbitkan.');
    }

    /**
     * Tampilan Detail Program (Mendukung AJAX / Modal)
     */
    public function show($id)
    {
        $program = ProgramPemberdayaan::withCount([
            'pendaftar as diterima' => function ($q) {
                $q->where('status_pendaftaran', 'diterima');
            },
            'pendaftar as menunggu' => function ($q) {
                $q->where('status_pendaftaran', 'menunggu');
            }
        ])->findOrFail($id);

        if (request()->wantsJson() || request()->ajax()) {
            return response()->json([
                'success' => true,
                'data' => [
                    'id'              => $program->id_program,
                    'kode'            => $program->kode_program,
                    'nama'            => $program->nama_program,
                    'jenis'           => $program->jenis_program,
                    'fasilitator'     => $program->fasilitator,
                    'deskripsi'       => $program->deskripsi,
                    'syarat'          => $program->syarat_peserta ?? 'Tidak ada syarat khusus.',
                    'gambar'          => $program->gambar_url,
                    'tanggal'         => $program->tanggal_mulai ? Carbon::parse($program->tanggal_mulai)->translatedFormat('d F Y') : '-',
                    'tanggal_selesai' => $program->tanggal_selesai ? Carbon::parse($program->tanggal_selesai)->translatedFormat('d F Y') : '-',
                    'waktu'           => substr($program->waktu_mulai ?? '09:00', 0, 5) . '–' . substr($program->waktu_selesai ?? '12:00', 0, 5) . ' WIB',
                    'metode'          => ucfirst($program->metode_program),
                    'lokasi'          => $program->lokasi_program ?? ($program->link_webinar ?? '-'),
                    'link_webinar'    => $program->link_webinar,
                    'kapasitas'       => $program->kapasitas,
                    'diterima'        => $program->diterima,
                    'menunggu'        => $program->menunggu,
                    'sisa'            => max(0, $program->kapasitas - $program->diterima),
                    'tenggat'         => $program->tenggat_pendaftaran ? Carbon::parse($program->tenggat_pendaftaran)->translatedFormat('d F Y, H:i') . ' WIB' : '-',
                    'status'          => $program->status_program,
                    'edit_url'        => route('admin.program.edit', $program->id_program),
                ]
            ]);
        }

        return redirect()->route('admin.program.edit', $id);
    }

    /**
     * Tampilan A06 – Edit Program & Kuota
     */
    public function edit($id)
    {
        $program = ProgramPemberdayaan::withCount([
            'pendaftar as diterima' => function ($q) {
                $q->where('status_pendaftaran', 'diterima');
            },
            'pendaftar as menunggu' => function ($q) {
                $q->where('status_pendaftaran', 'menunggu');
            }
        ])->findOrFail($id);

        $diterima = $program->diterima;
        $menunggu = $program->menunggu;
        $sisaTempat = max(0, $program->kapasitas - $diterima);

        return view('admin.program_edit', compact('program', 'diterima', 'menunggu', 'sisaTempat'));
    }

    /**
     * Update Program & Kuota
     */
    public function update(Request $request, $id)
    {
        $program = ProgramPemberdayaan::findOrFail($id);

        $diterima = $program->pendaftar()->where('status_pendaftaran', 'diterima')->count();

        $validated = $request->validate([
            'nama_program'       => 'required|string|max:150',
            'jenis_program'      => 'required|string|max:100',
            'fasilitator'        => 'required|string|max:150',
            'deskripsi'          => 'required|string',
            'syarat_peserta'     => 'nullable|string',
            'gambar'             => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'tanggal_mulai'      => 'required|date',
            'tanggal_selesai'    => 'nullable|date|after_or_equal:tanggal_mulai',
            'waktu_program'      => 'required|string',
            'metode_program'     => 'required|in:daring,luring',
            'lokasi_program'     => 'nullable|string|max:255',
            'link_webinar'       => 'nullable|string|max:255',
            'kapasitas'          => "required|integer|min:{$diterima}",
            'tenggat_pendaftaran'=> 'required|date',
            'status_program'     => 'nullable|in:draft,akan_datang,berlangsung,selesai,dibatalkan'
        ], [
            'tanggal_selesai.after_or_equal' => 'Tanggal selesai harus sama atau setelah tanggal mulai.',
            'kapasitas.min' => "Kuota kapasitas tidak boleh kurang dari {$diterima} (jumlah peserta yang telah diterima).",
            'gambar.max' => 'Ukuran gambar maksimal 2MB.',
        ]);

        // Upload Gambar baru dan hapus gambar lama dari disk
        if ($request->hasFile('gambar')) {
            if ($program->gambar && !str_starts_with($program->gambar, 'http')) {
                $oldPath = public_path('assets/images/programs/' . $program->gambar);
                if (File::exists($oldPath)) {
                    File::delete($oldPath);
                }
            }

            $file = $request->file('gambar');
            $destPath = public_path('assets/images/programs');
            if (!File::isDirectory($destPath)) {
                File::makeDirectory($destPath, 0755, true, true);
            }
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move($destPath, $filename);
            $validated['gambar'] = $filename;
        }

        $waktu = $validated['waktu_program'];
        if (preg_match_all('/(\d{1,2})[:.](\d{2})/', $waktu, $matches) && count($matches[0]) >= 1) {
            $waktu_mulai = sprintf('%02d:%02d:00', $matches[1][0], $matches[2][0]);
            $waktu_selesai = isset($matches[1][1]) ? sprintf('%02d:%02d:00', $matches[1][1], $matches[2][1]) : $waktu_mulai;
        } else {
            $waktu_mulai = '09:00:00';
            $waktu_selesai = '12:00:00';
        }
        $validated['waktu_mulai'] = $waktu_mulai;
        $validated['waktu_selesai'] = $waktu_selesai;
        unset($validated['waktu_program']);

        if (empty($validated['tanggal_selesai'])) {
            $validated['tanggal_selesai'] = $validated['tanggal_mulai'];
        }

        $validated['syarat_peserta'] = $validated['syarat_peserta'] ?? '-';

        $program->update($validated);

        return redirect()->route('admin.program.index')
            ->with('success', 'Perubahan program dan kuota berhasil disimpan.');
    }

    /**
     * Hapus Program
     * Sesuai aturan bisnis UC-14: Program tidak dapat dihapus jika sudah memiliki pendaftar.
     */
    public function destroy($id)
    {
        $program = ProgramPemberdayaan::findOrFail($id);

        $pendaftarCount = $program->pendaftar()->count();
        if ($pendaftarCount > 0) {
            return redirect()->route('admin.program.index')
                ->with('error', "Program '{$program->nama_program}' tidak dapat dihapus karena sudah memiliki {$pendaftarCount} peserta pendaftar terdaftar.");
        }

        $nama = $program->nama_program;
        $program->delete();

        return redirect()->route('admin.program.index')
            ->with('success', "Program '{$nama}' berhasil dihapus.");
    }
}
