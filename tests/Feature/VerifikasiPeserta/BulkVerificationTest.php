<?php

namespace Tests\Feature\VerifikasiPeserta;

use Tests\TestCase;
use App\Models\Admin;
use App\Models\ProgramPemberdayaan;
use App\Models\PendaftaranProgram;
use Illuminate\Foundation\Testing\DatabaseTransactions;

class BulkVerificationTest extends TestCase
{
    use DatabaseTransactions;

    public function test_admin_memverifikasi_beberapa_peserta_sekaligus(): void
    {
        $admin = Admin::first();

        if (!$admin) {
            $this->markTestSkipped('Data admin belum tersedia.');
        }

        $program = ProgramPemberdayaan::whereHas(
            'pendaftaran',
            function ($query) {
                $query->where('status_pendaftaran', 'menunggu');
            },
            '>=',
            2
        )->first();

        if (!$program) {
            $this->markTestSkipped(
                'Program dengan minimal dua pendaftaran menunggu tidak ditemukan.'
            );
        }

        $ids = $program->pendaftaran()
            ->where('status_pendaftaran', 'menunggu')
            ->limit(2)
            ->pluck('id_pendaftaran')
            ->all();

        $this->actingAs($admin, 'admin');

        $response = $this->patch(
            route('admin.verifikasi-peserta.updateStatusMassal'),
            [
                'id_program' => $program->id_program,
                'ids' => $ids,
                'status_pendaftaran' => 'diterima',
            ]
        );

        $response->assertRedirect(route(
            'admin.verifikasi-peserta.index',
            ['id_program' => $program->id_program]
        ));

        $response->assertSessionHas('success');

        foreach ($ids as $id) {
            $this->assertDatabaseHas('pendaftaran_program', [
                'id_pendaftaran' => $id,
                'status_pendaftaran' => 'diterima',
                'id_admin' => $admin->id_admin,
            ]);
        }
    }

    public function test_verifikasi_massal_menolak_pendaftaran_dari_program_berbeda(): void
    {
        $admin = Admin::first();

        if (!$admin) {
            $this->markTestSkipped('Data admin belum tersedia.');
        }

        $pendaftaran = PendaftaranProgram::where(
            'status_pendaftaran',
            'menunggu'
        )->get();

        $pasangan = $pendaftaran->groupBy('id_program')
            ->filter(fn ($items) => $items->count() >= 1)
            ->values();

        if ($pasangan->count() < 2) {
            $this->markTestSkipped(
                'Dibutuhkan pendaftaran menunggu dari dua program berbeda.'
            );
        }

        $pertama = $pasangan[0]->first();
        $kedua = $pasangan[1]->first();

        $this->actingAs($admin, 'admin');

        $response = $this->patch(
            route('admin.verifikasi-peserta.updateStatusMassal'),
            [
                'id_program' => $pertama->id_program,
                'ids' => [
                    $pertama->id_pendaftaran,
                    $kedua->id_pendaftaran,
                ],
                'status_pendaftaran' => 'diterima',
            ]
        );

        $response->assertSessionHasErrors('ids');
    }

    public function test_verifikasi_massal_menolak_daftar_id_kosong(): void
    {
        $admin = Admin::first();

        if (!$admin) {
            $this->markTestSkipped('Data admin belum tersedia.');
        }

        $program = ProgramPemberdayaan::first();

        if (!$program) {
            $this->markTestSkipped('Data program belum tersedia.');
        }

        $this->actingAs($admin, 'admin');

        $response = $this->patch(
            route('admin.verifikasi-peserta.updateStatusMassal'),
            [
                'id_program' => $program->id_program,
                'ids' => [],
                'status_pendaftaran' => 'diterima',
            ]
        );

        $response->assertSessionHasErrors('ids');
    }
}
