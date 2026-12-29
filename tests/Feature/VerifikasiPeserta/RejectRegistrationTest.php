<?php

namespace Tests\Feature\VerifikasiPeserta;

use Tests\TestCase;
use App\Models\Admin;
use App\Models\PendaftaranProgram;
use Illuminate\Foundation\Testing\DatabaseTransactions;

class RejectRegistrationTest extends TestCase
{
    use DatabaseTransactions;

    public function test_admin_menolak_pendaftaran(): void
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
            'status_pendaftaran' => 'ditolak',
        ]);

        $response->assertRedirect(route(
            'admin.verifikasi-peserta.show',
            $pendaftaran->id_pendaftaran
        ));

        $response->assertSessionHas('success');

        $this->assertDatabaseHas('pendaftaran_program', [
            'id_pendaftaran' => $pendaftaran->id_pendaftaran,
            'status_pendaftaran' => 'ditolak',
            'id_admin' => $admin->id_admin,
        ]);
    }

    public function test_status_pendaftaran_tidak_valid_ditolak(): void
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

        $response = $this->patch(route(
            'admin.verifikasi-peserta.updateStatus',
            $pendaftaran->id_pendaftaran
        ), [
            'status_pendaftaran' => 'menunggu',
        ]);

        $response->assertSessionHasErrors('status_pendaftaran');
    }

    public function test_pendaftaran_yang_sudah_diproses_tidak_dapat_diubah_lagi(): void
    {
        $admin = Admin::first();

        if (!$admin) {
            $this->markTestSkipped('Data admin belum tersedia.');
        }

        $pendaftaran = PendaftaranProgram::whereIn(
            'status_pendaftaran',
            ['diterima', 'ditolak']
        )->first();

        if (!$pendaftaran) {
            $this->markTestSkipped('Pendaftaran yang sudah diproses belum tersedia.');
        }

        $this->actingAs($admin, 'admin');

        $response = $this->patch(route(
            'admin.verifikasi-peserta.updateStatus',
            $pendaftaran->id_pendaftaran
        ), [
            'status_pendaftaran' => 'diterima',
        ]);

        $response->assertSessionHasErrors('status_pendaftaran');
    }
}
