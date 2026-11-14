<?php

namespace Tests\Feature\Program;

use Tests\TestCase;
use App\Models\ProgramPemberdayaan;

class ViewProgramTest extends TestCase
{
    /**
     * Test admin dapat melihat detail program via JSON / AJAX (Modal View)
     */
    public function test_admin_dapat_melihat_detail_program_via_json(): void
    {
        $program = ProgramPemberdayaan::first();
        if (!$program) {
            $this->markTestSkipped('Data program kosong.');
        }

        $response = $this->getJson(route('admin.program.show', $program->id_program));

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
            'data' => [
                'id' => $program->id_program,
                'kode' => $program->kode_program,
                'nama' => $program->nama_program,
            ]
        ]);
    }

    /**
     * Test melihat detail program mengembalikan 404 jika ID tidak ditemukan
     */
    public function test_view_program_mengembalikan_404_jika_id_tidak_ditemukan(): void
    {
        $nonExistentId = 999999;
        $response = $this->getJson(route('admin.program.show', $nonExistentId));

        $response->assertStatus(404);
    }
}
