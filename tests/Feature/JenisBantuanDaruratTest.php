<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\BantuanDarurat;
use App\Models\Pengguna;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class JenisBantuanDaruratTest extends TestCase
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

    public function test_hanya_admin_bisa_mengelola_jenis_dan_pengguna_melihat_yang_aktif(): void
    {
        $url = route('admin.jenis-bantuan-darurat.index');
        $this->get($url)->assertRedirect(route('login'));
        $this->actingAs($this->pengguna, 'web')->post($url)->assertRedirect(route('login'));
        $this->actingAs($this->admin, 'admin');
        $this->get(route('admin.jenis-bantuan-darurat.create'))->assertOk();
        $data = ['nama_bantuan' => 'Medis Contoh', 'nomor_darurat' => 'DUMMY-MD-01 **01', 'status_bantuan' => 'aktif'];
        $this->post($url, ['nomor_darurat' => '081234567890'] + $data)->assertSessionHasErrors('nomor_darurat');
        $this->post($url, $data)->assertRedirect($url);
        $this->post($url, $data)->assertSessionHasErrors('nama_bantuan');
        $jenis = BantuanDarurat::sole();
        $this->get($url)->assertOk()->assertSee('Medis Contoh');
        $this->get($url.'?status=nonaktif')->assertOk()->assertDontSee('Medis Contoh');
        $this->get($url.'?cari=Medis')->assertOk()->assertSee('Medis Contoh');
        $this->get(route('admin.jenis-bantuan-darurat.edit', $jenis))->assertOk();
        $this->get(route('pengguna.layanan.darurat'))->assertOk()->assertSee('Medis Contoh');
        $aksi = route('admin.jenis-bantuan-darurat.update', $jenis);
        $this->put($aksi, ['status_bantuan' => 'nonaktif'] + $data)->assertRedirect($url);
        $this->get(route('pengguna.layanan.darurat'))->assertDontSee('Medis Contoh');
        $this->delete($aksi)->assertSessionHasErrors('konfirmasi');
        $this->delete($aksi, ['konfirmasi' => 1])->assertRedirect($url);
        $this->assertDatabaseCount('bantuan_darurat', 0);
    }

    public function test_jenis_dengan_pengajuan_tidak_dihapus(): void
    {
        $this->actingAs($this->admin, 'admin');
        $id = DB::table('bantuan_darurat')->insertGetId([
            'nama_bantuan' => 'Medis', 'nomor_darurat' => 'DUMMY-MD-01 **01', 'id_admin' => $this->admin->getKey(),
        ]);
        DB::table('pengajuan_darurat')->insert([
            'id_bantuan_darurat' => $id, 'id_pengguna' => $this->pengguna->getKey(),
            'deskripsi_kejadian' => 'Contoh', 'lokasi_kejadian' => 'Simulasi', 'nomor_kontak' => 'dummy',
        ]);
        $this->delete(route('admin.jenis-bantuan-darurat.destroy', $id), ['konfirmasi' => 1])->assertSessionHas('error');
        $this->assertDatabaseCount('bantuan_darurat', 1);
    }
}
