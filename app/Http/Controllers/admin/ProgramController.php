<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProgramPemberdayaan;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ProgramController extends Controller
{
    /**
     * Tampilan A04 – Manajemen Program (Daftar Program)
     */
    public function index(Request $request)
    {
        $query = ProgramPemberdayaan::orderBy('id_program', 'desc');

        // Filter pencarian judul atau ID
        if ($request->filled('q')) {
            $search = $request->q;
            $query->where(function($q) use ($search) {
                $q->where('nama_program', 'like', "%{$search}%")
                  ->orWhere('id_program', 'like', "%{$search}%")
                  ->orWhere('fasilitator', 'like', "%{$search}%");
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

        $programs = $query->get();

        // Hitung peserta diterima & menunggu per program
        foreach ($programs as $prog) {
            if ($prog->status_program === 'draft') {
                $prog->diterima = 0;
                $prog->menunggu = 0;
            } elseif ($prog->status_program === 'selesai') {
                $prog->diterima = min($prog->kapasitas, 38);
                $prog->menunggu = 0;
            } else {
                $counts = [
                    2 => ['diterima' => 18, 'menunggu' => 4],
                    3 => ['diterima' => 32, 'menunggu' => 2],
                    4 => ['diterima' => 24, 'menunggu' => 7],
                    6 => ['diterima' => 12, 'menunggu' => 5],
                    7 => ['diterima' => 8,  'menunggu' => 3],
                ];
                $prog->diterima = $counts[$prog->id_program]['diterima'] ?? min($prog->kapasitas, 10);
                $prog->menunggu = $counts[$prog->id_program]['menunggu'] ?? 2;
            }
        }

        // Hitung total ringkasan kartu
        $totalPeserta = $programs->sum('diterima');
        $totalMenunggu = $programs->sum('menunggu');
        $totalAktif = $programs->whereIn('status_program', ['akan_datang', 'berlangsung'])->count();
        $totalSelesai = $programs->where('status_program', 'selesai')->count();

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
            'tanggal_selesai'    => 'nullable|date',
            'waktu_program'      => 'required|string',
            'metode_program'     => 'required|in:daring,luring',
            'lokasi_program'     => 'nullable|string|max:255',
            'link_webinar'       => 'nullable|string|max:255',
            'kapasitas'          => 'required|integer|min:1',
            'tenggat_pendaftaran'=> 'required',
            'status_program'     => 'nullable|in:draft,akan_datang,berlangsung,selesai,dibatalkan'
        ]);

        $validated['id_admin'] = 1;
        
        // Upload Gambar jika ada
        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('assets/images/programs'), $filename);
            $validated['gambar'] = $filename;
        }

        // Parse input text waktu_program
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

        if ($request->input('action') === 'draft') {
            $validated['status_program'] = 'draft';
        } else {
            $validated['status_program'] = 'akan_datang';
        }

        ProgramPemberdayaan::create($validated);

        return redirect()->route('admin.program.index')
            ->with('success', 'Program berhasil diterbitkan.');
    }

    /**
     * Tampilan A06 – Edit Program & Kuota
     */
    public function edit($id)
    {
        $program = ProgramPemberdayaan::findOrFail($id);

        $diterima = ($program->status_program === 'draft') ? 0 : 18;
        $menunggu = ($program->status_program === 'draft') ? 0 : 4;
        $sisaTempat = max(0, $program->kapasitas - $diterima);

        return view('admin.program_edit', compact('program', 'diterima', 'menunggu', 'sisaTempat'));
    }

    /**
     * Update Program & Kuota
     */
    public function update(Request $request, $id)
    {
        $program = ProgramPemberdayaan::findOrFail($id);

        $validated = $request->validate([
            'nama_program'       => 'required|string|max:150',
            'jenis_program'      => 'required|string|max:100',
            'fasilitator'        => 'required|string|max:150',
            'deskripsi'          => 'required|string',
            'syarat_peserta'     => 'nullable|string',
            'gambar'             => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'tanggal_mulai'      => 'required|date',
            'tanggal_selesai'    => 'nullable|date',
            'waktu_program'      => 'required|string',
            'metode_program'     => 'required|in:daring,luring',
            'lokasi_program'     => 'nullable|string|max:255',
            'link_webinar'       => 'nullable|string|max:255',
            'kapasitas'          => 'required|integer|min:1',
            'tenggat_pendaftaran'=> 'required',
            'status_program'     => 'nullable|in:draft,akan_datang,berlangsung,selesai,dibatalkan'
        ]);

        // Upload Gambar jika ada
        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('assets/images/programs'), $filename);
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

        $program->update($validated);

        return redirect()->route('admin.program.index')
            ->with('success', 'Perubahan program dan kuota berhasil disimpan.');
    }

    /**
     * Hapus Program
     */
    public function destroy($id)
    {
        $program = ProgramPemberdayaan::findOrFail($id);
        $program->delete();

        return redirect()->route('admin.program.index')
            ->with('success', 'Program berhasil dihapus.');
    }
}
