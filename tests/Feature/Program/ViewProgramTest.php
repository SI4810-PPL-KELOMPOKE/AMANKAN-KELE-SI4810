<?php

namespace Tests\Feature\Program;

use Tests\TestCase;
use App\Models\ProgramPemberdayaan;

class ViewProgramTest extends TestCase
{
    // Test melihat detail program
    public function test_melihat_detail_program(): void
    {
        $program = ProgramPemberdayaan::first();

        if (!$program) {
            $this->markTestSkipped('Data program kosong.');
        }

        $response = $this->getJson(route('admin.program.show', $program->id_program));

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
        ]);
    }

    // Test ID program tidak ditemukan
    public function test_program_tidak_ditemukan(): void
    {
        $response = $this->getJson(route('admin.program.show', 999999));

        $response->assertStatus(404);
    }
}
