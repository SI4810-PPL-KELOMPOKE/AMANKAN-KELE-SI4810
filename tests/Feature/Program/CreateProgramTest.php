<?php

namespace Tests\Feature\Program;

use Tests\TestCase;
use App\Models\Admin;
use App\Models\ProgramPemberdayaan;

class CreateProgramTest extends TestCase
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
    // Test membuka halaman tambah program
    public function test_halaman_tambah_program(): void
    {
        $response = $this->get(route('admin.program.create'));

        $response->assertStatus(200);
        $response->assertSee('Tambah program');
    }

    // Test menambahkan program baru
    public function test_tambah_program(): void
    {
        $response = $this->post(route('admin.program.store'), [
            'nama_program' => 'Pelatihan Literasi Digital',
            'jenis_program' => 'Pelatihan keterampilan',
            'fasilitator' => 'Fasilitator Nasional',
            'deskripsi' => 'Pelatihan teknologi digital.',
            'tanggal_mulai' => '2026-12-10',
            'tanggal_selesai' => '2026-12-11',
            'waktu_program' => '09.00-11.00 WIB',
            'metode_program' => 'daring',
            'lokasi_program' => 'Ruang Daring',
            'kapasitas' => 40,
            'tenggat_pendaftaran' => '2026-12-09 17:00',
            'action' => 'publish',
        ]);

        $response->assertRedirect(route('admin.program.index'));
        $response->assertSessionHas('success');
    }

    // Test menyimpan program sebagai draft
    public function test_simpan_program_draft(): void
    {
        $response = $this->post(route('admin.program.store'), [
            'nama_program' => 'Program Draf',
            'jenis_program' => 'Pelatihan kewirausahaan',
            'fasilitator' => 'Fasilitator',
            'deskripsi' => 'Program masih dirancang.',
            'tanggal_mulai' => '2026-12-25',
            'waktu_program' => '10.00-12.00 WIB',
            'metode_program' => 'luring',
            'lokasi_program' => 'Gedung Serbaguna',
            'kapasitas' => 20,
            'tenggat_pendaftaran' => '2026-12-24 12:00',
            'action' => 'draft',
        ]);

        $response->assertRedirect(route('admin.program.index'));
        $response->assertSessionHas('success');
    }

    // Test validasi form kosong
    public function test_validasi_form_kosong(): void
    {
        $response = $this->post(route('admin.program.store'), []);

        $response->assertSessionHasErrors([
            'nama_program',
            'jenis_program',
            'fasilitator',
            'deskripsi',
            'tanggal_mulai',
            'waktu_program',
            'metode_program',
            'kapasitas',
            'tenggat_pendaftaran',
        ]);
    }
}
