<?php

namespace Tests\Feature\Program;

use Tests\TestCase;
use App\Models\ProgramPemberdayaan;

class GetProgramTest extends TestCase
{
    /**
     * Test admin dapat melihat halaman daftar program (A04)
     */
    public function test_admin_dapat_melihat_halaman_daftar_program(): void
    {
        $response = $this->get(route('admin.program.index'));

        $response->assertStatus(200);
        $response->assertSee('Manajemen program');
        $response->assertSee('Daftar program');
        $response->assertViewHas('programs');
        $response->assertViewHas('totalAktif');
        $response->assertViewHas('totalPeserta');
    }

    /**
     * Test admin dapat mencari program berdasarkan judul atau kata kunci
     */
    public function test_admin_dapat_mencari_program_berdasarkan_kata_kunci(): void
    {
        $program = ProgramPemberdayaan::first();
        if (!$program) {
            $this->markTestSkipped('Data program kosong.');
        }

        $search = substr($program->nama_program, 0, 5);
        $response = $this->get(route('admin.program.index', ['q' => $search]));

        $response->assertStatus(200);
        $response->assertSee($program->nama_program);
    }

    /**
     * Test admin dapat memfilter program berdasarkan status
     */
    public function test_admin_dapat_memfilter_program_berdasarkan_status(): void
    {
        $response = $this->get(route('admin.program.index', ['status' => 'akan_datang']));

        $response->assertStatus(200);
        $response->assertViewHas('programs');
    }

    /**
     * Test admin dapat memfilter program berdasarkan periode bulan
     */
    public function test_admin_dapat_memfilter_program_berdasarkan_bulan(): void
    {
        $program = ProgramPemberdayaan::whereNotNull('tanggal_mulai')->first();
        if (!$program) {
            $this->markTestSkipped('Data program kosong.');
        }

        $periode = $program->tanggal_mulai->format('Y-m');
        $response = $this->get(route('admin.program.index', ['bulan' => $periode]));

        $response->assertStatus(200);
        $response->assertViewHas('programs');
    }
}
