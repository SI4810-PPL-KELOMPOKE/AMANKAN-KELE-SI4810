<?php

namespace Tests\Feature\Program;

use Tests\TestCase;
use App\Models\ProgramPemberdayaan;

class DeleteProgramTest extends TestCase
{
    /**
     * Test aturan bisnis UC-14: Program tidak dapat dihapus jika sudah memiliki pendaftar
     */
    public function test_program_tidak_dapat_dihapus_jika_memiliki_pendaftar(): void
    {
        $programWithPendaftar = ProgramPemberdayaan::whereHas('pendaftar')->first();
        if (!$programWithPendaftar) {
            $this->markTestSkipped('Tidak ada program dengan pendaftar untuk diuji.');
        }

        $response = $this->delete(route('admin.program.destroy', $programWithPendaftar->id_program));

        $response->assertRedirect(route('admin.program.index'));
        $response->assertSessionHas('error');

        // Pastikan program tetap ada di database
        $this->assertDatabaseHas('program_pemberdayaan', [
            'id_program' => $programWithPendaftar->id_program,
        ]);
    }

    /**
     * Test program tanpa pendaftar dapat dihapus dengan sukses
     */
    public function test_program_tanpa_pendaftar_dapat_dihapus(): void
    {
        $tempProgram = ProgramPemberdayaan::create([
            'id_admin' => 1,
            'nama_program' => 'Program Siap Dihapus Bersih',
            'jenis_program' => 'Pelatihan kewirausahaan',
            'fasilitator' => 'Fasilitator Hapus',
            'deskripsi' => 'Deskripsi program yang akan dihapus.',
            'syarat_peserta' => 'Tidak ada.',
            'tanggal_mulai' => '2026-12-30',
            'tanggal_selesai' => '2026-12-30',
            'waktu_mulai' => '10:00:00',
            'waktu_selesai' => '12:00:00',
            'metode_program' => 'daring',
            'kapasitas' => 15,
            'tenggat_pendaftaran' => '2026-12-29 17:00:00',
            'status_program' => 'draft',
        ]);

        $id = $tempProgram->id_program;

        $response = $this->delete(route('admin.program.destroy', $id));

        $response->assertRedirect(route('admin.program.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseMissing('program_pemberdayaan', [
            'id_program' => $id,
        ]);
    }
}
