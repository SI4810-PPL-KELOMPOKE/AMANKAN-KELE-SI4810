<?php

namespace Tests\Feature\Program;

use Tests\TestCase;
use App\Models\Admin;
use App\Models\ProgramPemberdayaan;

class DeleteProgramTest extends TestCase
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
    
    // Test program yang memiliki pendaftar tidak dapat dihapus
    public function test_program_memiliki_pendaftar(): void
    {
        $program = ProgramPemberdayaan::whereHas('pendaftar')->first();

        if (!$program) {
            $this->markTestSkipped('Program dengan pendaftar tidak ditemukan.');
        }

        $response = $this->delete(route('admin.program.destroy', $program->id_program));

        $response->assertSessionHas('error');

        $this->assertDatabaseHas('program_pemberdayaan', [
            'id_program' => $program->id_program,
        ]);
    }

    public function test_program_tanpa_pendaftar(): void
    {
        $program = ProgramPemberdayaan::create([
            'id_admin' => 1,
            'nama_program' => 'Program Percobaan',
            'jenis_program' => 'Pelatihan kewirausahaan',
            'fasilitator' => 'Fasilitator',
            'deskripsi' => 'Program percobaan.',
            'syarat_peserta' => 'Tidak ada persyaratan.',
            'tanggal_mulai' => '2026-12-30',
            'tanggal_selesai' => '2026-12-30',
            'waktu_mulai' => '10:00:00',
            'waktu_selesai' => '12:00:00',
            'metode_program' => 'daring',
            'kapasitas' => 15,
            'tenggat_pendaftaran' => '2026-12-29 17:00:00',
            'status_program' => 'draft',
        ]);

        $response = $this->delete(route('admin.program.destroy', $program->id_program));

        $response->assertSessionHas('success');

        $this->assertDatabaseMissing('program_pemberdayaan', [
            'id_program' => $program->id_program,
        ]);
    }

}
