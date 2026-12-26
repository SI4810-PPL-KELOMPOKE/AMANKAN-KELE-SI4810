<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Pengguna;
use App\Models\ProgramPemberdayaan;
use App\Models\PendaftaranProgram;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\ValidationException;
use Carbon\Carbon;

class PendaftaranProgramController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | AUTENTIKASI PENGGUNA
    |--------------------------------------------------------------------------
    */

    private function getPengguna()
    {
        $authUser = Auth::guard('web')->user();

        if ($authUser) {
            $idPengguna = $authUser->id_pengguna
                ?? $authUser->getAuthIdentifier();

            $pengguna = Pengguna::where(
                'id_pengguna',
                $idPengguna
            )->first();

            if ($pengguna) {
                return $pengguna;
            }
        }

        return $this->getPenggunaSimulasi();
    }

    private function getPenggunaSimulasi()
    {
        $simulasi = session('pengguna_simulasi');

        if (!$simulasi || !is_array($simulasi)) {
            return null;
        }

        $query = Pengguna::query();

        if (!empty($simulasi['id_pengguna'])) {
            $query->where(
                'id_pengguna',
                $simulasi['id_pengguna']
            );
        } elseif (!empty($simulasi['email'])) {
            $query->where('email', $simulasi['email']);
        } else {
            return null;
        }

        return $query->first();
    }

    private function redirectLogin()
    {
        return redirect()
            ->route('login')
            ->with('error', 'Silakan login terlebih dahulu.');
    }

    /*
    |--------------------------------------------------------------------------
    | FORMAT DATA PROGRAM
    |--------------------------------------------------------------------------
    */

    private function prepareProgram($program)
    {
        if (!$program) {
            return null;
        }

        $optionalFields = [
            'jenis_program',
            'metode_program',
            'fasilitator',
            'waktu_mulai',
            'waktu_selesai',
            'tenggat_pendaftaran',
            'syarat_peserta',
            'gambar',
            'gambar_program',
            'lokasi_program',
            'link_webinar',
        ];

        foreach ($optionalFields as $field) {
            if (!isset($program->{$field})) {
                $program->{$field} = null;
            }
        }

        $gambar = $program->gambar_program ?: $program->gambar;

        if ($gambar) {
            $program->gambar_url = filter_var(
                $gambar,
                FILTER_VALIDATE_URL
            )
                ? $gambar
                : asset('storage/' . ltrim($gambar, '/'));
        } else {
            $program->gambar_url = null;
        }

        return $program;
    }

    /*
    |--------------------------------------------------------------------------
    | PEMERIKSAAN KELAYAKAN PENDAFTARAN
    |--------------------------------------------------------------------------
    */

    private function getRegistrationError(
        $program,
        $idProgram,
        $idPengguna
    ) {
        if (!$program) {
            return 'Program tidak ditemukan.';
        }

        if (
            isset($program->status_program) &&
            !in_array($program->status_program, [
                'akan_datang',
                'berlangsung',
            ])
        ) {
            return 'Program tidak tersedia untuk pendaftaran.';
        }

        if (
            Carbon::parse($program->tanggal_selesai)
                ->lt(Carbon::today())
        ) {
            return 'Program sudah selesai.';
        }

        if (
            !empty($program->tenggat_pendaftaran) &&
            Carbon::parse($program->tenggat_pendaftaran)
                ->lt(Carbon::today())
        ) {
            return 'Pendaftaran program sudah ditutup.';
        }

        $sudahMendaftar = DB::table('pendaftaran_program')
            ->where('id_program', $idProgram)
            ->where('id_pengguna', $idPengguna)
            ->where('status_pendaftaran', '!=', 'dibatalkan')
            ->exists();

        if ($sudahMendaftar) {
            return 'Kamu sudah terdaftar pada program ini.';
        }

        $jumlahPeserta = DB::table('pendaftaran_program')
            ->where('id_program', $idProgram)
            ->whereIn('status_pendaftaran', [
                'menunggu',
                'diterima',
            ])
            ->count();

        if ($jumlahPeserta >= (int) $program->kapasitas) {
            return 'Kuota program sudah penuh.';
        }

        return null;
    }

    private function validateRegistrationColumns()
    {
        $requiredColumns = [
            'alias_peserta',
            'wilayah_domisili',
            'motivasi',
            'persetujuan_aturan',
        ];

        foreach ($requiredColumns as $column) {
            if (!Schema::hasColumn('pendaftaran_program', $column)) {
                throw ValidationException::withMessages([
                    'database' =>
                        "Kolom {$column} belum tersedia pada tabel pendaftaran_program. Jalankan migration terlebih dahulu.",
                ]);
            }
        }
    }

    private function validateProgramForRegistration(
        $program,
        $idProgram,
        $idPengguna
    ) {
        $error = $this->getRegistrationError(
            $program,
            $idProgram,
            $idPengguna
        );

        if ($error) {
            throw ValidationException::withMessages([
                'id_program' => $error,
            ]);
        }
    }

    /*
    |--------------------------------------------------------------------------
    | DATA PENDAFTARAN
    |--------------------------------------------------------------------------
    */

    private function getParticipantCount($idProgram)
    {
        return DB::table('pendaftaran_program')
            ->where('id_program', $idProgram)
            ->whereIn('status_pendaftaran', [
                'menunggu',
                'diterima',
            ])
            ->count();
    }

    private function getRegistrationData(
        Request $request,
        $pengguna
    ) {
        $data = [
            'id_program' => $request->id_program,
            'id_pengguna' => $pengguna->id_pengguna,
            'tanggal_daftar' => now(),
            'status_pendaftaran' => 'menunggu',
            'status_kehadiran' => 'belum',
            'alias_peserta' => $request->alias_peserta,
            'wilayah_domisili' => $request->wilayah_domisili,
            'motivasi' => $request->motivasi,
            'persetujuan_aturan' => 1,
        ];

        $filteredData = [];

        foreach ($data as $column => $value) {
            if (Schema::hasColumn('pendaftaran_program', $column)) {
                $filteredData[$column] = $value;
            }
        }

        if (Schema::hasColumn('pendaftaran_program', 'created_at')) {
            $filteredData['created_at'] = now();
        }

        if (Schema::hasColumn('pendaftaran_program', 'updated_at')) {
            $filteredData['updated_at'] = now();
        }

        return $filteredData;
    }

    /*
    |--------------------------------------------------------------------------
    | 1. OVERVIEW PROGRAM PEMBERDAYAAN
    |--------------------------------------------------------------------------
    */

    public function index(Request $request)
    {
        $pengguna = $this->getPengguna();

        if (!$pengguna) {
            return $this->redirectLogin();
        }

        $idPengguna = $pengguna->id_pengguna;

        // Mengambil katalog program dan menghitung peserta aktif.
        $query = DB::table('program_pemberdayaan')
            ->select('program_pemberdayaan.*')
            ->selectSub(
                DB::table('pendaftaran_program')
                    ->selectRaw('COUNT(*)')
                    ->whereColumn(
                        'pendaftaran_program.id_program',
                        'program_pemberdayaan.id_program'
                    )
                    ->whereIn(
                        'pendaftaran_program.status_pendaftaran',
                        ['menunggu', 'diterima']
                    ),
                'peserta_terdaftar_count'
            );

        // Filter pencarian.
        if ($request->filled('q')) {
            $query->where(
                'nama_program',
                'like',
                '%' . $request->q . '%'
            );
        }

        // Filter kategori.
        if ($request->filled('kategori')) {
            $query->where('jenis_program', $request->kategori);
        }

        // Filter metode.
        if ($request->filled('metode')) {
            $query->where('metode_program', $request->metode);
        }

        $programs = $query
            ->orderBy('tanggal_mulai', 'desc')
            ->get()
            ->map(function ($program) {
                return $this->prepareProgram($program);
            });

        // Mengambil kategori program.
        $categories = Schema::hasColumn(
            'program_pemberdayaan',
            'jenis_program'
        )
            ? DB::table('program_pemberdayaan')
                ->whereNotNull('jenis_program')
                ->distinct()
                ->orderBy('jenis_program')
                ->pluck('jenis_program')
            : collect();

        // Mengambil pendaftaran milik pengguna.
        $pendaftaranSaya = PendaftaranProgram::with('program')
            ->where('id_pengguna', $idPengguna)
            ->orderByDesc('tanggal_daftar')
            ->get();

        // Menghitung statistik dari data pendaftaran yang sudah diambil.
        $statDiterima = $pendaftaranSaya
            ->where('status_pendaftaran', 'diterima')
            ->count();

        $statMenunggu = $pendaftaranSaya
            ->where('status_pendaftaran', 'menunggu')
            ->count();

        $statProgramDiikuti = $statDiterima + $statMenunggu;

        return view('user.PendaftaranProgram.index', compact(
            'pengguna',
            'programs',
            'categories',
            'pendaftaranSaya',
            'statProgramDiikuti',
            'statDiterima',
            'statMenunggu'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | 2. MENAMPILKAN FORMULIR PENDAFTARAN
    |--------------------------------------------------------------------------
    */

    public function create($id_program)
    {
        $pengguna = $this->getPengguna();

        if (!$pengguna) {
            return $this->redirectLogin();
        }

        $program = DB::table('program_pemberdayaan')
            ->where('id_program', $id_program)
            ->first();

        if (!$program) {
            return redirect()
                ->route('pengguna.program.index')
                ->with('error', 'Program tidak ditemukan.');
        }

        $program = $this->prepareProgram($program);

        $error = $this->getRegistrationError(
            $program,
            $id_program,
            $pengguna->id_pengguna
        );

        if ($error) {
            return redirect()
                ->route('pengguna.program.index')
                ->with('error', $error);
        }

        return view(
            'user.PendaftaranProgram.pendaftaran',
            compact('pengguna', 'program')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | 3. VALIDASI FORMULIR PENDAFTARAN
    |--------------------------------------------------------------------------
    */

    private function validateRegistrationRequest(Request $request)
    {
        return $request->validate(
            [
                'id_program' => [
                    'required',
                    'integer',
                    'exists:program_pemberdayaan,id_program',
                ],
                'alias_peserta' => [
                    'required',
                    'string',
                    'max:100',
                ],
                'wilayah_domisili' => [
                    'required',
                    'string',
                    'max:150',
                ],
                'motivasi' => [
                    'required',
                    'string',
                    'max:1000',
                ],
                'persetujuan_aturan' => [
                    'required',
                    'accepted',
                ],
            ],
            [
                'id_program.required' =>
                    'Program harus dipilih.',
                'alias_peserta.required' =>
                    'Nama peserta wajib diisi.',
                'alias_peserta.max' =>
                    'Nama peserta maksimal 100 karakter.',
                'wilayah_domisili.required' =>
                    'Wilayah domisili wajib diisi.',
                'motivasi.required' =>
                    'Motivasi mengikuti program wajib diisi.',
                'motivasi.max' =>
                    'Motivasi maksimal 1000 karakter.',
                'persetujuan_aturan.accepted' =>
                    'Kamu harus menyetujui ketentuan program.',
            ]
        );
    }

    /*
    |--------------------------------------------------------------------------
    | 4. MENYIMPAN PENDAFTARAN PROGRAM
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
    {
        $pengguna = $this->getPengguna();

        if (!$pengguna) {
            return $this->redirectLogin();
        }

        $this->validateRegistrationRequest($request);

        $this->validateRegistrationColumns();

        try {
            DB::transaction(function () use ($request, $pengguna) {
                $idProgram = $request->id_program;

                // Mengunci program selama proses pendaftaran.
                $program = DB::table('program_pemberdayaan')
                    ->where('id_program', $idProgram)
                    ->lockForUpdate()
                    ->first();

                // Memeriksa ulang seluruh ketentuan di dalam transaksi.
                $this->validateProgramForRegistration(
                    $program,
                    $idProgram,
                    $pengguna->id_pengguna
                );

                // Menyiapkan dan menyimpan data pendaftaran.
                $dataPendaftaran = $this->getRegistrationData(
                    $request,
                    $pengguna
                );

                DB::table('pendaftaran_program')
                    ->insert($dataPendaftaran);
            }, 3);

            return redirect()
                ->route('pengguna.program.index')
                ->with(
                    'success',
                    'Pendaftaran program berhasil dikirim. Silakan menunggu verifikasi admin.'
                );

        } catch (ValidationException $e) {
            throw $e;

        } catch (\Illuminate\Database\QueryException $e) {
            // Menangani kemungkinan pendaftaran ganda.
            if ($e->getCode() == 23000) {
                return redirect()
                    ->back()
                    ->withInput()
                    ->with(
                        'error',
                        'Kamu sudah terdaftar pada program ini.'
                    );
            }

            throw $e;
        }
    }

    /*
    |--------------------------------------------------------------------------
    | 5. RIWAYAT PENDAFTARAN PENGGUNA
    |--------------------------------------------------------------------------
    */

    public function riwayat()
    {
        $pengguna = $this->getPengguna();

        if (!$pengguna) {
            return $this->redirectLogin();
        }

        $idPengguna = $pengguna->id_pengguna;

        $riwayatPendaftaran = PendaftaranProgram::with('program')
            ->where('id_pengguna', $idPengguna)
            ->orderByDesc('tanggal_daftar')
            ->paginate(10);

        // Mengambil jumlah pendaftaran berdasarkan status dalam satu query.
        $statistik = PendaftaranProgram::where(
            'id_pengguna',
            $idPengguna
        )
            ->selectRaw('COUNT(*) as total_pendaftaran')
            ->selectRaw(
                "SUM(CASE WHEN status_pendaftaran = 'menunggu' THEN 1 ELSE 0 END) as total_menunggu"
            )
            ->selectRaw(
                "SUM(CASE WHEN status_pendaftaran = 'diterima' THEN 1 ELSE 0 END) as total_diterima"
            )
            ->selectRaw(
                "SUM(CASE WHEN status_pendaftaran = 'ditolak' THEN 1 ELSE 0 END) as total_ditolak"
            )
            ->selectRaw(
                "SUM(CASE WHEN status_pendaftaran = 'dibatalkan' THEN 1 ELSE 0 END) as total_dibatalkan"
            )
            ->first();

        $totalPendaftaran = (int) $statistik->total_pendaftaran;
        $totalMenunggu = (int) $statistik->total_menunggu;
        $totalDiterima = (int) $statistik->total_diterima;
        $totalDitolak = (int) $statistik->total_ditolak;
        $totalDibatalkan = (int) $statistik->total_dibatalkan;

        return view('user.PendaftaranProgram.riwayat', compact(
            'pengguna',
            'riwayatPendaftaran',
            'totalPendaftaran',
            'totalMenunggu',
            'totalDiterima',
            'totalDitolak',
            'totalDibatalkan'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | 6. MEMBATALKAN PENDAFTARAN PENGGUNA
    |--------------------------------------------------------------------------
    */

    public function batalkan($id_pendaftaran)
    {
        $pengguna = $this->getPengguna();

        if (!$pengguna) {
            return $this->redirectLogin();
        }

        $berhasil = DB::transaction(function () use (
            $id_pendaftaran,
            $pengguna
        ) {
            // Mengambil pendaftaran milik pengguna yang sedang login.
            $pendaftaran = PendaftaranProgram::where(
                'id_pendaftaran',
                $id_pendaftaran
            )
                ->where('id_pengguna', $pengguna->id_pengguna)
                ->lockForUpdate()
                ->firstOrFail();

            // Hanya pendaftaran berstatus menunggu yang dapat dibatalkan.
            if ($pendaftaran->status_pendaftaran !== 'menunggu') {
                return false;
            }

            $pendaftaran->status_pendaftaran = 'dibatalkan';
            $pendaftaran->save();

            return true;
        });

        if (!$berhasil) {
            return redirect()
                ->route('pengguna.program.riwayat')
                ->with(
                    'error',
                    'Pendaftaran tidak dapat dibatalkan karena sudah diproses.'
                );
        }

        return redirect()
            ->route('pengguna.program.riwayat')
            ->with('success', 'Pendaftaran berhasil dibatalkan.');
    }
}