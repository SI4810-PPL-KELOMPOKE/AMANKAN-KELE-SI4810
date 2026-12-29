<?php

namespace Tests\Feature\VerifikasiPeserta;

use Tests\TestCase;
use App\Models\Admin;
use App\Models\PendaftaranProgram;
use Illuminate\Foundation\Testing\DatabaseTransactions;

class ViewVerificationDetailTest extends TestCase
{
    use DatabaseTransactions;

    public function test_menampilkan_detail_pendaftaran_peserta(): void
    {
        $admin = Admin::first();

        if (!$admin) {
            $this->markTestSkipped('Data admin belum tersedia.');
        }

        $pendaftaran = PendaftaranProgram::first();

        if (!$pendaftaran) {
            $this->markTestSkipped('Data pendaftaran belum tersedia.');
        }

        $this->actingAs($admin, 'admin');

        $response = $this->get(route(
            'admin.verifikasi-peserta.show',
            $pendaftaran->id_pendaftaran
        ));

        $response->assertStatus(200);
        $response->assertViewIs('admin.VerifikasiPeserta.detail');
    }

    public function test_detail_pendaftaran_tidak_ditemukan(): void
    {
        $admin = Admin::first();

        if (!$admin) {
            $this->markTestSkipped('Data admin belum tersedia.');
        }

        $this->actingAs($admin, 'admin');

        $response = $this->get(route(
            'admin.verifikasi-peserta.show',
            999999
        ));

        $response->assertNotFound();
    }
}
