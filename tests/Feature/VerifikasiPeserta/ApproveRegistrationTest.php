<?php

namespace Tests\Feature\VerifikasiPeserta;

use Tests\TestCase;
use App\Models\Admin;
use App\Models\PendaftaranProgram;
use Illuminate\Foundation\Testing\DatabaseTransactions;

class ApproveRegistrationTest extends TestCase
{
    use DatabaseTransactions;

    public function test_admin_menerima_pendaftaran(): void
    {
        $admin = Admin::first();

        if (!$admin) {
            $this->markTestSkipped('Data admin belum tersedia.');
        }

        $pendaftaran = PendaftaranProgram::where(
            'status_pendaftaran',
            'menunggu'
        )->first();

        if (!$pendaftaran) {
            $this->markTestSkipped('Pendaftaran menunggu tidak ditemukan.');
        }

        $this->actingAs($admin, 'admin');

        $response = $this->patch(route(
            'admin.verifikasi-peserta.updateStatus',
            $pendaftaran->id_pendaftaran
        ), [
            'status_pendaftaran' => 'diterima',
        ]);

        $response->assertRedirect(route(
            'admin.verifikasi-peserta.show',
            $pendaftaran->id_pendaftaran
        ));

        $response->assertSessionHas('success');

        $this->assertDatabaseHas('pendaftaran_program', [
            'id_pendaftaran' => $pendaftaran->id_pendaftaran,
            'status_pendaftaran' => 'diterima',
            'id_admin' => $admin->id_admin,
        ]);
    }
}
