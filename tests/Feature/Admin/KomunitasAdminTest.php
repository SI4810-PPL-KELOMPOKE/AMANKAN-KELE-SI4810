<?php

namespace Tests\Feature\Admin;

use App\Models\Admin;
use App\Models\KeanggotaanKomunitas;
use App\Models\KomunitasPerempuan;
use App\Models\Pengguna;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class KomunitasAdminTest extends TestCase
{
    use DatabaseTransactions;

    private function buatAdmin(): Admin
    {
        return Admin::first() ?? Admin::create([
            'nama_admin' => 'Admin Uji Komunitas',
            'email'      => 'admin.komunitas.' . uniqid() . '@amankan.test',
            'kata_sandi' => Hash::make('password123'),
            'nomor_hp'   => '081234567890',
        ]);
    }

    private function buatPengguna(): Pengguna
    {
        return Pengguna::first() ?? Pengguna::create([
            'nama_pengguna' => 'Pengguna Uji',
            'email'         => 'pengguna.uji.' . uniqid() . '@amankan.test',
            'kata_sandi'    => Hash::make('password123'),
            'nomor_hp'      => '081298765432',
        ]);
    }

    private function buatKomunitas(array $overrides = []): KomunitasPerempuan
    {
        $admin = $this->buatAdmin();

        return KomunitasPerempuan::create(array_merge([
            'id_admin'         => $admin->id_admin ?? 1,
            'nama_komunitas'   => 'Komunitas Uji ' . uniqid(),
            'deskripsi'        => 'Ruang dukungan sebaya untuk pengujian fitur admin.',
            'wilayah'          => 'Kota Bandung',
            'kontak'           => 'Koordinator Uji',
            'status_komunitas' => 'aktif',
        ], $overrides));
    }

    public function test_admin_dapat_melihat_daftar_komunitas(): void
    {
        $komunitas = $this->buatKomunitas([
            'nama_komunitas' => 'Ruang Aman Uji Daftar',
        ]);

        $response = $this->get(route('adminkomunitas.index'));

        $response->assertStatus(200);
        $response->assertSee('Ruang Aman Uji Daftar');
        $response->assertSee($komunitas->wilayah);
    }

    public function test_admin_dapat_membuka_halaman_tambah_komunitas(): void
    {
        $response = $this->get(route('adminkomunitas.create'));

        $response->assertStatus(200);
        $response->assertSee('Tambah komunitas');
    }

    public function test_admin_dapat_menambahkan_komunitas_baru(): void
    {
        $admin = $this->buatAdmin();

        $payload = [
            'nama_komunitas'   => 'Lingkar Pulih Cimahi',
            'deskripsi'        => 'Komunitas dukungan sebaya wilayah Cimahi.',
            'wilayah'          => 'Kota Cimahi',
            'kontak'           => 'Tim Cimahi',
            'status_komunitas' => 'aktif',
        ];

        $response = $this->actingAs($admin, 'admin')
            ->post(route('adminkomunitas.store'), $payload);

        $response->assertRedirect(route('adminkomunitas.index'));
        $this->assertDatabaseHas('komunitas_perempuan', [
            'nama_komunitas'   => 'Lingkar Pulih Cimahi',
            'wilayah'          => 'Kota Cimahi',
            'status_komunitas' => 'aktif',
        ]);
    }

    public function test_validasi_gagal_saat_menambah_komunitas_tanpa_data_wajib(): void
    {
        $response = $this->post(route('adminkomunitas.store'), [
            'nama_komunitas'   => '',
            'wilayah'          => '',
            'status_komunitas' => 'status_tidak_valid',
        ]);

        $response->assertSessionHasErrors([
            'nama_komunitas',
            'wilayah',
            'status_komunitas',
        ]);
    }

    public function test_admin_dapat_membuka_halaman_edit_komunitas(): void
    {
        $komunitas = $this->buatKomunitas([
            'nama_komunitas' => 'Komunitas Sebelum Diedit',
        ]);

        $response = $this->get(route('adminkomunitas.edit', $komunitas->id_komunitas));

        $response->assertStatus(200);
        $response->assertSee('Edit komunitas');
        $response->assertSee('Komunitas Sebelum Diedit');
    }

    public function test_admin_dapat_memperbarui_data_komunitas(): void
    {
        $komunitas = $this->buatKomunitas([
            'nama_komunitas'   => 'Komunitas Lama',
            'wilayah'          => 'Bandung',
            'status_komunitas' => 'aktif',
        ]);

        $response = $this->put(route('adminkomunitas.update', $komunitas->id_komunitas), [
            'nama_komunitas'   => 'Komunitas Baru Diperbarui',
            'deskripsi'        => 'Deskripsi terbaru.',
            'wilayah'          => 'Kabupaten Garut',
            'kontak'           => 'Kontak Baru',
            'status_komunitas' => 'nonaktif',
        ]);

        $response->assertRedirect(route('adminkomunitas.index'));
        $this->assertDatabaseHas('komunitas_perempuan', [
            'id_komunitas'     => $komunitas->id_komunitas,
            'nama_komunitas'   => 'Komunitas Baru Diperbarui',
            'wilayah'          => 'Kabupaten Garut',
            'status_komunitas' => 'nonaktif',
        ]);
    }

    public function test_admin_dapat_menghapus_komunitas(): void
    {
        $komunitas = $this->buatKomunitas([
            'nama_komunitas' => 'Komunitas Akan Dihapus',
        ]);

        $response = $this->delete(route('adminkomunitas.destroy', $komunitas->id_komunitas));

        $response->assertRedirect(route('adminkomunitas.index'));
        $this->assertDatabaseMissing('komunitas_perempuan', [
            'id_komunitas' => $komunitas->id_komunitas,
        ]);
    }

    public function test_admin_dapat_melihat_daftar_komunitas_untuk_permintaan_anggota(): void
    {
        $komunitas = $this->buatKomunitas([
            'nama_komunitas' => 'Komunitas Antrean Permintaan',
        ]);
        $pengguna = $this->buatPengguna();

        KeanggotaanKomunitas::create([
            'id_komunitas'       => $komunitas->id_komunitas,
            'id_pengguna'        => $pengguna->id_pengguna,
            'status_keanggotaan' => 'menunggu',
        ]);

        $response = $this->get(route('adminkomunitas.permintaan.semua'));

        $response->assertStatus(200);
        $response->assertSee('Komunitas Antrean Permintaan');
        $response->assertSee('1 permintaan');
    }

    public function test_admin_dapat_melihat_detail_permintaan_anggota_dengan_kode_alias(): void
    {
        $komunitas = $this->buatKomunitas([
            'nama_komunitas' => 'Komunitas Detail Permintaan',
        ]);
        $pengguna = $this->buatPengguna();

        $keanggotaan = KeanggotaanKomunitas::create([
            'id_komunitas'       => $komunitas->id_komunitas,
            'id_pengguna'        => $pengguna->id_pengguna,
            'status_keanggotaan' => 'menunggu',
        ]);

        $aliasCode = 'K-' . str_pad($keanggotaan->id_keanggotaan, 4, '0', STR_PAD_LEFT);

        $response = $this->get(route('adminkomunitas.permintaan', $komunitas->id_komunitas));

        $response->assertStatus(200);
        $response->assertSee('Komunitas Detail Permintaan');
        $response->assertSee($aliasCode);
        $response->assertSee('Menunggu');
    }

    public function test_admin_dapat_menyetujui_permintaan_keanggotaan(): void
    {
        $komunitas = $this->buatKomunitas();
        $pengguna = $this->buatPengguna();

        $keanggotaan = KeanggotaanKomunitas::create([
            'id_komunitas'       => $komunitas->id_komunitas,
            'id_pengguna'        => $pengguna->id_pengguna,
            'status_keanggotaan' => 'menunggu',
        ]);

        $response = $this->from(route('adminkomunitas.permintaan', $komunitas->id_komunitas))
            ->patch(route('adminkomunitas.setujuiAnggota', $keanggotaan->id_keanggotaan));

        $response->assertRedirect(route('adminkomunitas.permintaan', $komunitas->id_komunitas));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('keanggotaan_komunitas', [
            'id_keanggotaan'     => $keanggotaan->id_keanggotaan,
            'status_keanggotaan' => 'aktif',
        ]);
    }

    public function test_admin_dapat_menolak_permintaan_keanggotaan_dengan_alasan(): void
    {
        $komunitas = $this->buatKomunitas();
        $pengguna = $this->buatPengguna();

        $keanggotaan = KeanggotaanKomunitas::create([
            'id_komunitas'       => $komunitas->id_komunitas,
            'id_pengguna'        => $pengguna->id_pengguna,
            'status_keanggotaan' => 'menunggu',
        ]);

        $response = $this->from(route('adminkomunitas.permintaan', $komunitas->id_komunitas))
            ->patch(route('adminkomunitas.tolakAnggota', $keanggotaan->id_keanggotaan), [
                'alasan_penolakan' => 'Kapasitas kelompok periode ini sudah penuh.',
                'pilihan_dukungan' => 'agenda',
            ]);

        $response->assertRedirect(route('adminkomunitas.permintaan', $komunitas->id_komunitas));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('keanggotaan_komunitas', [
            'id_keanggotaan'     => $keanggotaan->id_keanggotaan,
            'status_keanggotaan' => 'ditolak',
        ]);
    }

    public function test_penolakan_keanggotaan_gagal_jika_alasan_kosong(): void
    {
        $komunitas = $this->buatKomunitas();
        $pengguna = $this->buatPengguna();

        $keanggotaan = KeanggotaanKomunitas::create([
            'id_komunitas'       => $komunitas->id_komunitas,
            'id_pengguna'        => $pengguna->id_pengguna,
            'status_keanggotaan' => 'menunggu',
        ]);

        $response = $this->from(route('adminkomunitas.permintaan', $komunitas->id_komunitas))
            ->patch(route('adminkomunitas.tolakAnggota', $keanggotaan->id_keanggotaan), [
                'alasan_penolakan' => '',
            ]);

        $response->assertSessionHasErrors(['alasan_penolakan']);
        $this->assertDatabaseHas('keanggotaan_komunitas', [
            'id_keanggotaan'     => $keanggotaan->id_keanggotaan,
            'status_keanggotaan' => 'menunggu',
        ]);
    }
}
