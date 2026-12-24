<?php

namespace Tests\Feature\Admin;

use App\Models\Admin;
use App\Models\PertanyaanLaporan;
use Tests\TestCase;

class PertanyaanLaporanTest extends TestCase
{
    public function test_admin_dapat_melihat_daftar_dan_form_pertanyaan(): void
    {
        $admin = Admin::first();
        $request = $admin ? $this->actingAs($admin, 'admin') : $this;

        $indexResponse = $request->get(route('admin.pertanyaan.index'));
        $indexResponse->assertStatus(200);

        $createResponse = $request->get(route('admin.pertanyaan.create'));
        $createResponse->assertStatus(200);
    }

    public function test_admin_dapat_menambah_pertanyaan_baru(): void
    {
        $admin = Admin::first();
        $request = $admin ? $this->actingAs($admin, 'admin') : $this;
        $labelUnik = 'Pertanyaan Uji ' . uniqid();

        $response = $request->post(route('admin.pertanyaan.store'), [
            'teks_pertanyaan' => $labelUnik,
            'tipe_isian'      => 'pilihan_ganda',
            'pilihan_jawaban' => "Ya\nTidak\nTidak yakin",
            'wajib_diisi'     => 0,
            'urutan'          => 99,
            'status_aktif'    => 1,
        ]);

        $response->assertRedirect(route('admin.pertanyaan.index'));
        $response->assertSessionHas('success');

        $pertanyaan = PertanyaanLaporan::where('teks_pertanyaan', $labelUnik)->first();

        try {
            $this->assertNotNull($pertanyaan);
            $this->assertEquals('pilihan_ganda', $pertanyaan->tipe_isian);
            $this->assertEquals(['Ya', 'Tidak', 'Tidak yakin'], json_decode($pertanyaan->pilihan_jawaban, true));
        } finally {
            $pertanyaan?->delete();
        }
    }

    public function test_admin_dapat_mengubah_pertanyaan_dan_toggle_status(): void
    {
        $admin = Admin::first();
        $idAdmin = $admin?->id_admin ?? 1;

        $pertanyaan = PertanyaanLaporan::create([
            'id_admin'        => $idAdmin,
            'teks_pertanyaan' => 'Pertanyaan Awal ' . uniqid(),
            'tipe_isian'      => 'teks',
            'pilihan_jawaban' => null,
            'wajib_diisi'     => false,
            'urutan'          => 98,
            'status_aktif'    => true,
        ]);

        try {
            $request = $admin ? $this->actingAs($admin, 'admin') : $this;

            $editResponse = $request->get(route('admin.pertanyaan.edit', $pertanyaan->id_pertanyaan));
            $editResponse->assertStatus(200);

            $updateResponse = $request->put(route('admin.pertanyaan.update', $pertanyaan->id_pertanyaan), [
                'teks_pertanyaan' => 'Pertanyaan Setelah Diubah',
                'tipe_isian'      => 'paragraf',
                'wajib_diisi'     => 1,
                'urutan'          => 98,
                'status_aktif'    => 1,
            ]);

            $updateResponse->assertRedirect(route('admin.pertanyaan.index'));
            $pertanyaan->refresh();
            $this->assertEquals('Pertanyaan Setelah Diubah', $pertanyaan->teks_pertanyaan);
            $this->assertEquals('paragraf', $pertanyaan->tipe_isian);

            $toggleResponse = $request->patch(route('admin.pertanyaan.toggle', $pertanyaan->id_pertanyaan));
            $toggleResponse->assertRedirect(route('admin.pertanyaan.index'));
            $pertanyaan->refresh();
            $this->assertFalse($pertanyaan->status_aktif);
        } finally {
            $pertanyaan->delete();
        }
    }

    public function test_admin_dapat_menghapus_pertanyaan(): void
    {
        $admin = Admin::first();
        $idAdmin = $admin?->id_admin ?? 1;

        $pertanyaan = PertanyaanLaporan::create([
            'id_admin'        => $idAdmin,
            'teks_pertanyaan' => 'Pertanyaan Untuk Dihapus ' . uniqid(),
            'tipe_isian'      => 'teks',
            'pilihan_jawaban' => null,
            'wajib_diisi'     => false,
            'urutan'          => 97,
            'status_aktif'    => true,
        ]);

        $idPertanyaan = $pertanyaan->id_pertanyaan;
        $request = $admin ? $this->actingAs($admin, 'admin') : $this;

        $response = $request->delete(route('admin.pertanyaan.destroy', $idPertanyaan));

        $response->assertRedirect(route('admin.pertanyaan.index'));
        $response->assertSessionHas('success');
        $this->assertNull(PertanyaanLaporan::find($idPertanyaan));
    }

    public function test_tambah_pertanyaan_gagal_jika_label_kosong_atau_tipe_tidak_valid(): void
    {
        $admin = Admin::first();
        $request = $admin ? $this->actingAs($admin, 'admin') : $this;

        $response = $request->post(route('admin.pertanyaan.store'), [
            'teks_pertanyaan' => '',
            'tipe_isian'      => 'tipe_ngawur',
        ]);

        $response->assertSessionHasErrors([
            'teks_pertanyaan',
            'tipe_isian',
        ]);
    }
}
