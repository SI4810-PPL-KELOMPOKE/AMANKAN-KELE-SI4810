<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Services\KatalogProgramService;
use App\Services\PendaftaranProgramService;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;

class PendaftaranProgramController extends Controller
{
    private const ROUTE_INDEX = 'pengguna.program.index';
    private const ROUTE_RIWAYAT = 'pengguna.program.riwayat';
    private const KODE_DUPLIKAT = '23000';

    public function __construct(
        private readonly KatalogProgramService $katalog,
        private readonly PendaftaranProgramService $pendaftaran,
    ) {
    }

    /*
    |--------------------------------------------------------------------------
    | 1. OVERVIEW PROGRAM PEMBERDAYAAN
    |--------------------------------------------------------------------------
    */

    public function index(Request $request)
    {
        $pengguna = $this->pendaftaran->penggunaAktif();

        if (!$pengguna) {
            return $this->redirectLogin();
        }

        return view('user.PendaftaranProgram.index', [
            'pengguna'   => $pengguna,
            'programs'   => $this->katalog->daftar($request),
            'categories' => $this->katalog->kategori(),
        ] + $this->pendaftaran->ringkasanPendaftaran($pengguna->id_pengguna));
    }

    /*
    |--------------------------------------------------------------------------
    | 2. FORMULIR PENDAFTARAN
    |--------------------------------------------------------------------------
    */

    public function create($id_program)
    {
        $pengguna = $this->pendaftaran->penggunaAktif();

        if (!$pengguna) {
            return $this->redirectLogin();
        }

        $program = $this->katalog->cari($id_program);
        $alasan = $this->pendaftaran->alasanDitolak($program, $pengguna->id_pengguna);

        if ($alasan) {
            return $this->keIndex('error', $alasan);
        }

        return view('user.PendaftaranProgram.pendaftaran', compact('pengguna', 'program'));
    }

    /*
    |--------------------------------------------------------------------------
    | 3. MENYIMPAN PENDAFTARAN
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
    {
        $pengguna = $this->pendaftaran->penggunaAktif();

        if (!$pengguna) {
            return $this->redirectLogin();
        }

        $data = $this->validasiPendaftaran($request);
        $this->pendaftaran->pastikanKolomTersedia();

        try {
            $this->pendaftaran->simpan($data, $pengguna);
        } catch (QueryException $e) {
            if ((string) $e->getCode() !== self::KODE_DUPLIKAT) {
                throw $e;
            }

            return redirect()->back()->withInput()->with(
                'error',
                'Kamu sudah terdaftar pada program ini.'
            );
        }

        return $this->keIndex(
            'success',
            'Pendaftaran program berhasil dikirim. Silakan menunggu verifikasi admin.'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | 4. RIWAYAT PENDAFTARAN
    |--------------------------------------------------------------------------
    */

    public function riwayat()
    {
        $pengguna = $this->pendaftaran->penggunaAktif();

        if (!$pengguna) {
            return $this->redirectLogin();
        }

        return view('user.PendaftaranProgram.riwayat', [
            'pengguna' => $pengguna,
        ] + $this->pendaftaran->riwayat($pengguna->id_pengguna));
    }

    /*
    |--------------------------------------------------------------------------
    | 5. MEMBATALKAN PENDAFTARAN
    |--------------------------------------------------------------------------
    */

    public function batalkan($id_pendaftaran)
    {
        $pengguna = $this->pendaftaran->penggunaAktif();

        if (!$pengguna) {
            return $this->redirectLogin();
        }

        $berhasil = $this->pendaftaran->batalkan($id_pendaftaran, $pengguna);

        $jenis = $berhasil ? 'success' : 'error';
        $pesan = $berhasil
            ? 'Pendaftaran berhasil dibatalkan.'
            : 'Pendaftaran tidak dapat dibatalkan karena sudah diproses.';

        return redirect()->route(self::ROUTE_RIWAYAT)->with($jenis, $pesan);
    }

    /*
    |--------------------------------------------------------------------------
    | PEMBANTU
    |--------------------------------------------------------------------------
    */

    private function validasiPendaftaran(Request $request): array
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

    private function redirectLogin()
    {
        return redirect()
            ->route('login')
            ->with('error', 'Silakan login terlebih dahulu.');
    }

    private function keIndex(string $jenis, string $pesan)
    {
        return redirect()->route(self::ROUTE_INDEX)->with($jenis, $pesan);
    }
}