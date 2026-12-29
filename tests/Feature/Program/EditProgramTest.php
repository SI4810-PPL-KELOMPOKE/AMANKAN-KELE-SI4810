<?php

namespace Tests\Feature\Program;

use Tests\TestCase;
use App\Models\Admin;
use App\Models\ProgramPemberdayaan;

class EditProgramTest extends TestCase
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

    // Test membuka halaman edit program
    public function test_halaman_edit_program(): void
    {
        $program = ProgramPemberdayaan::first();

        if (!$program) {
            $this->markTestSkipped('Data program kosong.');
        }

        $response = $this->get(route('admin.program.edit', $program->id_program));

        $response->assertStatus(200);
        $response->assertSee('Edit program');
    }

    // Test memperbarui data program
    public function test_memperbarui_program(): void
    {
        $program = ProgramPemberdayaan::create([
            'id_admin' => 1,
            'nama_program' => 'Program Sebelum Edit',
            'jenis_program' => 'Pelatihan kewirausahaan',
            'fasilitator' => 'Fasilitator',
            'deskripsi' => 'Deskripsi lama.',
            'syarat_peserta' => 'Syarat lama.',
            'tanggal_mulai' => '2026-12-15',
            'tanggal_selesai' => '2026-12-15',
            'waktu_mulai' => '09:00:00',
            'waktu_selesai' => '11:00:00',
            'metode_program' => 'daring',
            'kapasitas' => 30,
            'tenggat_pendaftaran' => '2026-12-14 17:00:00',
            'status_program' => 'draft',
        ]);

        $response = $this->put(route('admin.program.update', $program->id_program), [
            'nama_program' => 'Program Setelah Edit',
            'jenis_program' => 'Pelatihan kewirausahaan',
            'fasilitator' => 'Fasilitator Baru',
            'deskripsi' => 'Deskripsi baru.',
            'syarat_peserta' => 'Syarat baru.',
            'tanggal_mulai' => '2026-12-15',
            'tanggal_selesai' => '2026-12-16',
            'waktu_program' => '09.00-11.00 WIB',
            'metode_program' => 'daring',
            'lokasi_program' => 'Ruang Workshop',
            'kapasitas' => 50,
            'tenggat_pendaftaran' => '2026-12-14 12:00',
            'status_program' => 'akan_datang',
        ]);

        $response->assertSessionHas('success');

        $this->assertDatabaseHas('program_pemberdayaan', [
            'id_program' => $program->id_program,
            'nama_program' => 'Program Setelah Edit',
        ]);
    }

    // Test kapasitas tidak boleh lebih kecil dari peserta diterima
    public function test_kapasitas_tidak_boleh_kurang_dari_peserta_diterima(): void
    {
        $program = ProgramPemberdayaan::whereHas('pendaftar', function ($q) {
            $q->where('status_pendaftaran', 'diterima');
        })->first();

        if (!$program) {
            $this->markTestSkipped('Peserta diterima tidak ditemukan.');
        }

        $diterima = $program->pendaftar()
            ->where('status_pendaftaran', 'diterima')
            ->count();

        $response = $this->put(route('admin.program.update', $program->id_program), [
            'nama_program' => $program->nama_program,
            'jenis_program' => $program->jenis_program,
            'fasilitator' => $program->fasilitator,
            'deskripsi' => $program->deskripsi,
            'syarat_peserta' => $program->syarat_peserta,
            'tanggal_mulai' => $program->tanggal_mulai->format('Y-m-d'),
            'tanggal_selesai' => $program->tanggal_selesai->format('Y-m-d'),
            'waktu_program' => '09.00-11.00 WIB',
            'metode_program' => $program->metode_program,
            'lokasi_program' => $program->lokasi_program,
            'kapasitas' => $diterima - 1,
            'tenggat_pendaftaran' => $program->tenggat_pendaftaran->format('Y-m-d H:i'),
        ]);

        $response->assertSessionHasErrors(['kapasitas']);
    }
}
