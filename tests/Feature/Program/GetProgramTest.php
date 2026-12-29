<?php

namespace Tests\Feature\Program;

use Tests\TestCase;
use App\Models\Admin;
use App\Models\ProgramPemberdayaan;

class GetProgramTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        $admin = Admin::first();

        if (!$admin) {
            $this->markTestSkipped('Data admin belum tersedia.');
        }

        $this->actingAs($admin, 'admin');
    }

    // Test membuka halaman daftar program
    public function test_halaman_daftar_program(): void
    {
        $response = $this->get(route('admin.program.index'));

        $response->assertStatus(200);
        $response->assertSee('Manajemen program');
    }

    // Test mencari program berdasarkan kata kunci
    public function test_mencari_program(): void
    {
        $program = ProgramPemberdayaan::first();

        if (!$program) {
            $this->markTestSkipped('Data program kosong.');
        }

        $response = $this->get(route('admin.program.index', [
            'q' => substr($program->nama_program, 0, 5)
        ]));

        $response->assertStatus(200);
        $response->assertSee($program->nama_program);
    }

    // Test memfilter program berdasarkan status
    public function test_filter_program_berdasarkan_status(): void
    {
        $response = $this->get(route('admin.program.index', [
            'status' => 'akan_datang'
        ]));

        $response->assertStatus(200);
    }

    // Test memfilter program berdasarkan bulan
    public function test_filter_program_berdasarkan_bulan(): void
    {
        $program = ProgramPemberdayaan::whereNotNull('tanggal_mulai')->first();

        if (!$program) {
            $this->markTestSkipped('Data program kosong.');
        }

        $bulan = $program->tanggal_mulai->format('Y-m');

        $response = $this->get(route('admin.program.index', [
            'bulan' => $bulan
        ]));

        $response->assertStatus(200);
    }
}
