<?php

namespace App\Services;

use App\Models\PendaftaranProgram;
use App\Models\Pengguna;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\ValidationException;

class PendaftaranProgramService
{
    private const STATUS_BISA_DIDAFTAR = ['akan_datang', 'berlangsung'];
    private const STATUS_MENGISI_KUOTA = ['menunggu', 'diterima'];

    private const KOLOM_WAJIB = [
        'alias_peserta',
        'wilayah_domisili',
        'motivasi',
        'persetujuan_aturan',
    ];

    // ------------------------------------------------------------------
    // Pengguna yang sedang aktif
    // ------------------------------------------------------------------

    public function penggunaAktif(): ?Pengguna
    {
        return $this->penggunaDariLogin() ?? $this->penggunaSimulasi();
    }

    private function penggunaDariLogin(): ?Pengguna
    {
        $user = Auth::guard('web')->user();

        if (!$user) {
            return null;
        }

        $id = $user->id_pengguna ?? $user->getAuthIdentifier();

        return Pengguna::where('id_pengguna', $id)->first();
    }

    private function penggunaSimulasi(): ?Pengguna
    {
        $simulasi = session('pengguna_simulasi');

        if (!is_array($simulasi)) {
            return null;
        }

        if (!empty($simulasi['id_pengguna'])) {
            return Pengguna::where('id_pengguna', $simulasi['id_pengguna'])->first();
        }

        if (!empty($simulasi['email'])) {
            return Pengguna::where('email', $simulasi['email'])->first();
        }

        return null;
    }

    // ------------------------------------------------------------------
    // Kelayakan pendaftaran
    // ------------------------------------------------------------------

    /** Alasan pendaftaran ditolak, atau null bila program boleh didaftar. */
    public function alasanDitolak(?object $program, $idPengguna): ?string
    {
        if (!$program) {
            return 'Program tidak ditemukan.';
        }

        return $this->alasanTidakDibuka($program)
            ?? $this->alasanSudahTerdaftar($program, $idPengguna)
            ?? $this->alasanKuotaPenuh($program);
    }

    private function alasanTidakDibuka(object $program): ?string
    {
        if (isset($program->status_program)
            && !in_array($program->status_program, self::STATUS_BISA_DIDAFTAR)) {
            return 'Program tidak tersedia untuk pendaftaran.';
        }

        $hariIni = Carbon::today();

        if (Carbon::parse($program->tanggal_selesai)->lt($hariIni)) {
            return 'Program sudah selesai.';
        }

        $tenggat = $program->tenggat_pendaftaran ?? null;

        if (!empty($tenggat) && Carbon::parse($tenggat)->lt($hariIni)) {
            return 'Pendaftaran program sudah ditutup.';
        }

        return null;
    }

    private function alasanSudahTerdaftar(object $program, $idPengguna): ?string
    {
        $query = DB::table('pendaftaran_program');
        $query->where('id_program', $program->id_program);
        $query->where('id_pengguna', $idPengguna);
        $query->where('status_pendaftaran', '!=', 'dibatalkan');

        return $query->exists() ? 'Kamu sudah terdaftar pada program ini.' : null;
    }

    private function alasanKuotaPenuh(object $program): ?string
    {
        $query = DB::table('pendaftaran_program');
        $query->where('id_program', $program->id_program);
        $query->whereIn('status_pendaftaran', self::STATUS_MENGISI_KUOTA);

        return $query->count() >= (int) $program->kapasitas
            ? 'Kuota program sudah penuh.'
            : null;
    }

    // ------------------------------------------------------------------
    // Menyimpan pendaftaran
    // ------------------------------------------------------------------

    public function pastikanKolomTersedia(): void
    {
        $kolomAda = Schema::getColumnListing('pendaftaran_program');
        $hilang = array_diff(self::KOLOM_WAJIB, $kolomAda);

        if ($hilang) {
            throw ValidationException::withMessages([
                'database' => 'Kolom ' . reset($hilang) .
                    ' belum tersedia pada tabel pendaftaran_program. Jalankan migration terlebih dahulu.',
            ]);
        }
    }

    /**
     * Simpan pendaftaran. Program dikunci selama transaksi agar kuota
     * tidak terlampaui oleh pendaftar yang masuk bersamaan.
     */
    public function simpan(array $data, Pengguna $pengguna): void
    {
        DB::transaction(function () use ($data, $pengguna) {
            $program = DB::table('program_pemberdayaan')
                ->where('id_program', $data['id_program'])
                ->lockForUpdate()
                ->first();

            $alasan = $this->alasanDitolak($program, $pengguna->id_pengguna);

            if ($alasan) {
                throw ValidationException::withMessages(['id_program' => $alasan]);
            }

            DB::table('pendaftaran_program')->insert(
                $this->dataPendaftaran($data, $pengguna)
            );
        }, 3);
    }

    private function dataPendaftaran(array $data, Pengguna $pengguna): array
    {
        $sekarang = now();

        $baris = [
            'id_program'         => $data['id_program'],
            'id_pengguna'        => $pengguna->id_pengguna,
            'tanggal_daftar'     => $sekarang,
            'status_pendaftaran' => 'menunggu',
            'status_kehadiran'   => 'belum',
            'alias_peserta'      => $data['alias_peserta'],
            'wilayah_domisili'   => $data['wilayah_domisili'],
            'motivasi'           => $data['motivasi'],
            'persetujuan_aturan' => 1,
            'created_at'         => $sekarang,
            'updated_at'         => $sekarang,
        ];

        $kolomAda = array_flip(Schema::getColumnListing('pendaftaran_program'));

        return array_intersect_key($baris, $kolomAda);
    }

    // ------------------------------------------------------------------
    // Pendaftaran milik pengguna: ringkasan, riwayat, pembatalan
    // ------------------------------------------------------------------

    /** Data untuk halaman overview program. */
    public function ringkasanPendaftaran($idPengguna): array
    {
        $pendaftaranSaya = $this->queryPendaftaran($idPengguna)->get();

        $diterima = $pendaftaranSaya->where('status_pendaftaran', 'diterima')->count();
        $menunggu = $pendaftaranSaya->where('status_pendaftaran', 'menunggu')->count();

        return [
            'pendaftaranSaya'    => $pendaftaranSaya,
            'statProgramDiikuti' => $diterima + $menunggu,
            'statDiterima'       => $diterima,
            'statMenunggu'       => $menunggu,
        ];
    }

    /** Data untuk halaman riwayat pendaftaran. */
    public function riwayat($idPengguna): array
    {
        return [
            'riwayatPendaftaran' => $this->queryPendaftaran($idPengguna)->paginate(10),
        ] + $this->statistik($idPengguna);
    }

    /** Batalkan pendaftaran yang masih menunggu. Mengembalikan false bila sudah diproses. */
    public function batalkan($idPendaftaran, Pengguna $pengguna): bool
    {
        return DB::transaction(function () use ($idPendaftaran, $pengguna) {
            $query = PendaftaranProgram::where('id_pendaftaran', $idPendaftaran);
            $query->where('id_pengguna', $pengguna->id_pengguna);
            $query->lockForUpdate();

            $pendaftaran = $query->firstOrFail();

            if ($pendaftaran->status_pendaftaran !== 'menunggu') {
                return false;
            }

            $pendaftaran->status_pendaftaran = 'dibatalkan';
            $pendaftaran->save();

            return true;
        });
    }

    private function queryPendaftaran($idPengguna): Builder
    {
        $query = PendaftaranProgram::with('program');
        $query->where('id_pengguna', $idPengguna);
        $query->orderByDesc('tanggal_daftar');

        return $query;
    }

    private function statistik($idPengguna): array
    {
        $query = PendaftaranProgram::where('id_pengguna', $idPengguna);
        $query->selectRaw('status_pendaftaran, COUNT(*) as jumlah');
        $query->groupBy('status_pendaftaran');

        $jumlah = $query->pluck('jumlah', 'status_pendaftaran');

        return [
            'totalPendaftaran' => (int) $jumlah->sum(),
            'totalMenunggu'    => (int) $jumlah->get('menunggu', 0),
            'totalDiterima'    => (int) $jumlah->get('diterima', 0),
            'totalDitolak'     => (int) $jumlah->get('ditolak', 0),
            'totalDibatalkan'  => (int) $jumlah->get('dibatalkan', 0),
        ];
    }
}