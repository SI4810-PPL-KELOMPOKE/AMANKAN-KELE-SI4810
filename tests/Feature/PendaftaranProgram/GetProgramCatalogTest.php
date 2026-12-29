<?php

namespace Tests\Feature\PendaftaranProgram;

use Tests\TestCase;
use App\Models\Pengguna;
use Illuminate\Foundation\Testing\DatabaseTransactions;

class GetProgramCatalogTest extends TestCase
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

    public function test_menampilkan_katalog_program(): void
    {
        $this->aktifkanPengguna();

        $response = $this->get(route('pengguna.program.index'));

        $response->assertStatus(200);
        $response->assertViewIs('user.PendaftaranProgram.index');
    }

    public function test_pencarian_program(): void
    {
        $this->aktifkanPengguna();

        $response = $this->get(route('pengguna.program.index', [
            'q' => 'Digital Marketing',
        ]));

        $response->assertStatus(200);
        $response->assertViewIs('user.PendaftaranProgram.index');
    }

    public function test_filter_kategori_dan_metode_program(): void
    {
        $this->aktifkanPengguna();

        $response = $this->get(route('pengguna.program.index', [
            'kategori' => 'Pelatihan keterampilan',
            'metode' => 'daring',
        ]));

        $response->assertStatus(200);
        $response->assertViewIs('user.PendaftaranProgram.index');
    }

    public function test_pengguna_tidak_login_diarahkan_ke_login(): void
    {
        $response = $this->get(route('pengguna.program.index'));

        $response->assertRedirect(route('login'));
        $response->assertSessionHas('error');
    }
}
