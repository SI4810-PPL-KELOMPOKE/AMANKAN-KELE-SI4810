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
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use Carbon\Carbon;

class PendaftaranProgramController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | MENDAPATKAN PENGGUNA YANG SEDANG LOGIN
    |--------------------------------------------------------------------------
    */

    private function getPengguna()
    {
        // Mengambil pengguna melalui autentikasi Laravel.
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

        // Mendukung pengguna simulasi yang digunakan proyek AMANKAN.
        if (session()->has('pengguna_simulasi')) {

            $simulasi = session('pengguna_simulasi');

            $query = Pengguna::query();

            if (!empty($simulasi['id_pengguna'])) {
                $query->where(
                    'id_pengguna',
                    $simulasi['id_pengguna']
                );
            } elseif (!empty($simulasi['email'])) {
                $query->where(
                    'email',
                    $simulasi['email']
                );
            } else {
                return null;
            }

            return $query->first();
        }

        return null;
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

        // Memberikan nilai default untuk kolom tambahan.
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

        // Menentukan URL gambar program.
        $gambar = $program->gambar_program
            ?: $program->gambar;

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
    | 1. OVERVIEW PROGRAM PEMBERDAYAAN
    |--------------------------------------------------------------------------
    */
    public function index(Request $request)
    {
        $pengguna = $this->getPengguna();

        if (!$pengguna) {
            return redirect()->route('login')
                ->with('error', 'Silakan login terlebih dahulu.');
        }

        $idPengguna = $pengguna->id_pengguna;

        /*
        |--------------------------------------------------------------------------
        | KATALOG PROGRAM
        |--------------------------------------------------------------------------
        */

        $query = DB::table('program_pemberdayaan')
            ->select('program_pemberdayaan.*');

        // Menghitung peserta yang menunggu verifikasi dan sudah diterima.
        $query->selectSub(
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

        // Filter pencarian nama program.
        if ($request->filled('q')) {
            $query->where(
                'nama_program',
                'like',
                '%' . $request->q . '%'
            );
        }

        // Filter kategori program.
        if ($request->filled('kategori')) {
            $query->where(
                'jenis_program',
                $request->kategori
            );
        }

        // Filter metode program.
        if ($request->filled('metode')) {
            $query->where(
                'metode_program',
                $request->metode
            );
        }

        // Mengambil seluruh program untuk katalog.
        $programs = $query
            ->orderBy('tanggal_mulai', 'desc')
            ->get()
            ->map(function ($program) {
                return $this->prepareProgram($program);
            });

        // Menghitung peserta yang menunggu verifikasi dan sudah diterima.
        $query->selectSub(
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

        /*
        |--------------------------------------------------------------------------
        | KATEGORI PROGRAM
        |--------------------------------------------------------------------------
        */

        if (Schema::hasColumn(
            'program_pemberdayaan',
            'jenis_program'
        )) {
            $categories = DB::table('program_pemberdayaan')
                ->whereNotNull('jenis_program')
                ->distinct()
                ->orderBy('jenis_program')
                ->pluck('jenis_program');
        } else {
            $categories = collect();
        }


        /*
        |--------------------------------------------------------------------------
        | PENDAFTARAN MILIK PENGGUNA
        |--------------------------------------------------------------------------
        */

        $pendaftaranSaya = PendaftaranProgram::with('program')
            ->where('id_pengguna', $idPengguna)
            ->orderByDesc('tanggal_daftar')
            ->get();


        /*
        |--------------------------------------------------------------------------
        | STATISTIK PENDAFTARAN
        |--------------------------------------------------------------------------
        */

        $statDiterima = PendaftaranProgram::where(
            'id_pengguna',
            $idPengguna
        )
            ->where('status_pendaftaran', 'diterima')
            ->count();

        $statMenunggu = PendaftaranProgram::where(
            'id_pengguna',
            $idPengguna
        )
            ->where('status_pendaftaran', 'menunggu')
            ->count();

        $statProgramDiikuti = $statDiterima + $statMenunggu;


        /*
        |--------------------------------------------------------------------------
        | KIRIM DATA KE HALAMAN OVERVIEW
        |--------------------------------------------------------------------------
        */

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
            return redirect()->route('login')
                ->with('error', 'Silakan login terlebih dahulu.');
        }

        // Mengambil program berdasarkan ID.
        $program = DB::table('program_pemberdayaan')
            ->where('id_program', $id_program)
            ->first();

        if (!$program) {
            return redirect()
                ->route('pengguna.program.index')
                ->with('error', 'Program tidak ditemukan.');
        }

        $program = $this->prepareProgram($program);

        // Memeriksa status program.
        if (
            isset($program->status_program) &&
            !in_array($program->status_program, [
                'akan_datang',
                'berlangsung',
            ])
        ) {
            return redirect()
                ->route('pengguna.program.index')
                ->with('error', 'Program tidak tersedia untuk pendaftaran.');
        }

        // Memeriksa jadwal program.
        if (
            Carbon::parse($program->tanggal_selesai)
                ->lt(Carbon::today())
        ) {
            return redirect()
                ->route('pengguna.program.index')
                ->with('error', 'Program sudah selesai.');
        }

        // Memeriksa pendaftaran yang masih aktif atau sudah diproses.
        $sudahMendaftar = PendaftaranProgram::where(
            'id_program',
            $id_program
        )
            ->where('id_pengguna', $pengguna->id_pengguna)
            ->where('status_pendaftaran', '!=', 'dibatalkan')
            ->exists();

        if ($sudahMendaftar) {
            return redirect()
                ->route('pengguna.program.index')
                ->with('error', 'Kamu sudah terdaftar pada program ini.');
        }

        // Memeriksa kapasitas.
        $jumlahPeserta = PendaftaranProgram::where(
            'id_program',
            $id_program
        )
            ->whereIn('status_pendaftaran', [
                'menunggu',
                'diterima',
            ])
            ->count();

        if ($jumlahPeserta >= $program->kapasitas) {
            return redirect()
                ->route('pengguna.program.index')
                ->with('error', 'Kuota program sudah penuh.');
        }

        // Memeriksa tenggat pendaftaran jika kolom tersedia.
        if (
            !empty($program->tenggat_pendaftaran) &&
            Carbon::parse($program->tenggat_pendaftaran)
                ->lt(Carbon::today())
        ) {
            return redirect()
                ->route('pengguna.program.index')
                ->with('error', 'Pendaftaran program sudah ditutup.');
        }

        return view('user.PendaftaranProgram.pendaftaran', compact(
            'pengguna',
            'program'
        ));
    }


    /*
    |--------------------------------------------------------------------------
    | 3. MENYIMPAN PENDAFTARAN PROGRAM
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
    {
        $pengguna = $this->getPengguna();

        if (!$pengguna) {
            return redirect()->route('login')
                ->with('error', 'Silakan login terlebih dahulu.');
        }

        /*
        |--------------------------------------------------------------------------
        | VALIDASI INPUT
        |--------------------------------------------------------------------------
        */

        $validator = Validator::make(
            $request->all(),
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

        $validator->validate();


        /*
        |--------------------------------------------------------------------------
        | MEMASTIKAN KOLOM FORMULIR TERSEDIA
        |--------------------------------------------------------------------------
        */

        $requiredColumns = [
            'alias_peserta',
            'wilayah_domisili',
            'motivasi',
            'persetujuan_aturan',
        ];

        foreach ($requiredColumns as $column) {

            if (!Schema::hasColumn(
                'pendaftaran_program',
                $column
            )) {

                throw ValidationException::withMessages([
                    'database' =>
                        "Kolom {$column} belum tersedia pada tabel pendaftaran_program. Jalankan migration terlebih dahulu.",
                ]);

            }
        }


        /*
        |--------------------------------------------------------------------------
        | TRANSAKSI PENDAFTARAN
        |--------------------------------------------------------------------------
        */

        try {

            DB::transaction(function () use (
                $request,
                $pengguna
            ) {

                $idProgram = $request->id_program;

                // Mengunci data program agar kuota tidak terlampaui.
                $program = DB::table('program_pemberdayaan')
                    ->where('id_program', $idProgram)
                    ->lockForUpdate()
                    ->first();

                if (!$program) {
                    throw ValidationException::withMessages([
                        'id_program' => 'Program tidak ditemukan.',
                    ]);
                }

                // Memastikan program masih dapat didaftarkan.
                if (
                    isset($program->status_program) &&
                    !in_array($program->status_program, [
                        'akan_datang',
                        'berlangsung',
                    ])
                ) {
                    throw ValidationException::withMessages([
                        'id_program' => 'Program tidak sedang dibuka.',
                    ]);
                }

                // Memastikan jadwal belum berakhir.
                if (
                    Carbon::parse($program->tanggal_selesai)
                        ->lt(Carbon::today())
                ) {
                    throw ValidationException::withMessages([
                        'id_program' => 'Program sudah selesai.',
                    ]);
                }

                // Memastikan tenggat belum berakhir.
                if (
                    Schema::hasColumn(
                        'program_pemberdayaan',
                        'tenggat_pendaftaran'
                    ) &&
                    !empty($program->tenggat_pendaftaran) &&
                    Carbon::parse($program->tenggat_pendaftaran)
                        ->lt(Carbon::today())
                ) {
                    throw ValidationException::withMessages([
                        'id_program' => 'Pendaftaran program sudah ditutup.',
                    ]);
                }


                // Memeriksa pendaftaran yang masih aktif atau sudah diproses.
                $sudahMendaftar = DB::table('pendaftaran_program')
                    ->where('id_program', $idProgram)
                    ->where('id_pengguna', $pengguna->id_pengguna)
                    ->where('status_pendaftaran', '!=', 'dibatalkan')
                    ->exists();

                if ($sudahMendaftar) {
                    throw ValidationException::withMessages([
                        'id_program' => 'Kamu masih memiliki pendaftaran aktif pada program ini.',
                    ]);
                }

                // Menghitung peserta yang menunggu verifikasi dan sudah diterima.
                $jumlahPeserta = DB::table('pendaftaran_program')
                    ->where('id_program', $idProgram)
                    ->whereIn('status_pendaftaran', [
                        'menunggu',
                        'diterima',
                    ])
                    ->count();

                // Memastikan kuota masih tersedia.
                if ($jumlahPeserta >= (int) $program->kapasitas) {
                    throw ValidationException::withMessages([
                        'id_program' => 'Maaf, kuota program sudah penuh.',
                    ]);
                }


                /*
                |--------------------------------------------------------------------------
                | MENYIAPKAN DATA PENDAFTARAN
                |--------------------------------------------------------------------------
                */

                $dataPendaftaran = [

                    'id_program' => $idProgram,

                    'id_pengguna' => $pengguna->id_pengguna,

                    'tanggal_daftar' => now(),

                    'status_pendaftaran' => 'menunggu',

                    'status_kehadiran' => 'belum',

                    'alias_peserta' => $request->alias_peserta,

                    'wilayah_domisili' => $request->wilayah_domisili,

                    'motivasi' => $request->motivasi,

                    'persetujuan_aturan' => 1,

                ];


                // Hanya menyimpan kolom yang benar-benar tersedia.
                $dataPendaftaran = array_filter(
                    $dataPendaftaran,
                    function ($value, $column) {

                        return Schema::hasColumn(
                            'pendaftaran_program',
                            $column
                        );

                    },
                    ARRAY_FILTER_USE_BOTH
                );


                // Jika tabel menggunakan timestamps.
                if (Schema::hasColumn(
                    'pendaftaran_program',
                    'created_at'
                )) {
                    $dataPendaftaran['created_at'] = now();
                }

                if (Schema::hasColumn(
                    'pendaftaran_program',
                    'updated_at'
                )) {
                    $dataPendaftaran['updated_at'] = now();
                }


                // Menyimpan data ke database.
                DB::table('pendaftaran_program')->insert(
                    $dataPendaftaran
                );

            }, 3);


            /*
            |--------------------------------------------------------------------------
            | BERHASIL
            |--------------------------------------------------------------------------
            */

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
    | 4. RIWAYAT PENDAFTARAN PENGGUNA
    |--------------------------------------------------------------------------
    */

    public function riwayat()
    {
        $pengguna = $this->getPengguna();

        if (!$pengguna) {
            return redirect()->route('login')
                ->with('error', 'Silakan login terlebih dahulu.');
        }

        // Mengambil seluruh riwayat pendaftaran milik pengguna.
        $riwayatPendaftaran = PendaftaranProgram::with('program')
            ->where('id_pengguna', $pengguna->id_pengguna)
            ->orderByDesc('tanggal_daftar')
            ->paginate(10);

        // Menghitung statistik berdasarkan status pendaftaran.
        $totalPendaftaran = PendaftaranProgram::where(
            'id_pengguna',
            $pengguna->id_pengguna
        )->count();

        $totalMenunggu = PendaftaranProgram::where(
            'id_pengguna',
            $pengguna->id_pengguna
        )->where('status_pendaftaran', 'menunggu')->count();

        $totalDiterima = PendaftaranProgram::where(
            'id_pengguna',
            $pengguna->id_pengguna
        )->where('status_pendaftaran', 'diterima')->count();

        $totalDitolak = PendaftaranProgram::where(
            'id_pengguna',
            $pengguna->id_pengguna
        )->where('status_pendaftaran', 'ditolak')->count();

        $totalDibatalkan = PendaftaranProgram::where(
            'id_pengguna',
            $pengguna->id_pengguna
        )->where('status_pendaftaran', 'dibatalkan')->count();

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
| 5. MEMBATALKAN PENDAFTARAN PENGGUNA
|--------------------------------------------------------------------------
*/

public function batalkan($id_pendaftaran)
{
    $pengguna = $this->getPengguna();

    if (!$pengguna) {
        return redirect()->route('login')
            ->with('error', 'Silakan login terlebih dahulu.');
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

        // Mengubah status tanpa menghapus data pendaftaran.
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
