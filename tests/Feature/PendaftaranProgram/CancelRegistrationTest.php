<?php

namespace Tests\Feature\PendaftaranProgram;

use Tests\TestCase;
use App\Models\Pengguna;
use App\Models\PendaftaranProgram;
use Illuminate\Foundation\Testing\DatabaseTransactions;

class CancelRegistrationTest extends TestCase
{
    use DatabaseTransactions;

    private function aktifkanPengguna()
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

        return $pengguna;
    }

    public function test_membatalkan_pendaftaran_menunggu(): void
    {
        $pengguna = $this->aktifkanPengguna();

        $pendaftaran = PendaftaranProgram::where(
            'id_pengguna',
            $pengguna->id_pengguna
        )
            ->where('status_pendaftaran', 'menunggu')
            ->first();

        if (!$pendaftaran) {
            $this->markTestSkipped(
                'Pendaftaran dengan status menunggu tidak ditemukan.'
            );
        }

        $response = $this->patch(route(
            'pengguna.program.batalkan',
            $pendaftaran->id_pendaftaran
        ));

        $response->assertRedirect(route('pengguna.program.riwayat'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('pendaftaran_program', [
            'id_pendaftaran' => $pendaftaran->id_pendaftaran,
            'status_pendaftaran' => 'dibatalkan',
        ]);
    }

    public function test_pendaftaran_yang_sudah_diterima_tidak_dapat_dibatalkan(): void
    {
        $pengguna = $this->aktifkanPengguna();

        $pendaftaran = PendaftaranProgram::where(
            'id_pengguna',
            $pengguna->id_pengguna
        )
            ->where('status_pendaftaran', 'diterima')
            ->first();

        if (!$pendaftaran) {
            $this->markTestSkipped(
                'Pendaftaran dengan status diterima tidak ditemukan.'
            );
        }

        $response = $this->patch(route(
            'pengguna.program.batalkan',
            $pendaftaran->id_pendaftaran
        ));

        $response->assertRedirect(route('pengguna.program.riwayat'));
        $response->assertSessionHas('error');

        $this->assertDatabaseHas('pendaftaran_program', [
            'id_pendaftaran' => $pendaftaran->id_pendaftaran,
            'status_pendaftaran' => 'diterima',
        ]);
    }

    public function test_pengguna_tidak_dapat_membatalkan_pendaftaran_milik_pengguna_lain(): void
    {
        $pengguna = $this->aktifkanPengguna();

        $pendaftaran = PendaftaranProgram::where(
            'id_pengguna',
            '!=',
            $pengguna->id_pengguna
        )
            ->where('status_pendaftaran', 'menunggu')
            ->first();

        if (!$pendaftaran) {
            $this->markTestSkipped(
                'Pendaftaran milik pengguna lain tidak ditemukan.'
            );
        }

        $response = $this->patch(route(
            'pengguna.program.batalkan',
            $pendaftaran->id_pendaftaran
        ));

        $response->assertStatus(404);
    }
}
