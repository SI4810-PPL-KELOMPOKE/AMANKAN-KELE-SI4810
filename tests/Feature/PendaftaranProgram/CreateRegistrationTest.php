<?php

namespace Tests\Feature\PendaftaranProgram;

use Tests\TestCase;
use App\Models\Pengguna;
use App\Models\ProgramPemberdayaan;
use App\Services\PendaftaranProgramService;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\DB;

class CreateRegistrationTest extends TestCase
{
    use DatabaseTransactions;

    public function test_program_yang_sudah_selesai_tidak_dapat_didaftar(): void
    {
        $program = new ProgramPemberdayaan([
            'tanggal_mulai' => '2026-01-01',
            'tanggal_selesai' => '2026-01-02',
            'status_program' => 'selesai',
            'kapasitas' => 20,
        ]);

        $program->id_program = 999;

        $service = app(PendaftaranProgramService::class);

        $this->assertEquals(
            'Program tidak tersedia untuk pendaftaran.',
            $service->alasanDitolak($program, 1)
        );
    }

    public function test_program_yang_tidak_ditemukan_ditolak(): void
    {
        $service = app(PendaftaranProgramService::class);

        $this->assertEquals(
            'Program tidak ditemukan.',
            $service->alasanDitolak(null, 1)
        );
    }
  
    public function test_pengguna_sudah_terdaftar_tidak_bisa_mendaftar_lagi(): void
    {
        $service = app(PendaftaranProgramService::class);

        $pendaftaran = \DB::table('pendaftaran_program')
            ->join(
                'program_pemberdayaan',
                'pendaftaran_program.id_program',
                '=',
                'program_pemberdayaan.id_program'
            )
            ->where('pendaftaran_program.status_pendaftaran', '!=', 'dibatalkan')
            ->whereIn('program_pemberdayaan.status_program', [
                'akan_datang',
                'berlangsung',
            ])
            ->whereDate('program_pemberdayaan.tanggal_selesai', '>=', today())
            ->where(function ($query) {
                $query->whereNull('program_pemberdayaan.tenggat_pendaftaran')
                    ->orWhereDate(
                        'program_pemberdayaan.tenggat_pendaftaran',
                        '>=',
                        today()
                    );
            })
            ->select(
                'pendaftaran_program.id_pengguna',
                'pendaftaran_program.id_program'
            )
            ->first();

        if (!$pendaftaran) {
            $this->markTestSkipped(
                'Tidak ditemukan pendaftaran aktif pada program yang masih terbuka.'
            );
        }

        $program = ProgramPemberdayaan::find($pendaftaran->id_program);

        $alasan = $service->alasanDitolak(
            $program,
            $pendaftaran->id_pengguna
        );

        $this->assertEquals(
            'Kamu sudah terdaftar pada program ini.',
            $alasan
        );
    }
}
