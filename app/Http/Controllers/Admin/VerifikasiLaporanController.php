<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\LaporanKekerasan;
use App\Models\RiwayatPenanganan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class VerifikasiLaporanController extends Controller
{
     public function index(Request $request)
    {
        $query = LaporanKekerasan::with(['pengguna', 'buktiLaporan', 'riwayatPenanganan.admin']);
      if ($request->filled('q')) {
            $kataKunci = trim($request->q);
            $angkaId = preg_replace('/\D/', '', $kataKunci);
            $query->where(function ($sub) use ($kataKunci, $angkaId) {
                $sub->where('jenis_kekerasan', 'like', "%{$kataKunci}%")
                    ->orWhere('lokasi_kejadian', 'like', "%{$kataKunci}%");
                if ($angkaId !== '') {
                    $sub->orWhere('id_laporan', (int) $angkaId);
                }
            });
        }  

        // filter berdasarkan jenis kekerasan
        if ($request->filled('jenis')) {
            $query->where('jenis_kekerasan', 'like', "%{$request->jenis}%");
        }
        // filter berdasarkan wilayah/lokasi
        if ($request->filled('wilayah')) {
            $query->where('lokasi_kejadian', 'like', "%{$request->wilayah}%");
        }
        // filter berdasarkan status laporan
        if ($request->filled('status')) {
            $query->where('status_laporan', $request->status);
        }
        // filter berdasarkan petugas penanggung jawab
        if ($request->filled('petugas')) {
            if ($request->petugas === 'belum') {
                $query->whereDoesntHave('riwayatPenanganan');
            } else {
                $query->whereHas('riwayatPenanganan', fn ($q) => $q->where('id_admin', $request->petugas));
            }
        }
$urutan = $request->get('urutkan', 'terbaru');
        if ($urutan === 'terlama') {
            $query->orderBy('tanggal_laporan', 'asc');
        } else {
            $query->orderBy('tanggal_laporan', 'desc');
        }
        $daftarLaporan = $query->paginate(10)->withQueryString();
     
        $semuaLaporan = LaporanKekerasan::all();
        $statistik = [
            'total'               => $semuaLaporan->count(),
            'menunggu_verifikasi' => $semuaLaporan->where('status_laporan', 'diajukan')->count(),
            'dalam_peninjauan'    => $semuaLaporan->whereIn('status_laporan', ['diverifikasi', 'diproses'])->count(),
            'selesai'             => $semuaLaporan->where('status_laporan', 'selesai')->count(),
        ];
        $laporanTerpilih = $daftarLaporan->first();
        $daftarAdmin = Admin::all();
        return view('admin.laporan.index', compact(
            'daftarLaporan',
            'statistik',
            'laporanTerpilih',
            'daftarAdmin'
        ));
    }
      public function show($id)
    {
        $laporan = LaporanKekerasan::with([
            'pengguna',
            'buktiLaporan',
            'jawabanLaporan.pertanyaanLaporan',
            'riwayatPenanganan.admin',
        ])->findOrFail($id);
        $isAnonim = str_contains(strtolower($laporan->kronologi ?? ''), 'anonim');
        $daftarAdmin = Admin::all();
        return view('admin.laporan.show', compact(
            'laporan',
            'isAnonim',
            'daftarAdmin'
        ));
    }
  public function updateStatus(Request $request, $id)
    {
        // validasi status dan catatan penanganan
        $validated = $request->validate([
            'status_laporan'   => 'required|in:diajukan,diverifikasi,diproses,selesai,ditolak',
            'catatan'          => 'required|string|min:5',
            'catatan_internal' => 'nullable|string',
            'id_admin'         => 'nullable|integer',
        ], [
            'status_laporan.required' => 'Status penanganan wajib dipilih.',
            'catatan.required'        => 'Status dan catatan penanganan wajib diisi.',
            'catatan.min'             => 'Catatan penanganan minimal 5 karakter.',
        ]);
     $laporan = LaporanKekerasan::findOrFail($id);

      $laporan->update([
            'status_laporan' => $validated['status_laporan'],
        ]);

          $catatanLengkap = trim($validated['catatan']);
        if (!empty($validated['catatan_internal'])) {
            $catatanLengkap .= "\n[Catatan Internal]: " . trim($validated['catatan_internal']);
        }
        $idAdmin = $validated['id_admin']
            ?? Auth::guard('admin')->id()
            ?? Admin::value('id_admin');
            
        // simpan ke riwayat penanganan
        RiwayatPenanganan::create([
            'id_laporan'       => $laporan->id_laporan,
            'id_admin'         => $idAdmin,
            'status_laporan'   => $validated['status_laporan'],
            'catatan'          => $catatanLengkap,
            'waktu_penanganan' => now(),
        ]);
        return redirect()
            ->route('admin.laporan.show', $laporan->id_laporan)
            ->with('success', 'Penanganan laporan berhasil disimpan.');
    }
      public function histori(Request $request, $id)
    {
        $laporan = LaporanKekerasan::with([
            'pengguna',
            'riwayatPenanganan' => function ($q) {
                $q->with('admin')->orderBy('waktu_penanganan', 'asc');
            },
        ])->findOrFail($id);
        $isAnonim = str_contains(strtolower($laporan->kronologi ?? ''), 'anonim');
        return view('admin.laporan.histori', compact('laporan', 'isAnonim'));
    }
}
