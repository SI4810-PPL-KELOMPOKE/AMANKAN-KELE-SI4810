<?php

namespace Tests\Feature\VerifikasiPeserta;

use Tests\TestCase;
use App\Models\Admin;
use App\Models\PendaftaranProgram;
use Illuminate\Foundation\Testing\DatabaseTransactions;

class UpdateAttendanceTest extends TestCase
{
    use DatabaseTransactions;

    public function test_admin_mencatat_peserta_hadir(): void
    {
        $admin = Admin::first();

        if (!$admin) {
            $this->markTestSkipped('Data admin belum tersedia.');
        }

        $pendaftaran = PendaftaranProgram::where(
            'status_pendaftaran',
            'diterima'
        )->first();

        if (!$pendaftaran) {
            $this->markTestSkipped('Peserta diterima tidak ditemukan.');
        }

        $this->actingAs($admin, 'admin');

        $response = $this->patch(route(
            'admin.verifikasi-peserta.updateKehadiran',
            $pendaftaran->id_pendaftaran
        ), [
            'status_kehadiran' => 'hadir',
        ]);

        $response->assertRedirect(route(
            'admin.verifikasi-peserta.kehadiran',
            ['id_program' => $pendaftaran->id_program]
        ));

        $response->assertSessionHas('success');

        $this->assertDatabaseHas('pendaftaran_program', [
            'id_pendaftaran' => $pendaftaran->id_pendaftaran,
            'status_kehadiran' => 'hadir',
        ]);
    }

    public function test_admin_mencatat_peserta_tidak_hadir(): void
    {
        $admin = Admin::first();

        if (!$admin) {
            $this->markTestSkipped('Data admin belum tersedia.');
        }

        $pendaftaran = PendaftaranProgram::where(
            'status_pendaftaran',
            'diterima'
        )->first();

        if (!$pendaftaran) {
            $this->markTestSkipped('Peserta diterima tidak ditemukan.');
        }

        $this->actingAs($admin, 'admin');

        $response = $this->patch(route(
            'admin.verifikasi-peserta.updateKehadiran',
            $pendaftaran->id_pendaftaran
        ), [
            'status_kehadiran' => 'tidak_hadir',
        ]);

        $response->assertRedirect(route(
            'admin.verifikasi-peserta.kehadiran',
            ['id_program' => $pendaftaran->id_program]
        ));

        $this->assertDatabaseHas('pendaftaran_program', [
            'id_pendaftaran' => $pendaftaran->id_pendaftaran,
            'status_kehadiran' => 'tidak_hadir',
        ]);
    }

    public function test_kehadiran_tidak_bisa_dicatat_untuk_peserta_menunggu(): void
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
            $this->markTestSkipped('Peserta menunggu tidak ditemukan.');
        }

        $this->actingAs($admin, 'admin');

        $response = $this->patch(route(
            'admin.verifikasi-peserta.updateKehadiran',
            $pendaftaran->id_pendaftaran
        ), [
            'status_kehadiran' => 'hadir',
        ]);

        $response->assertSessionHasErrors('status_kehadiran');

        $this->assertDatabaseHas('pendaftaran_program', [
            'id_pendaftaran' => $pendaftaran->id_pendaftaran,
            'status_kehadiran' => 'belum',
        ]);
    }

    public function test_status_kehadiran_tidak_valid_ditolak(): void
    {
        $admin = Admin::first();

        if (!$admin) {
            $this->markTestSkipped('Data admin belum tersedia.');
        }

        $pendaftaran = PendaftaranProgram::where(
            'status_pendaftaran',
            'diterima'
        )->first();

        if (!$pendaftaran) {
            $this->markTestSkipped('Peserta diterima tidak ditemukan.');
        }

        $this->actingAs($admin, 'admin');

        $response = $this->patch(route(
            'admin.verifikasi-peserta.updateKehadiran',
            $pendaftaran->id_pendaftaran
        ), [
            'status_kehadiran' => 'status_tidak_valid',
        ]);

        $response->assertSessionHasErrors('status_kehadiran');
    }
}
