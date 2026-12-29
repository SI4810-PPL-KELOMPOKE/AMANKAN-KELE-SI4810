<?php

namespace Tests\Feature\VerifikasiPeserta;

use Tests\TestCase;
use App\Models\Admin;
use Illuminate\Foundation\Testing\DatabaseTransactions;

class GetVerificationTest extends TestCase
{
    use DatabaseTransactions;

    private function loginAdmin(): void
    {
        $admin = Admin::first();

        if (!$admin) {
            $this->markTestSkipped('Data admin belum tersedia.');
        }

        $this->actingAs($admin, 'admin');
    }

    public function test_menampilkan_daftar_verifikasi_peserta(): void
    {
        $this->loginAdmin();

        $response = $this->get(route('admin.verifikasi-peserta.index'));

        $response->assertStatus(200);
        $response->assertViewIs('admin.VerifikasiPeserta.index');
    }

    public function test_filter_peserta_berdasarkan_program(): void
    {
        $this->loginAdmin();

        $program = \App\Models\ProgramPemberdayaan::first();

        if (!$program) {
            $this->markTestSkipped('Data program belum tersedia.');
        }

        $response = $this->get(route(
            'admin.verifikasi-peserta.index',
            ['id_program' => $program->id_program]
        ));

        $response->assertStatus(200);
        $response->assertViewIs('admin.VerifikasiPeserta.index');
    }

    public function test_admin_tidak_login_diarahkan_oleh_middleware(): void
    {
        $response = $this->get(route('admin.verifikasi-peserta.index'));

        $this->assertContains($response->getStatusCode(), [302, 401]);
    }
}
