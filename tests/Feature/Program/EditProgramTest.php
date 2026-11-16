<?php

namespace Tests\Feature\Program;

use Tests\TestCase;
use App\Models\ProgramPemberdayaan;

class EditProgramTest extends TestCase
{
    /**
     * Test admin dapat membuka formulir edit program (A06)
     */
    public function test_admin_dapat_mengakses_halaman_edit_program(): void
    {
        $program = ProgramPemberdayaan::first();
        if (!$program) {
            $this->markTestSkipped('Data program kosong.');
        }

        $response = $this->get(route('admin.program.edit', $program->id_program));

        $response->assertStatus(200);
        $response->assertSee('Edit program');
        $response->assertSee($program->nama_program);
        $response->assertViewHas('program');
        $response->assertViewHas('diterima');
        $response->assertViewHas('sisaTempat');
    }

    /**
     * Test admin dapat memperbarui data program
     */
    public function test_admin_dapat_memperbarui_data_program(): void
    {
        $program = ProgramPemberdayaan::create([
            'id_admin' => 1,
            'nama_program' => 'Program Asli Sebelum Edit',
            'jenis_program' => 'Pelatihan kewirausahaan',
            'fasilitator' => 'Fasilitator Asli',
            'deskripsi' => 'Deskripsi sebelum diedit.',
            'syarat_peserta' => 'Syarat awal sebelum diedit.',
            'tanggal_mulai' => '2026-12-15',
            'tanggal_selesai' => '2026-12-15',
            'waktu_mulai' => '09:00:00',
            'waktu_selesai' => '11:00:00',
            'metode_program' => 'daring',
            'kapasitas' => 30,
            'tenggat_pendaftaran' => '2026-12-14 17:00:00',
            'status_program' => 'akan_datang',
        ]);

        $payload = [
            'nama_program' => 'Program Berhasil Diedit',
            'jenis_program' => 'Lokakarya pemberdayaan',
            'fasilitator' => 'Fasilitator Pembaruan',
            'deskripsi' => 'Deskripsi baru setelah diedit.',
            'syarat_peserta' => 'Syarat baru.',
            'tanggal_mulai' => '2026-12-15',
            'tanggal_selesai' => '2026-12-16',
            'waktu_program' => '13.00–15.00 WIB',
            'metode_program' => 'luring',
            'lokasi_program' => 'Ruang Workshop AMANKAN',
            'kapasitas' => 50,
            'tenggat_pendaftaran' => '2026-12-14 12:00',
            'status_program' => 'akan_datang',
        ];

        $response = $this->put(route('admin.program.update', $program->id_program), $payload);

        $response->assertRedirect(route('admin.program.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('program_pemberdayaan', [
            'id_program' => $program->id_program,
            'nama_program' => 'Program Berhasil Diedit',
            'jenis_program' => 'Lokakarya pemberdayaan',
            'kapasitas' => 50,
        ]);
    }

    /**
     * Test admin tidak dapat mengurangi kuota di bawah jumlah peserta diterima
     */
    public function test_admin_tidak_dapat_mengurangi_kuota_di_bawah_jumlah_peserta_diterima(): void
    {
        $program = ProgramPemberdayaan::whereHas('pendaftar', function ($q) {
            $q->where('status_pendaftaran', 'diterima');
        })->first();

        if (!$program) {
            $this->markTestSkipped('Tidak ada program dengan peserta diterima.');
        }

        $diterima = $program->pendaftar()->where('status_pendaftaran', 'diterima')->count();

        // Coba set kapasitas lebih kecil dari jumlah diterima
        $payload = [
            'nama_program' => $program->nama_program,
            'jenis_program' => $program->jenis_program,
            'fasilitator' => $program->fasilitator,
            'deskripsi' => $program->deskripsi,
            'tanggal_mulai' => $program->tanggal_mulai->format('Y-m-d'),
            'waktu_program' => '09.00–11.00 WIB',
            'metode_program' => $program->metode_program,
            'lokasi_program' => $program->lokasi_program,
            'kapasitas' => max(0, $diterima - 1), // Di bawah diterima!
            'tenggat_pendaftaran' => $program->tenggat_pendaftaran->format('Y-m-d H:i'),
        ];

        $response = $this->put(route('admin.program.update', $program->id_program), $payload);

        $response->assertSessionHasErrors(['kapasitas']);
    }
}
