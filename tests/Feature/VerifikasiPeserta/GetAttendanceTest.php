<?php

namespace Tests\Feature\VerifikasiPeserta;

use Tests\TestCase;
use App\Models\Admin;
use App\Models\ProgramPemberdayaan;
use Illuminate\Foundation\Testing\DatabaseTransactions;

class GetAttendanceTest extends TestCase
{
    use DatabaseTransactions;

    public function test_menampilkan_halaman_kehadiran(): void
    {
        $admin = Admin::first();

        if (!$admin) {
            $this->markTestSkipped('Data admin belum tersedia.');
        }

        $this->actingAs($admin, 'admin');

        $response = $this->get(
            route('admin.verifikasi-peserta.kehadiran')
        );

        $response->assertStatus(200);
        $response->assertViewIs('admin.VerifikasiPeserta.kehadiran');
    }

    public function test_filter_kehadiran_berdasarkan_program(): void
    {
        $admin = Admin::first();

        if (!$admin) {
            $this->markTestSkipped('Data admin belum tersedia.');
        }

        $program = ProgramPemberdayaan::first();

        if (!$program) {
            $this->markTestSkipped('Data program belum tersedia.');
        }

        $this->actingAs($admin, 'admin');

        $response = $this->get(
            route('admin.verifikasi-peserta.kehadiran', [
                'id_program' => $program->id_program,
            ])
        );

        $response->assertStatus(200);
        $response->assertViewIs('admin.VerifikasiPeserta.kehadiran');
    }
}
