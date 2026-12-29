<?php

namespace Tests\Feature\PendaftaranProgram;

use Tests\TestCase;
use App\Models\Pengguna;
use Illuminate\Foundation\Testing\DatabaseTransactions;

class RegistrationHistoryTest extends TestCase
{
    use DatabaseTransactions;

    public function test_menampilkan_riwayat_pendaftaran(): void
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

        $response = $this->get(route('pengguna.program.riwayat'));

        $response->assertStatus(200);
        $response->assertViewIs('user.PendaftaranProgram.riwayat');
    }

    public function test_riwayat_tidak_dapat_diakses_tanpa_login(): void
    {
        $response = $this->get(route('pengguna.program.riwayat'));

        $response->assertRedirect(route('login'));
        $response->assertSessionHas('error');
    }
}
