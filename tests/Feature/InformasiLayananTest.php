<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\LayananBantuan;
use App\Models\Pengguna;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class InformasiLayananTest extends TestCase
{
    private Admin $admin;
    private Pengguna $pengguna;

    protected function setUp(): void
    {
        parent::setUp();
        config(['database.default' => 'sqlite', 'database.connections.sqlite.database' => ':memory:']);
        DB::purge('sqlite');
        $this->artisan('migrate')->assertExitCode(0);
        $akun = ['kata_sandi' => 'uji', 'nomor_hp' => 'dummy'];
        $this->admin = Admin::create($akun + ['nama_admin' => 'Admin', 'email' => 'admin@example.test']);
        $this->pengguna = Pengguna::create($akun + ['nama_pengguna' => 'Ayu Putri', 'email' => 'ayu@example.test']);
    }

    public function test_direktori_dan_kontak_hanya_menampilkan_data_aktif(): void
    {
        $url = route('pengguna.layanan.index');
        $this->get($url)->assertRedirect(route('login'));
        $this->actingAs($this->pengguna, 'web');
        $this->get($url)->assertOk()->assertSee('Informasi layanan bantuan belum tersedia');

        $data = [
            'id_admin' => $this->admin->getKey(), 'kategori_layanan' => 'Polisi',
            'alamat' => 'Jl. Contoh', 'nomor_telepon' => '081234567890', 'jam_operasional' => '24 jam',
            'deskripsi' => LayananBantuan::composeDeskripsi('Informasi contoh', ['wilayah' => 'Bandung']),
        ];
        $item = LayananBantuan::create(['nama_layanan' => 'Polisi Contoh'] + $data);
        $arsip = LayananBantuan::create(['nama_layanan' => 'Polisi Lama', 'status_layanan' => 'nonaktif'] + $data);
        LayananBantuan::create(['nama_layanan' => 'Konseling Contoh', 'kategori_layanan' => 'Konseling'] + $data);
        $this->get(route('pengguna.layanan.index', ['cari' => 'Polisi', 'wilayah' => 'Bandung', 'jam_operasional' => '24 jam']))
            ->assertOk()->assertSee('Polisi Contoh')->assertDontSee('Polisi Lama')->assertDontSee('Konseling Contoh');
        $this->get(route('pengguna.layanan.show', $item))->assertOk()->assertSee('Informasi contoh')
            ->assertDontSee('LAYANAN_META')->assertDontSee('081234567890')->assertDontSee('tel:', false);
        $this->get(route('pengguna.layanan.show', $arsip))->assertNotFound();
        $this->get(route('pengguna.layanan.darurat', ['provinsi' => 'Jawa Barat']))
            ->assertOk()->assertSee('Polisi Contoh')->assertDontSee('Konseling Contoh')->assertDontSee('Polisi Lama');
    }
}
