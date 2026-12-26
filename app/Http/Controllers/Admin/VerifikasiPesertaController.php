<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProgramPemberdayaan;
use App\Models\PendaftaranProgram;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class VerifikasiPesertaController extends Controller
{
    /**
     * Proteksi halaman verifikasi khusus admin.
     */
    public function __construct()
    {
        $this->middleware('auth:admin');
    }

    /**
     * A07 - Daftar peserta program.
     */
    public function index(Request $request)
    {
        $programs = ProgramPemberdayaan::withCount([
            'pendaftaran as total_pendaftar',

            'pendaftaran as total_menunggu' => function ($query) {
                $query->where('status_pendaftaran', 'menunggu');
            },

            'pendaftaran as total_diterima' => function ($query) {
                $query->where('status_pendaftaran', 'diterima');
            },

            'pendaftaran as total_ditolak' => function ($query) {
                $query->where('status_pendaftaran', 'ditolak');
            },
        ])
            ->orderBy('tanggal_mulai', 'desc')
            ->get();

        $program = null;
        $peserta = collect();

        if ($request->filled('id_program')) {
            $program = ProgramPemberdayaan::findOrFail(
                $request->id_program
            );

            $query = $program->pendaftaran()
                ->with('pengguna');

            // Pencarian alias peserta, nama pengguna, dan ID pendaftaran.
            if ($request->filled('q')) {
                $search = trim($request->q);

                $query->where(function ($q) use ($search) {
                    $q->where(
                        'id_pendaftaran',
                        'like',
                        "%{$search}%"
                    )->orWhere(
                        'alias_peserta',
                        'like',
                        "%{$search}%"
                    )->orWhereHas('pengguna', function ($userQuery) use ($search) {
                        $userQuery->where(
                            'nama_pengguna',
                            'like',
                            "%{$search}%"
                        );
                    });
                });
            }

            // Filter status pendaftaran.
            if (
                $request->filled('status') &&
                $request->status !== 'all'
            ) {
                $query->where(
                    'status_pendaftaran',
                    $request->status
                );
            }

            // Urutan data.
            $query->orderByDesc('tanggal_daftar');

            $peserta = $query->paginate(10)
                ->withQueryString();
        }

        // Statistik berdasarkan program yang dipilih.
        $totalDiterima = 0;
        $totalMenunggu = 0;
        $totalDitolak = 0;
        $totalPendaftaran = 0;
        $sisaKuota = 0;

        if ($program) {
            $totalDiterima = $program->pendaftaran()
                ->where('status_pendaftaran', 'diterima')
                ->count();

            $totalMenunggu = $program->pendaftaran()
                ->where('status_pendaftaran', 'menunggu')
                ->count();

            $totalDitolak = $program->pendaftaran()
                ->where('status_pendaftaran', 'ditolak')
                ->count();

            $totalPendaftaran = $program->pendaftaran()
                ->whereIn('status_pendaftaran', [
                    'menunggu',
                    'diterima',
                    'ditolak',
                ])
                ->count();

            $sisaKuota = max(
                0,
                $program->kapasitas - $totalDiterima - $totalMenunggu
            );
        }

        return view(
            'admin.VerifikasiPeserta.index',
            compact(
                'programs',
                'program',
                'peserta',
                'totalDiterima',
                'totalMenunggu',
                'totalDitolak',
                'totalPendaftaran',
                'sisaKuota'
            )
        );
    }

    /**
     * A08 - Detail peserta dan keputusan verifikasi.
     */
    public function show($id)
    {
        $pendaftaran = PendaftaranProgram::with([
            'program',
            'pengguna',
        ])->findOrFail($id);

        $program = $pendaftaran->program;

        $totalDiterima = $program->pendaftaran()
            ->where('status_pendaftaran', 'diterima')
            ->count();

        $totalMenunggu = $program->pendaftaran()
            ->where('status_pendaftaran', 'menunggu')
            ->count();

        $sisaKuota = max(
            0,
            $program->kapasitas - $totalDiterima - $totalMenunggu
        );

        // Riwayat keputusan belum tersedia sebagai tabel terpisah.
        // Data yang tersedia ditampilkan dari pendaftaran saat ini.
        return view(
            'admin.VerifikasiPeserta.detail',
            compact(
                'pendaftaran',
                'program',
                'totalDiterima',
                'totalMenunggu',
                'sisaKuota'
            )
        );
    }

    /**
     * Memproses keputusan penerimaan atau penolakan.
     */
    public function updateStatus(Request $request, $id)
    {
        $validated = $request->validate([
            'status_pendaftaran' => [
                'required',
                'in:diterima,ditolak',
            ],
        ]);

        $idAdmin = auth('admin')->id();

        if (!$idAdmin) {
            abort(403, 'Identitas admin tidak ditemukan.');
        }

        DB::transaction(function () use ($id, $validated, $idAdmin) {
            $pendaftaranAwal = PendaftaranProgram::findOrFail($id);

            // Kunci data program agar proses verifikasi tidak
            // berjalan bersamaan saat memeriksa kuota.
            $program = ProgramPemberdayaan::where(
                'id_program',
                $pendaftaranAwal->id_program
            )->lockForUpdate()->firstOrFail();

            $pendaftaran = PendaftaranProgram::where(
                'id_pendaftaran',
                $id
            )->lockForUpdate()->firstOrFail();

            if ($pendaftaran->status_pendaftaran !== 'menunggu') {
                throw ValidationException::withMessages([
                    'status_pendaftaran' =>
                        'Pendaftaran ini sudah diproses.',
                ]);
            }

            // Status menunggu sudah menggunakan kuota.
            // Perubahan menjadi diterima tidak menambah okupansi.
            $pendaftaran->status_pendaftaran =
                $validated['status_pendaftaran'];

            $pendaftaran->id_admin = $idAdmin;
            $pendaftaran->save();
        }, 3);

        return redirect()
            ->route('admin.verifikasi-peserta.show', $id)
            ->with(
                'success',
                $validated['status_pendaftaran'] === 'diterima'
                    ? 'Peserta berhasil diterima.'
                    : 'Pendaftaran peserta berhasil ditolak.'
            );
    }


    public function updateStatusMassal(Request $request)
    {
        $validated = $request->validate([
            'id_program' => [
                'required',
                'exists:program_pemberdayaan,id_program',
            ],
            'ids' => [
                'required',
                'array',
                'min:1',
                'max:100',
            ],
            'ids.*' => [
                'required',
                'integer',
                'distinct',
                'exists:pendaftaran_program,id_pendaftaran',
            ],
            'status_pendaftaran' => [
                'required',
                'in:diterima,ditolak',
            ],
        ]);

        $idAdmin = auth('admin')->id();

        if (!$idAdmin) {
            abort(403, 'Identitas admin tidak ditemukan.');
        }

        DB::transaction(function () use (
            $validated,
            $idAdmin
        ) {
            // Kunci program terlebih dahulu.
            $program = ProgramPemberdayaan::where(
                'id_program',
                $validated['id_program']
            )->lockForUpdate()->firstOrFail();

            // Kunci seluruh pendaftaran yang dipilih.
            $peserta = PendaftaranProgram::whereIn(
                'id_pendaftaran',
                $validated['ids']
            )
                ->orderBy('id_pendaftaran')
                ->lockForUpdate()
                ->get();

            // Pastikan seluruh peserta berasal dari program
            // yang sedang dipilih.
            if (
                $peserta->count() !== count($validated['ids']) ||
                $peserta->contains(function ($item) use ($program) {
                    return $item->id_program != $program->id_program;
                })
            ) {
                throw ValidationException::withMessages([
                    'ids' => 'Data peserta tidak sesuai dengan program yang dipilih.',
                ]);
            }

            // Pastikan seluruh pendaftaran masih menunggu.
            if ($peserta->contains(function ($item) {
                return $item->status_pendaftaran !== 'menunggu';
            })) {
                throw ValidationException::withMessages([
                    'ids' => 'Sebagian peserta sudah diproses. Muat ulang halaman dan periksa kembali.',
                ]);
            }

            foreach ($peserta as $item) {
                $item->status_pendaftaran =
                    $validated['status_pendaftaran'];

                $item->id_admin = $idAdmin;
                $item->save();
            }
        }, 3);

        return redirect()
            ->route('admin.verifikasi-peserta.index', [
                'id_program' => $validated['id_program'],
            ])
            ->with(
                'success',
                count($validated['ids']) .
                ' peserta berhasil diproses.'
            );
    }

    /**
     * A09 - Halaman pencatatan kehadiran.
     */
    public function kehadiran(Request $request)
    {
        $programs = ProgramPemberdayaan::withCount([
            'pendaftaran as total_pendaftar',
            'pendaftaran as total_menunggu' => function ($query) {
                $query->where('status_pendaftaran', 'menunggu');
            },
            'pendaftaran as total_diterima' => function ($query) {
                $query->where('status_pendaftaran', 'diterima');
            },
            'pendaftaran as total_ditolak' => function ($query) {
                $query->where('status_pendaftaran', 'ditolak');
            },
            'pendaftaran as total_hadir' => function ($query) {
                $query->where('status_pendaftaran', 'diterima')
                    ->where('status_kehadiran', 'hadir');
            },
            'pendaftaran as total_tidak_hadir' => function ($query) {
                $query->where('status_pendaftaran', 'diterima')
                    ->where('status_kehadiran', 'tidak_hadir');
            },
        ])
            ->orderBy('tanggal_mulai', 'desc')
            ->get();

        $program = null;
        $peserta = collect();

        if ($request->filled('id_program')) {
            $program = ProgramPemberdayaan::findOrFail(
                $request->id_program
            );

            $query = $program->pendaftaran()
                ->with('pengguna')
                ->where('status_pendaftaran', 'diterima');

            // Pencarian peserta.
            if ($request->filled('q')) {
                $search = trim($request->q);

                $query->where(function ($q) use ($search) {
                    $q->where(
                        'id_pendaftaran',
                        'like',
                        "%{$search}%"
                    )->orWhere(
                        'alias_peserta',
                        'like',
                        "%{$search}%"
                    )->orWhereHas('pengguna', function ($userQuery) use ($search) {
                        $userQuery->where(
                            'nama_pengguna',
                            'like',
                            "%{$search}%"
                        );
                    });
                });
            }

            // Filter kehadiran.
            if (
                $request->filled('kehadiran') &&
                $request->kehadiran !== 'all'
            ) {
                $query->where(
                    'status_kehadiran',
                    $request->kehadiran
                );
            }

            $peserta = $query
                ->orderBy('tanggal_daftar')
                ->paginate(10)
                ->withQueryString();
        }

        // Statistik kehadiran.
        $totalDiterima = 0;
        $totalHadir = 0;
        $totalTidakHadir = 0;
        $totalBelumDicatat = 0;

        if ($program) {
            $baseQuery = $program->pendaftaran()
                ->where('status_pendaftaran', 'diterima');

            $totalDiterima = (clone $baseQuery)->count();

            $totalHadir = (clone $baseQuery)
                ->where('status_kehadiran', 'hadir')
                ->count();

            $totalTidakHadir = (clone $baseQuery)
                ->where('status_kehadiran', 'tidak_hadir')
                ->count();

            $totalBelumDicatat = (clone $baseQuery)
                ->where('status_kehadiran', 'belum')
                ->count();
        }

        return view(
            'admin.VerifikasiPeserta.kehadiran',
            compact(
                'programs',
                'program',
                'peserta',
                'totalDiterima',
                'totalHadir',
                'totalTidakHadir',
                'totalBelumDicatat'
            )
        );
    }

    /**
     * Memperbarui status kehadiran peserta.
     */
    public function updateKehadiran(Request $request, $id)
    {
        $validated = $request->validate([
            'status_kehadiran' => [
                'required',
                'in:hadir,tidak_hadir,belum',
            ],
        ]);

        $pendaftaran = DB::transaction(function () use (
            $id,
            $validated
        ) {
            $pendaftaran = PendaftaranProgram::where(
                'id_pendaftaran',
                $id
            )
                ->lockForUpdate()
                ->firstOrFail();

            if ($pendaftaran->status_pendaftaran !== 'diterima') {
                throw ValidationException::withMessages([
                    'status_kehadiran' =>
                        'Kehadiran hanya dapat dicatat untuk peserta yang diterima.',
                ]);
            }

            $pendaftaran->status_kehadiran =
                $validated['status_kehadiran'];

            $pendaftaran->save();

            return $pendaftaran;
        }, 3);

        return redirect()
            ->route('admin.verifikasi-peserta.kehadiran', [
                'id_program' => $pendaftaran->id_program,
            ])
            ->with(
                'success',
                'Status kehadiran berhasil diperbarui.'
            );
    }
}
