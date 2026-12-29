<?php

namespace Tests\Feature\User;

use App\Models\Admin;
use App\Models\KeanggotaanKomunitas;
use App\Models\KomunitasPerempuan;
use App\Models\Pengguna;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class KomunitasUserTest extends TestCase
{
    use DatabaseTransactions;

    private function buatPengguna(string $nama = 'Pengguna Uji Komunitas'): Pengguna
    {
        return Pengguna::create([
            'nama_pengguna' => $nama,
            'email'         => 'user.komunitas.' . uniqid() . '@amankan.test',
            'kata_sandi'    => Hash::make('password123'),
            'nomor_hp'      => '081234000111',
        ]);
    }

    private function buatKomunitas(array $overrides = []): KomunitasPerempuan
    {
        $admin = Admin::first() ?? Admin::create([
            'nama_admin' => 'Admin Uji',
            'email'      => 'admin.komunitas.user.' . uniqid() . '@amankan.test',
            'kata_sandi' => Hash::make('password123'),
            'nomor_hp'   => '081200000000',
        ]);

        return KomunitasPerempuan::create(array_merge([
            'id_admin'         => $admin->id_admin,
            'nama_komunitas'   => 'Komunitas User Uji ' . uniqid(),
            'deskripsi'        => 'Lingkar dukungan sebaya untuk pengujian pengguna.',
            'wilayah'          => 'Kota Bandung',
            'kontak'           => 'Koordinator Uji',
            'status_komunitas' => 'aktif',
        ], $overrides));
    }

    public function test_pengguna_dapat_melihat_daftar_komunitas_aktif(): void
    {
        $pengguna = $this->buatPengguna();
        $aktif = $this->buatKomunitas([
            'nama_komunitas'   => 'Komunitas Aktif Terlihat',
            'status_komunitas' => 'aktif',
        ]);
        $this->buatKomunitas([
            'nama_komunitas'   => 'Komunitas Nonaktif Tersembunyi',
            'status_komunitas' => 'nonaktif',
        ]);

        $response = $this->actingAs($pengguna, 'web')
            ->get(route('pengguna.komunitas.index'));

        $response->assertStatus(200);
        $response->assertSee($aktif->nama_komunitas);
        $response->assertDontSee('Komunitas Nonaktif Tersembunyi');
    }

    public function test_pengguna_dapat_melihat_detail_komunitas(): void
    {
        $pengguna = $this->buatPengguna();
        $komunitas = $this->buatKomunitas([
            'nama_komunitas' => 'Ruang Cerita Bandung',
            'deskripsi'      => 'Deskripsi lengkap komunitas ruang cerita.',
        ]);

        $response = $this->actingAs($pengguna, 'web')
            ->get(route('pengguna.komunitas.show', $komunitas->id_komunitas));

        $response->assertStatus(200);
        $response->assertSee('Ruang Cerita Bandung');
        $response->assertSee('Deskripsi lengkap komunitas ruang cerita.');
        $response->assertSee('Ajukan keanggotaan');
    }

    public function test_pengguna_dapat_membuka_halaman_form_ajukan_keanggotaan(): void
    {
        $pengguna = $this->buatPengguna();
        $komunitas = $this->buatKomunitas([
            'nama_komunitas' => 'Komunitas Tujuan Ajukan',
        ]);

        $responseUmum = $this->actingAs($pengguna, 'web')
            ->get(route('pengguna.komunitas.ajukan.semua'));
        $responseUmum->assertStatus(200);
        $responseUmum->assertSee('Formulir calon anggota');

        $responseSpesifik = $this->actingAs($pengguna, 'web')
            ->get(route('pengguna.komunitas.ajukan', $komunitas->id_komunitas));
        $responseSpesifik->assertStatus(200);
        $responseSpesifik->assertSee('Komunitas Tujuan Ajukan');
    }

    public function test_pengguna_dapat_mengajukan_keanggotaan_komunitas(): void
    {
        $pengguna = $this->buatPengguna('Nara Uji');
        $komunitas = $this->buatKomunitas([
            'nama_komunitas' => 'Komunitas Tujuan Bergabung',
        ]);

        $response = $this->actingAs($pengguna, 'web')
            ->post(route('pengguna.komunitas.join', $komunitas->id_komunitas), [
                'nama_panggilan'   => 'Nara',
                'wilayah_domisili' => 'Kota Bandung',
                'alasan_bergabung' => 'Ingin belajar mengenali batas sehat bersama teman sebaya.',
                'setuju_privasi'   => '1',
            ]);

        $response->assertRedirect(route('pengguna.komunitas.saya'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('keanggotaan_komunitas', [
            'id_pengguna'        => $pengguna->id_pengguna,
            'id_komunitas'       => $komunitas->id_komunitas,
            'status_keanggotaan' => 'menunggu',
        ]);
    }

    public function test_validasi_gagal_saat_mengajukan_keanggotaan_tanpa_isian_wajib(): void
    {
        $pengguna = $this->buatPengguna();
        $komunitas = $this->buatKomunitas();

        $response = $this->actingAs($pengguna, 'web')
            ->post(route('pengguna.komunitas.join', $komunitas->id_komunitas), [
                'nama_panggilan'   => '',
                'wilayah_domisili' => '',
                'alasan_bergabung' => 'Hi',
            ]);

        $response->assertSessionHasErrors([
            'nama_panggilan',
            'wilayah_domisili',
            'alasan_bergabung',
            'setuju_privasi',
        ]);
    }

    public function test_pengguna_tidak_dapat_mengajukan_ulang_jika_sudah_aktif_atau_menunggu(): void
    {
        $pengguna = $this->buatPengguna();
        $komunitas = $this->buatKomunitas();

        KeanggotaanKomunitas::create([
            'id_pengguna'        => $pengguna->id_pengguna,
            'id_komunitas'       => $komunitas->id_komunitas,
            'status_keanggotaan' => 'aktif',
        ]);

        $response = $this->actingAs($pengguna, 'web')
            ->from(route('pengguna.komunitas.ajukan', $komunitas->id_komunitas))
            ->post(route('pengguna.komunitas.join', $komunitas->id_komunitas), [
                'nama_panggilan'   => 'Nara',
                'wilayah_domisili' => 'Bandung',
                'alasan_bergabung' => 'Ingin bergabung kembali.',
                'setuju_privasi'   => '1',
            ]);

        $response->assertRedirect(route('pengguna.komunitas.ajukan', $komunitas->id_komunitas));
        $response->assertSessionHas('error');
    }

    public function test_pengguna_dapat_mengajukan_ulang_jika_sebelumnya_ditolak(): void
    {
        $pengguna = $this->buatPengguna();
        $komunitas = $this->buatKomunitas();

        $keanggotaan = KeanggotaanKomunitas::create([
            'id_pengguna'        => $pengguna->id_pengguna,
            'id_komunitas'       => $komunitas->id_komunitas,
            'status_keanggotaan' => 'ditolak',
        ]);

        $response = $this->actingAs($pengguna, 'web')
            ->post(route('pengguna.komunitas.join', $komunitas->id_komunitas), [
                'nama_panggilan'   => 'Nara',
                'wilayah_domisili' => 'Bandung',
                'alasan_bergabung' => 'Ingin mencoba mendaftar lagi pada periode baru.',
                'setuju_privasi'   => '1',
            ]);

        $response->assertRedirect(route('pengguna.komunitas.saya'));
        $response->assertSessionHas('success');
        $this->assertDatabaseHas('keanggotaan_komunitas', [
            'id_keanggotaan'     => $keanggotaan->id_keanggotaan,
            'status_keanggotaan' => 'menunggu',
        ]);
    }

    public function test_pengguna_dapat_melihat_halaman_komunitas_saya(): void
    {
        $pengguna = $this->buatPengguna('Nara Saya');
        $komunitas = $this->buatKomunitas([
            'nama_komunitas' => 'Komunitas Saya Terdaftar',
        ]);

        KeanggotaanKomunitas::create([
            'id_pengguna'        => $pengguna->id_pengguna,
            'id_komunitas'       => $komunitas->id_komunitas,
            'status_keanggotaan' => 'aktif',
        ]);

        $response = $this->actingAs($pengguna, 'web')
            ->get(route('pengguna.komunitas.saya'));

        $response->assertStatus(200);
        $response->assertSee('Komunitas saya');
        $response->assertSee('Komunitas Saya Terdaftar');
        $response->assertSee('Anggota');
    }

    public function test_pengguna_dapat_keluar_dari_komunitas(): void
    {
        $pengguna = $this->buatPengguna();
        $komunitas = $this->buatKomunitas();

        $keanggotaan = KeanggotaanKomunitas::create([
            'id_pengguna'        => $pengguna->id_pengguna,
            'id_komunitas'       => $komunitas->id_komunitas,
            'status_keanggotaan' => 'aktif',
        ]);

        $response = $this->actingAs($pengguna, 'web')
            ->delete(route('pengguna.komunitas.keluar', $keanggotaan->id_keanggotaan));

        $response->assertRedirect(route('pengguna.komunitas.saya'));
        $response->assertSessionHas('success');
        $this->assertDatabaseMissing('keanggotaan_komunitas', [
            'id_keanggotaan' => $keanggotaan->id_keanggotaan,
        ]);
    }
}
