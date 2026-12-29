<?php

namespace Tests\Feature\PendaftaranProgram;

use Tests\TestCase;
use App\Models\Pengguna;
use App\Models\ProgramPemberdayaan;
use App\Models\PendaftaranProgram;
use Illuminate\Foundation\Testing\DatabaseTransactions;

class StoreRegistrationTest extends TestCase
{
    use DatabaseTransactions;

    private function siapkanPengguna()
    {
        $pengguna = Pengguna::first();

        if (!$pengguna) {
            $this->markTestSkipped('Data pengguna belum tersedia.');
        }

        $this->withSession([
            'pengguna_simulasi' => [
                'id_pengguna' => $pengguna->id_pengguna,
            ],
        ]);

        return $pengguna;
    }

    private function programLayakUntuk($idPengguna)
    {
        $program = ProgramPemberdayaan::query()
            ->whereIn('status_program', ['akan_datang', 'berlangsung'])
            ->whereDate('tanggal_selesai', '>=', today())
            ->where(function ($query) {
                $query->whereNull('tenggat_pendaftaran')
                    ->orWhereDate('tenggat_pendaftaran', '>=', today());
            })
            ->where('kapasitas', '>', 0)
            ->whereDoesntHave('pendaftaran', function ($query) use ($idPengguna) {
                $query->where('id_pengguna', $idPengguna);
            })
            ->whereDoesntHave('pendaftaran', function ($query) {
                $query->whereIn('status_pendaftaran', [
                    'menunggu',
                    'diterima',
                ]);
            })
            ->first();

        if (!$program) {
            $this->markTestSkipped(
                'Tidak ditemukan program dengan kuota yang masih tersedia.'
            );
        }

        return $program;
    }

    public function test_berhasil_menyimpan_pendaftaran(): void
    {
        $pengguna = $this->siapkanPengguna();
        $program = $this->programLayakUntuk($pengguna->id_pengguna);

        $response = $this->post(route('pengguna.program.store'), [
            'id_program' => $program->id_program,
            'alias_peserta' => 'Peserta Pengujian',
            'wilayah_domisili' => 'Bandung',
            'motivasi' => 'Ingin meningkatkan keterampilan.',
            'persetujuan_aturan' => '1',
        ]);

        $response->assertRedirect(route('pengguna.program.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('pendaftaran_program', [
            'id_program' => $program->id_program,
            'id_pengguna' => $pengguna->id_pengguna,
            'alias_peserta' => 'Peserta Pengujian',
            'status_pendaftaran' => 'menunggu',
            'status_kehadiran' => 'belum',
            'persetujuan_aturan' => 1,
        ]);
    }

    public function test_validasi_formulir_pendaftaran(): void
    {
        $pengguna = $this->siapkanPengguna();

        $program = $this->programLayakUntuk($pengguna->id_pengguna);

        $response = $this->post(route('pengguna.program.store'), [
            'id_program' => $program->id_program,
        ]);

        $response->assertSessionHasErrors([
            'alias_peserta',
            'wilayah_domisili',
            'motivasi',
            'persetujuan_aturan',
        ]);
    }

    public function test_pengguna_tidak_login_tidak_dapat_mendaftar(): void
    {
        $response = $this->post(route('pengguna.program.store'), []);

        $response->assertRedirect(route('login'));
        $response->assertSessionHas('error');
    }
}
