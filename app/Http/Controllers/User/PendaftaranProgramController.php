<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Pengguna;
use App\Models\PendaftaranProgram;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\ValidationException;
use Illuminate\Database\QueryException;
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
        $user = Auth::guard('web')->user();

        if ($user) {
            $id = $user->id_pengguna ?? $user->getAuthIdentifier();
            $pengguna = Pengguna::where('id_pengguna', $id)->first();

            if ($pengguna) {
                return $pengguna;
            }
        }

        $simulasi = session('pengguna_simulasi');

        if (!is_array($simulasi)) {
            return null;
        }

        $query = Pengguna::query();

        if (!empty($simulasi['id_pengguna'])) {
            $query->where('id_pengguna', $simulasi['id_pengguna']);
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

        foreach ([
            'jenis_program', 'metode_program', 'fasilitator',
            'waktu_mulai', 'waktu_selesai', 'tenggat_pendaftaran',
            'syarat_peserta', 'gambar', 'gambar_program',
            'lokasi_program', 'link_webinar',
        ] as $field) {
            $program->{$field} = $program->{$field} ?? null;
        }

        $gambar = $program->gambar_program ?: $program->gambar;

        $program->gambar_url = $gambar
            ? (filter_var($gambar, FILTER_VALIDATE_URL)
                ? $gambar
                : asset('storage/' . ltrim($gambar, '/')))
            : null;

        return $program;
    }

    /*
    |--------------------------------------------------------------------------
    | KELAYAKAN PENDAFTARAN
    |--------------------------------------------------------------------------
    */

    private function getRegistrationError($program, $idProgram, $idPengguna)
    {
        if (!$program) {
            return 'Program tidak ditemukan.';
        }

        $tanggalSelesai = Carbon::parse($program->tanggal_selesai);
        $tenggat = !empty($program->tenggat_pendaftaran)
            ? Carbon::parse($program->tenggat_pendaftaran)
            : null;

        if (
            (isset($program->status_program) &&
                !in_array($program->status_program, ['akan_datang', 'berlangsung'])) ||
            $tanggalSelesai->lt(Carbon::today()) ||
            ($tenggat && $tenggat->lt(Carbon::today()))
        ) {
            if (
                isset($program->status_program) &&
                !in_array($program->status_program, ['akan_datang', 'berlangsung'])
            ) {
                return 'Program tidak tersedia untuk pendaftaran.';
            }

            return $tanggalSelesai->lt(Carbon::today())
                ? 'Program sudah selesai.'
                : 'Pendaftaran program sudah ditutup.';
        }

        $pendaftaranAktif = DB::table('pendaftaran_program')
            ->where('id_program', $idProgram)
            ->where('id_pengguna', $idPengguna)
            ->where('status_pendaftaran', '!=', 'dibatalkan')
            ->exists();

        if ($pendaftaranAktif) {
            return 'Kamu sudah terdaftar pada program ini.';
        }

        $jumlahPeserta = DB::table('pendaftaran_program')
            ->where('id_program', $idProgram)
            ->whereIn('status_pendaftaran', ['menunggu', 'diterima'])
            ->count();

        return $jumlahPeserta >= (int) $program->kapasitas
            ? 'Kuota program sudah penuh.'
            : null;
    }

    private function validateRegistrationColumns()
    {
        $required = [
            'alias_peserta',
            'wilayah_domisili',
            'motivasi',
            'persetujuan_aturan',
        ];

        $columns = array_flip(
            Schema::getColumnListing('pendaftaran_program')
        );

        $missing = array_diff($required, array_keys($columns));

        if ($missing) {
            throw ValidationException::withMessages([
                'database' => 'Kolom ' . reset($missing) .
                    ' belum tersedia pada tabel pendaftaran_program. Jalankan migration terlebih dahulu.',
            ]);
        }
    }

    /*
    |--------------------------------------------------------------------------
    | DATA PENDAFTARAN
    |--------------------------------------------------------------------------
    */

    private function getRegistrationData(Request $request, $pengguna)
    {
        $now = now();

        $data = [
            'id_program' => $request->id_program,
            'id_pengguna' => $pengguna->id_pengguna,
            'tanggal_daftar' => $now,
            'status_pendaftaran' => 'menunggu',
            'status_kehadiran' => 'belum',
            'alias_peserta' => $request->alias_peserta,
            'wilayah_domisili' => $request->wilayah_domisili,
            'motivasi' => $request->motivasi,
            'persetujuan_aturan' => 1,
            'created_at' => $now,
            'updated_at' => $now,
        ];

        return array_intersect_key(
            $data,
            array_flip(Schema::getColumnListing('pendaftaran_program'))
        );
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

        $programs = $this->getProgramCatalog($request);
        $categories = $this->getProgramCategories();

        $pendaftaranSaya = PendaftaranProgram::with('program')
            ->where('id_pengguna', $pengguna->id_pengguna)
            ->orderByDesc('tanggal_daftar')
            ->get();

        $statDiterima = $pendaftaranSaya
            ->where('status_pendaftaran', 'diterima')->count();

        $statMenunggu = $pendaftaranSaya
            ->where('status_pendaftaran', 'menunggu')->count();

        return view('user.PendaftaranProgram.index', [
            'pengguna' => $pengguna,
            'programs' => $programs,
            'categories' => $categories,
            'pendaftaranSaya' => $pendaftaranSaya,
            'statProgramDiikuti' => $statDiterima + $statMenunggu,
            'statDiterima' => $statDiterima,
            'statMenunggu' => $statMenunggu,
        ]);
    }

    private function getProgramCatalog(Request $request)
    {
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

        $filters = [
            'q' => 'nama_program',
            'kategori' => 'jenis_program',
            'metode' => 'metode_program',
        ];

        foreach ($filters as $input => $column) {
            if ($request->filled($input)) {
                $query->where(
                    $column,
                    $input === 'q' ? 'like' : '=',
                    $input === 'q'
                        ? '%' . $request->input($input) . '%'
                        : $request->input($input)
                );
            }
        }

        return $query->orderBy('tanggal_mulai', 'desc')
            ->get()
            ->map(fn ($program) => $this->prepareProgram($program));
    }

    private function getProgramCategories()
    {
        return Schema::hasColumn('program_pemberdayaan', 'jenis_program')
            ? DB::table('program_pemberdayaan')
                ->whereNotNull('jenis_program')
                ->distinct()
                ->orderBy('jenis_program')
                ->pluck('jenis_program')
            : collect();
    }

    /*
    |--------------------------------------------------------------------------
    | 2. FORMULIR PENDAFTARAN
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

        return $error
            ? redirect()->route('pengguna.program.index')->with('error', $error)
            : view(
                'user.PendaftaranProgram.pendaftaran',
                compact('pengguna', 'program')
            );
    }

    /*
    |--------------------------------------------------------------------------
    | 3. VALIDASI FORMULIR
    |--------------------------------------------------------------------------
    */

    private function validateRegistrationRequest(Request $request)
    {
        return $request->validate([
            'id_program' => [
                'required', 'integer',
                'exists:program_pemberdayaan,id_program',
            ],
            'alias_peserta' => ['required', 'string', 'max:100'],
            'wilayah_domisili' => ['required', 'string', 'max:150'],
            'motivasi' => ['required', 'string', 'max:1000'],
            'persetujuan_aturan' => ['required', 'accepted'],
        ], [
            'id_program.required' => 'Program harus dipilih.',
            'alias_peserta.required' => 'Nama peserta wajib diisi.',
            'alias_peserta.max' => 'Nama peserta maksimal 100 karakter.',
            'wilayah_domisili.required' => 'Wilayah domisili wajib diisi.',
            'motivasi.required' => 'Motivasi mengikuti program wajib diisi.',
            'motivasi.max' => 'Motivasi maksimal 1000 karakter.',
            'persetujuan_aturan.accepted' =>
                'Kamu harus menyetujui ketentuan program.',
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | 4. MENYIMPAN PENDAFTARAN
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
            $this->saveRegistration($request, $pengguna);
        } catch (ValidationException $e) {
            throw $e;
        } catch (QueryException $e) {
            if ($e->getCode() != 23000) {
                throw $e;
            }

            return redirect()->back()->withInput()->with(
                'error',
                'Kamu sudah terdaftar pada program ini.'
            );
        }

        return redirect()
            ->route('pengguna.program.index')
            ->with(
                'success',
                'Pendaftaran program berhasil dikirim. Silakan menunggu verifikasi admin.'
            );
    }

    private function saveRegistration(Request $request, $pengguna)
    {
        DB::transaction(function () use ($request, $pengguna) {
            $idProgram = $request->id_program;

            $program = DB::table('program_pemberdayaan')
                ->where('id_program', $idProgram)
                ->lockForUpdate()
                ->first();

            $error = $this->getRegistrationError(
                $program,
                $idProgram,
                $pengguna->id_pengguna
            );

            if ($error) {
                throw ValidationException::withMessages([
                    'id_program' => $error,
                ]);
            }

            DB::table('pendaftaran_program')->insert(
                $this->getRegistrationData($request, $pengguna)
            );
        }, 3);
    }

    /*
    |--------------------------------------------------------------------------
    | 5. RIWAYAT PENDAFTARAN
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

        $statistik = PendaftaranProgram::where('id_pengguna', $idPengguna)
            ->selectRaw("
                COUNT(*) as total_pendaftaran,
                SUM(CASE WHEN status_pendaftaran = 'menunggu' THEN 1 ELSE 0 END) as total_menunggu,
                SUM(CASE WHEN status_pendaftaran = 'diterima' THEN 1 ELSE 0 END) as total_diterima,
                SUM(CASE WHEN status_pendaftaran = 'ditolak' THEN 1 ELSE 0 END) as total_ditolak,
                SUM(CASE WHEN status_pendaftaran = 'dibatalkan' THEN 1 ELSE 0 END) as total_dibatalkan
            ")
            ->first();

        return view('user.PendaftaranProgram.riwayat', [
            'pengguna' => $pengguna,
            'riwayatPendaftaran' => $riwayatPendaftaran,
            'totalPendaftaran' => (int) $statistik->total_pendaftaran,
            'totalMenunggu' => (int) $statistik->total_menunggu,
            'totalDiterima' => (int) $statistik->total_diterima,
            'totalDitolak' => (int) $statistik->total_ditolak,
            'totalDibatalkan' => (int) $statistik->total_dibatalkan,
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | 6. MEMBATALKAN PENDAFTARAN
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
            $pendaftaran = PendaftaranProgram::where(
                'id_pendaftaran',
                $id_pendaftaran
            )
                ->where('id_pengguna', $pengguna->id_pengguna)
                ->lockForUpdate()
                ->firstOrFail();

            if ($pendaftaran->status_pendaftaran !== 'menunggu') {
                return false;
            }

            $pendaftaran->status_pendaftaran = 'dibatalkan';
            $pendaftaran->save();

            return true;
        });

        return redirect()
            ->route('pengguna.program.riwayat')
            ->with(
                $berhasil ? 'success' : 'error',
                $berhasil
                    ? 'Pendaftaran berhasil dibatalkan.'
                    : 'Pendaftaran tidak dapat dibatalkan karena sudah diproses.'
            );
    }
}
