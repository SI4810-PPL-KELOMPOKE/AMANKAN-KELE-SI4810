<?php

namespace Tests\Feature\JadwalKonsultasi;

use App\Models\Admin;
use App\Models\JadwalKonsultasi;
use App\Models\Pengguna;
use App\Models\PermintaanKonsultasi;
use App\Models\Psikolog;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

/**
 * UC-19 Pengelolaan Jadwal Konsultasi (Admin)
 */
class PengelolaanJadwalKonsultasiTest extends TestCase
{
    use DatabaseTransactions;

    private Admin $admin;
    private Psikolog $psikolog;
    private string $besok;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();

        $this->admin = Admin::create([
            'nama_admin' => 'Admin Uji',
            'email' => 'admin.uji.' . uniqid() . '@contoh.id',
            'kata_sandi' => Hash::make('rahasia'),
            'nomor_hp' => '0800000000',
        ]);
        $this->psikolog = Psikolog::create([
            'nama_psikolog' => 'Psikolog Jadwal Uji, M.Psi.',
            'email' => 'psikolog.uji.' . uniqid() . '@contoh.id',
            'kata_sandi' => Hash::make('rahasia'),
            'nomor_hp' => '0800000001',
            'spesialisasi' => 'Uji',
        ]);
        $this->besok = Carbon::tomorrow()->toDateString();
    }

    private function data(array $ubah = []): array
    {
        return array_merge([
            'id_psikolog' => $this->psikolog->id_psikolog,
            'tanggal_konsultasi' => $this->besok,
            'waktu_mulai' => '10:00',
            'waktu_selesai' => '10:50',
            'kapasitas' => 1,
            'status_jadwal' => 'tersedia',
        ], $ubah);
    }

    private function buatJadwal(array $ubah = []): JadwalKonsultasi
    {
        return JadwalKonsultasi::create(array_merge([
            'id_admin' => $this->admin->id_admin,
            'id_psikolog' => $this->psikolog->id_psikolog,
            'tanggal_konsultasi' => $this->besok,
            'waktu_mulai' => '10:00:00',
            'waktu_selesai' => '10:50:00',
            'kapasitas' => 1,
            'status_jadwal' => 'tersedia',
        ], $ubah));
    }

    private function buatPermintaan(JadwalKonsultasi $jadwal, string $status = 'menunggu'): PermintaanKonsultasi
    {
        $pengguna = Pengguna::create([
            'nama_pengguna' => 'Pengguna Uji',
            'email' => 'pengguna.uji.' . uniqid() . '@contoh.id',
            'kata_sandi' => Hash::make('rahasia'),
            'nomor_hp' => '0811111111',
        ]);

        return PermintaanKonsultasi::create([
            'id_pengguna' => $pengguna->id_pengguna,
            'id_jadwal' => $jadwal->id_jadwal,
            'jenis_konsultasi' => 'online',
            'deskripsi_konsultasi' => 'Topik uji',
            'status_permintaan' => $status,
        ]);
    }

    public function test_halaman_daftar_jadwal_menampilkan_jadwal_pekan_ini(): void
    {
        $this->buatJadwal();

        $this->actingAs($this->admin, 'admin')
            ->get(route('admin.jadwal.index', ['pekan' => $this->besok, 'hari' => $this->besok]))
            ->assertOk()
            ->assertSee('Jadwal konsultasi')
            ->assertSee('Psikolog Jadwal Uji, M.Psi.')
            ->assertSee('10.00–10.50');
    }

    public function test_halaman_tambah_jadwal(): void
    {
        $this->actingAs($this->admin, 'admin')
            ->get(route('admin.jadwal.create'))
            ->assertOk()
            ->assertSee('Tambah jadwal konsultasi');
    }

    public function test_admin_dapat_menambah_jadwal(): void
    {
        $this->actingAs($this->admin, 'admin')
            ->post(route('admin.jadwal.store'), $this->data())
            ->assertRedirect()
            ->assertSessionHas('success');

        $this->assertDatabaseHas('jadwal_konsultasi', [
            'id_psikolog' => $this->psikolog->id_psikolog,
            'id_admin' => $this->admin->id_admin,
            'waktu_mulai' => '10:00:00',
            'waktu_selesai' => '10:50:00',
            'status_jadwal' => 'tersedia',
        ]);
    }

    public function test_validasi_form_kosong(): void
    {
        $this->actingAs($this->admin, 'admin')
            ->post(route('admin.jadwal.store'), [])
            ->assertSessionHasErrors(['id_psikolog', 'tanggal_konsultasi', 'waktu_mulai', 'waktu_selesai', 'kapasitas', 'status_jadwal']);
    }

    public function test_waktu_selesai_harus_setelah_waktu_mulai(): void
    {
        $this->actingAs($this->admin, 'admin')
            ->post(route('admin.jadwal.store'), $this->data(['waktu_mulai' => '11:00', 'waktu_selesai' => '10:00']))
            ->assertSessionHasErrors('waktu_selesai');
    }

    public function test_tanggal_lampau_ditolak(): void
    {
        $this->actingAs($this->admin, 'admin')
            ->post(route('admin.jadwal.store'), $this->data(['tanggal_konsultasi' => Carbon::yesterday()->toDateString()]))
            ->assertSessionHasErrors('tanggal_konsultasi');
    }

    public function test_jadwal_bentrok_ditolak(): void
    {
        $this->buatJadwal(); // 10:00-10:50

        $this->actingAs($this->admin, 'admin')
            ->post(route('admin.jadwal.store'), $this->data(['waktu_mulai' => '10:30', 'waktu_selesai' => '11:20']))
            ->assertSessionHasErrors('waktu_mulai');

        $this->assertSame(1, JadwalKonsultasi::where('id_psikolog', $this->psikolog->id_psikolog)->count());
    }

    public function test_jadwal_berurutan_tanpa_irisan_diterima(): void
    {
        $this->buatJadwal(); // 10:00-10:50

        $this->actingAs($this->admin, 'admin')
            ->post(route('admin.jadwal.store'), $this->data(['waktu_mulai' => '10:50', 'waktu_selesai' => '11:40']))
            ->assertSessionHasNoErrors();

        $this->assertSame(2, JadwalKonsultasi::where('id_psikolog', $this->psikolog->id_psikolog)->count());
    }

    public function test_jadwal_dibatalkan_tidak_dianggap_bentrok(): void
    {
        $this->buatJadwal(['status_jadwal' => 'dibatalkan']);

        $this->actingAs($this->admin, 'admin')
            ->post(route('admin.jadwal.store'), $this->data())
            ->assertSessionHasNoErrors();
    }

    public function test_admin_dapat_mengubah_jadwal(): void
    {
        $jadwal = $this->buatJadwal();

        $this->actingAs($this->admin, 'admin')
            ->put(route('admin.jadwal.update', $jadwal->id_jadwal), $this->data(['waktu_mulai' => '13:00', 'waktu_selesai' => '13:50', 'kapasitas' => 2]))
            ->assertSessionHasNoErrors()
            ->assertSessionHas('success');

        $jadwal->refresh();
        $this->assertSame('13:00:00', $jadwal->waktu_mulai);
        $this->assertSame(2, (int) $jadwal->kapasitas);
    }

    public function test_ubah_jadwal_tidak_bentrok_dengan_dirinya_sendiri(): void
    {
        $jadwal = $this->buatJadwal();

        $this->actingAs($this->admin, 'admin')
            ->put(route('admin.jadwal.update', $jadwal->id_jadwal), $this->data(['kapasitas' => 3]))
            ->assertSessionHasNoErrors();
    }

    public function test_kapasitas_tidak_boleh_kurang_dari_permintaan_aktif(): void
    {
        $jadwal = $this->buatJadwal(['kapasitas' => 2]);
        $this->buatPermintaan($jadwal);
        $this->buatPermintaan($jadwal, 'disetujui');

        $this->actingAs($this->admin, 'admin')
            ->put(route('admin.jadwal.update', $jadwal->id_jadwal), $this->data(['kapasitas' => 1]))
            ->assertSessionHasErrors('kapasitas');

        $this->assertSame(2, (int) $jadwal->fresh()->kapasitas);
    }

    public function test_tidak_bisa_membatalkan_jadwal_yang_punya_permintaan_aktif(): void
    {
        $jadwal = $this->buatJadwal();
        $this->buatPermintaan($jadwal);

        $this->actingAs($this->admin, 'admin')
            ->put(route('admin.jadwal.update', $jadwal->id_jadwal), $this->data(['status_jadwal' => 'dibatalkan']))
            ->assertSessionHasErrors('status_jadwal');
    }

    public function test_admin_dapat_menghapus_jadwal_tanpa_permintaan(): void
    {
        $jadwal = $this->buatJadwal();

        $this->actingAs($this->admin, 'admin')
            ->delete(route('admin.jadwal.destroy', $jadwal->id_jadwal))
            ->assertSessionHas('success');

        $this->assertNull(JadwalKonsultasi::find($jadwal->id_jadwal));
    }

    public function test_jadwal_yang_punya_permintaan_tidak_dapat_dihapus(): void
    {
        $jadwal = $this->buatJadwal();
        $this->buatPermintaan($jadwal, 'selesai');

        $this->actingAs($this->admin, 'admin')
            ->delete(route('admin.jadwal.destroy', $jadwal->id_jadwal))
            ->assertSessionHas('error');

        $this->assertNotNull(JadwalKonsultasi::find($jadwal->id_jadwal));
    }

    public function test_admin_belum_login_tidak_bisa_membuka_jadwal(): void
    {
        $this->get(route('admin.jadwal.index'))->assertRedirect();
        $this->post(route('admin.jadwal.store'), $this->data())->assertRedirect();

        $this->assertSame(0, JadwalKonsultasi::where('id_psikolog', $this->psikolog->id_psikolog)->count());
    }

    public function test_dashboard_admin_punya_link_ke_jadwal_konsultasi(): void
    {
        $jadwal = $this->buatJadwal();
        $this->buatPermintaan($jadwal, 'disetujui');

        $this->actingAs($this->admin, 'admin')
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee(route('admin.jadwal.index'), false)
            ->assertSee(route('admin.jadwal.create'), false);
    }
}
