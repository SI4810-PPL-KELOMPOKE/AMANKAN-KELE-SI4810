<?php

namespace Tests\Feature\Admin;

use App\Models\Admin;
use App\Models\LaporanKekerasan;
use App\Models\Pengguna;
use App\Models\RiwayatPenanganan;
use Tests\TestCase;

class VerifikasiLaporanTest extends TestCase
{
    // membuat data laporan contoh untuk pengujian verifikasi admin
    private function buatLaporanUji(): LaporanKekerasan
    {
        $idPengguna = Pengguna::value('id_pengguna') ?? 1;

        return LaporanKekerasan::create([
            'id_pengguna'      => $idPengguna,
            'jenis_kekerasan'  => 'Kekerasan psikis',
            'tanggal_kejadian' => '2026-12-05',
            'lokasi_kejadian'  => 'Kota Bandung, Jawa Barat',
            'kronologi'        => 'Kronologi uji verifikasi laporan oleh admin.',
            'status_laporan'   => 'diajukan',
            'tanggal_laporan'  => now(),
        ]);
    }

    // menghapus data laporan uji dan riwayat penanganannya
    private function bersihkanLaporan(LaporanKekerasan $laporan): void
    {
        RiwayatPenanganan::where('id_laporan', $laporan->id_laporan)->delete();
        $laporan->delete();
    }

    public function test_admin_dapat_melihat_daftar_laporan(): void
    {
        $admin = Admin::first();

        $request = $admin ? $this->actingAs($admin, 'admin') : $this;
        $response = $request->get(route('admin.laporan.index'));

        $response->assertStatus(200);
    }

    public function test_admin_dapat_melihat_detail_dan_histori_laporan(): void
    {
        $admin = Admin::first();
        $laporan = $this->buatLaporanUji();

        try {
            $request = $admin ? $this->actingAs($admin, 'admin') : $this;

            $detailResponse = $request->get(route('admin.laporan.show', $laporan->id_laporan));
            $detailResponse->assertStatus(200);
            $detailResponse->assertSee('Kekerasan psikis');

            $historiResponse = $request->get(route('admin.laporan.histori', $laporan->id_laporan));
            $historiResponse->assertStatus(200);
        } finally {
            $this->bersihkanLaporan($laporan);
        }
    }

    public function test_admin_dapat_memperbarui_status_laporan_dan_mencatat_riwayat(): void
    {
        $admin = Admin::first();
        $laporan = $this->buatLaporanUji();

        try {
            $request = $admin ? $this->actingAs($admin, 'admin') : $this;

            $response = $request->put(route('admin.laporan.updateStatus', $laporan->id_laporan), [
                'status_laporan'   => 'diverifikasi',
                'catatan'          => 'Laporan sudah diverifikasi dan diteruskan ke pendamping.',
                'catatan_internal' => 'Prioritas pendampingan minggu ini.',
                'id_admin'         => $admin?->id_admin,
            ]);

            $response->assertRedirect(route('admin.laporan.show', $laporan->id_laporan));
            $response->assertSessionHas('success');

            $laporan->refresh();
            $this->assertEquals('diverifikasi', $laporan->status_laporan);

            $riwayat = RiwayatPenanganan::where('id_laporan', $laporan->id_laporan)->first();
            $this->assertNotNull($riwayat);
            $this->assertEquals('diverifikasi', $riwayat->status_laporan);
            $this->assertStringContainsString('Catatan Internal', $riwayat->catatan);
        } finally {
            $this->bersihkanLaporan($laporan);
        }
    }

    public function test_update_status_ditolak_jika_catatan_terlalu_pendek(): void
    {
        $admin = Admin::first();
        $laporan = $this->buatLaporanUji();

        try {
            $request = $admin ? $this->actingAs($admin, 'admin') : $this;

            $response = $request->put(route('admin.laporan.updateStatus', $laporan->id_laporan), [
                'status_laporan' => 'diverifikasi',
                'catatan'        => 'ok',
            ]);

            $response->assertSessionHasErrors(['catatan']);
        } finally {
            $this->bersihkanLaporan($laporan);
        }
    }

    public function test_update_status_ditolak_jika_status_tidak_valid(): void
    {
        $admin = Admin::first();
        $laporan = $this->buatLaporanUji();

        try {
            $request = $admin ? $this->actingAs($admin, 'admin') : $this;

            $response = $request->put(route('admin.laporan.updateStatus', $laporan->id_laporan), [
                'status_laporan' => 'status_tidak_dikenal',
                'catatan'        => 'Catatan penanganan yang valid untuk pengujian.',
            ]);

            $response->assertSessionHasErrors(['status_laporan']);
        } finally {
            $this->bersihkanLaporan($laporan);
        }
    }
}
