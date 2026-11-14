<?php

namespace Tests\Feature\Program;

use Tests\TestCase;
use App\Models\ProgramPemberdayaan;

class CreateProgramTest extends TestCase
{
    /**
     * Test admin dapat membuka formulir tambah program (A05)
     */
    public function test_admin_dapat_mengakses_halaman_tambah_program(): void
    {
        $response = $this->get(route('admin.program.create'));

        $response->assertStatus(200);
        $response->assertSee('Tambah program');
        $response->assertSee('Status publikasi');
        $response->assertViewHas('nextCode');
    }

    /**
     * Test admin dapat membuat program baru dengan status publish (akan datang)
     */
    public function test_admin_dapat_membuat_program_baru_dengan_status_publish(): void
    {
        $payload = [
            'nama_program' => 'Pelatihan Literasi Digital Perempuan',
            'jenis_program' => 'Pelatihan keterampilan',
            'fasilitator' => 'Fasilitator Nasional',
            'deskripsi' => 'Pengenalan teknologi digital dasar dan keamanan siber.',
            'syarat_peserta' => 'Usia 18 tahun ke atas.',
            'tanggal_mulai' => '2026-12-10',
            'tanggal_selesai' => '2026-12-11',
            'waktu_program' => '09.00–11.00 WIB',
            'metode_program' => 'daring',
            'lokasi_program' => 'Ruang Daring AMANKAN',
            'link_webinar' => 'https://meet.amankan.id/pg-digital',
            'kapasitas' => 40,
            'tenggat_pendaftaran' => '2026-12-09 17:00',
            'action' => 'publish',
        ];

        $response = $this->post(route('admin.program.store'), $payload);

        $response->assertRedirect(route('admin.program.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('program_pemberdayaan', [
            'nama_program' => 'Pelatihan Literasi Digital Perempuan',
            'status_program' => 'akan_datang',
            'kapasitas' => 40,
        ]);
    }

    /**
     * Test admin dapat menyimpan program sebagai draf
     */
    public function test_admin_dapat_membuat_program_sebagai_draf(): void
    {
        $payload = [
            'nama_program' => 'Program Draf Percobaan',
            'jenis_program' => 'Pelatihan kewirausahaan',
            'fasilitator' => 'Fasilitator Draf',
            'deskripsi' => 'Deskripsi program yang masih dirancang.',
            'tanggal_mulai' => '2026-12-25',
            'waktu_program' => '10.00–12.00 WIB',
            'metode_program' => 'luring',
            'lokasi_program' => 'Gedung Serbaguna',
            'kapasitas' => 20,
            'tenggat_pendaftaran' => '2026-12-24 12:00',
            'action' => 'draft',
        ];

        $response = $this->post(route('admin.program.store'), $payload);

        $response->assertRedirect(route('admin.program.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('program_pemberdayaan', [
            'nama_program' => 'Program Draf Percobaan',
            'status_program' => 'draft',
        ]);
    }

    /**
     * Test validasi gagal jika field wajib dikosongkan
     */
    public function test_validasi_gagal_jika_field_wajib_kosong(): void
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

    /**
     * Test validasi tanggal selesai tidak boleh sebelum tanggal mulai
     */
    public function test_validasi_tanggal_selesai_tidak_boleh_sebelum_tanggal_mulai(): void
    {
        $payload = [
            'nama_program' => 'Program Tanggal Keliru',
            'jenis_program' => 'Pelatihan kewirausahaan',
            'fasilitator' => 'Fasilitator',
            'deskripsi' => 'Deskripsi kegiatan.',
            'tanggal_mulai' => '2026-12-20',
            'tanggal_selesai' => '2026-12-10', // Sebelum mulai
            'waktu_program' => '09.00–11.00 WIB',
            'metode_program' => 'daring',
            'kapasitas' => 25,
            'tenggat_pendaftaran' => '2026-12-19 12:00',
        ];

        $response = $this->post(route('admin.program.store'), $payload);

        $response->assertSessionHasErrors(['tanggal_selesai']);
    }
}
