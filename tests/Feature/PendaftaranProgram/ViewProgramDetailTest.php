<?php

namespace Tests\Feature\PendaftaranProgram;

use Tests\TestCase;
use App\Models\Pengguna;
use App\Models\ProgramPemberdayaan;
use Illuminate\Foundation\Testing\DatabaseTransactions;

class ViewProgramDetailTest extends TestCase
{
    use DatabaseTransactions;

    private function aktifkanPengguna(): void
    {
        $pengguna = Pengguna::first();

        if (!$pengguna) {
            $this->markTestSkipped('Data pengguna belum tersedia.');
        }

        $this->withSession([
            'pengguna_simulasi' => [
                'id_pengguna' => $pengguna->id_pengguna,
            ],
        ]);
    }

    private function programLayak()
    {
        $pengguna = Pengguna::first();

        if (!$pengguna) {
            $this->markTestSkipped('Data pengguna belum tersedia.');
        }

        $service = app(\App\Services\PendaftaranProgramService::class);

        $programs = ProgramPemberdayaan::query()
            ->whereIn('status_program', ['akan_datang', 'berlangsung'])
            ->whereDate('tanggal_selesai', '>=', today())
            ->where(function ($query) {
                $query->whereNull('tenggat_pendaftaran')
                    ->orWhereDate('tenggat_pendaftaran', '>=', today());
            })
            ->where('kapasitas', '>', 0)
            ->get();

        foreach ($programs as $program) {
            if ($service->alasanDitolak($program, $pengguna->id_pengguna) === null) {
                return $program;
            }
        }

        $this->markTestSkipped(
            'Tidak ditemukan program yang masih bisa didaftarkan oleh pengguna.'
        );
    }

    public function test_menampilkan_formulir_pendaftaran(): void
    {
        $this->aktifkanPengguna();
        $program = $this->programLayak();

        $response = $this->get(route(
            'pengguna.program.create',
            $program->id_program
        ));

        $response->assertStatus(200);
        $response->assertViewIs('user.PendaftaranProgram.pendaftaran');
    }

    public function test_program_yang_tidak_ditemukan_ditolak(): void
    {
        $this->aktifkanPengguna();

        $response = $this->get(route(
            'pengguna.program.create',
            999999
        ));

        $response->assertRedirect(route('pengguna.program.index'));
        $response->assertSessionHas('error');
    }

    public function test_pengguna_tidak_login_diarahkan_ke_login(): void
    {
        $program = ProgramPemberdayaan::first();

        if (!$program) {
            $this->markTestSkipped('Data program belum tersedia.');
        }

        $response = $this->get(route(
            'pengguna.program.create',
            $program->id_program
        ));

        $response->assertRedirect(route('login'));
    }
}
