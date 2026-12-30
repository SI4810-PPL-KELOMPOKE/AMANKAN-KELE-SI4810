<?php

namespace Tests\Feature\Konsultasi;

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
 * USR-02 Pendaftaran Konsultasi dan Pendampingan
 */
class PendaftaranKonsultasiTest extends TestCase
{
    use DatabaseTransactions;

    private Pengguna $pengguna;
    private Psikolog $psikolog;
    private JadwalKonsultasi $jadwal;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();

        $admin = Admin::create([
            'nama_admin' => 'Admin Uji',
            'email' => 'admin.uji.' . uniqid() . '@contoh.id',
            'kata_sandi' => Hash::make('rahasia'),
            'nomor_hp' => '0800000000',
        ]);

        $this->psikolog = Psikolog::create([
            'nama_psikolog' => 'Psikolog Uji, M.Psi.',
            'email' => 'psikolog.uji.' . uniqid() . '@contoh.id',
            'kata_sandi' => Hash::make('rahasia'),
            'nomor_hp' => '0800000001',
            'spesialisasi' => 'Spesialisasi Uji',
        ]);

        $this->pengguna = $this->buatPengguna('Nara Uji');

        $this->jadwal = $this->buatJadwal($admin->id_admin, Carbon::tomorrow());
    }

    private function buatPengguna(string $nama): Pengguna
    {
        return Pengguna::create([
            'nama_pengguna' => $nama,
            'email' => 'pengguna.uji.' . uniqid() . '@contoh.id',
            'kata_sandi' => Hash::make('rahasia'),
            'nomor_hp' => '0811111111',
        ]);
    }

    private function buatJadwal(int $idAdmin, Carbon $tanggal, int $kapasitas = 1, string $status = 'tersedia'): JadwalKonsultasi
    {
        return JadwalKonsultasi::create([
            'id_admin' => $idAdmin,
            'id_psikolog' => $this->psikolog->id_psikolog,
            'tanggal_konsultasi' => $tanggal->toDateString(),
            'waktu_mulai' => '10:00:00',
            'waktu_selesai' => '10:50:00',
            'kapasitas' => $kapasitas,
            'status_jadwal' => $status,
        ]);
    }

    private function dataValid(array $ubah = []): array
    {
        return array_merge([
            'id_jadwal' => $this->jadwal->id_jadwal,
            'nama_panggilan' => 'Nara',
            'topik' => 'Relasi dan pengelolaan emosi',
            'deskripsi' => 'Ingin belajar mengelola emosi.',
            'jenis_konsultasi' => 'online',
            'persetujuan' => '1',
        ], $ubah);
    }

    public function test_halaman_daftar_psikolog_tampil(): void
    {
        $this->actingAs($this->pengguna, 'web')
            ->get(route('pengguna.konsultasi.index'))
            ->assertOk()
            ->assertSee('Ada ruang untuk ceritamu.')
            ->assertSee('Psikolog Uji, M.Psi.');
    }

    public function test_halaman_profil_psikolog_menampilkan_jadwal_tersedia(): void
    {
        $this->actingAs($this->pengguna, 'web')
            ->get(route('pengguna.konsultasi.psikolog', $this->psikolog->id_psikolog))
            ->assertOk()
            ->assertSee('1. Pilih jadwal tersedia')
            ->assertSee('10.00–10.50')
            ->assertSee('Ajukan konsultasi');
    }

    public function test_jadwal_yang_sudah_lewat_tidak_ditampilkan(): void
    {
        $this->jadwal->update(['tanggal_konsultasi' => Carbon::yesterday()->toDateString()]);

        $this->actingAs($this->pengguna, 'web')
            ->get(route('pengguna.konsultasi.psikolog', $this->psikolog->id_psikolog))
            ->assertOk()
            ->assertSee('Jadwal belum tersedia')
            ->assertDontSee('Ajukan konsultasi');
    }

    public function test_pengguna_berhasil_mengajukan_konsultasi(): void
    {
        $response = $this->actingAs($this->pengguna, 'web')
            ->post(route('pengguna.konsultasi.store'), $this->dataValid());

        $permintaan = PermintaanKonsultasi::where('id_pengguna', $this->pengguna->id_pengguna)->first();

        $this->assertNotNull($permintaan);
        $this->assertSame('menunggu', $permintaan->status_permintaan);
        $this->assertSame('online', $permintaan->jenis_konsultasi);
        $this->assertStringStartsWith('Relasi dan pengelolaan emosi', $permintaan->deskripsi_konsultasi);

        $response->assertRedirect(route('pengguna.konsultasi.detail', $permintaan->id_permintaan));
        $response->assertSessionHas('success');

        // Kapasitas 1 terisi -> jadwal menjadi penuh
        $this->assertSame('penuh', $this->jadwal->fresh()->status_jadwal);
    }

    public function test_validasi_form_kosong(): void
    {
        $this->actingAs($this->pengguna, 'web')
            ->post(route('pengguna.konsultasi.store'), [])
            ->assertSessionHasErrors([
                'id_jadwal',
                'nama_panggilan',
                'topik',
                'jenis_konsultasi',
                'persetujuan',
            ]);

        $this->assertSame(0, PermintaanKonsultasi::where('id_pengguna', $this->pengguna->id_pengguna)->count());
    }

    public function test_topik_di_luar_pilihan_ditolak(): void
    {
        $this->actingAs($this->pengguna, 'web')
            ->post(route('pengguna.konsultasi.store'), $this->dataValid(['topik' => 'Topik asal']))
            ->assertSessionHasErrors('topik');
    }

    public function test_tidak_bisa_mengajukan_jadwal_yang_kuotanya_penuh(): void
    {
        $penggunaLain = $this->buatPengguna('Pengguna Lain');
        PermintaanKonsultasi::create([
            'id_pengguna' => $penggunaLain->id_pengguna,
            'id_jadwal' => $this->jadwal->id_jadwal,
            'jenis_konsultasi' => 'online',
            'deskripsi_konsultasi' => 'Topik lain',
            'status_permintaan' => 'disetujui',
        ]);

        $this->actingAs($this->pengguna, 'web')
            ->from(route('pengguna.konsultasi.psikolog', $this->psikolog->id_psikolog))
            ->post(route('pengguna.konsultasi.store'), $this->dataValid())
            ->assertRedirect(route('pengguna.konsultasi.psikolog', $this->psikolog->id_psikolog))
            ->assertSessionHas('error');

        $this->assertSame(0, PermintaanKonsultasi::where('id_pengguna', $this->pengguna->id_pengguna)->count());
    }

    public function test_tidak_bisa_mengajukan_dua_kali_pada_jadwal_yang_sama(): void
    {
        $jadwalBesar = $this->buatJadwal($this->jadwal->id_admin, Carbon::tomorrow()->addDay(), 3);

        $this->actingAs($this->pengguna, 'web')
            ->post(route('pengguna.konsultasi.store'), $this->dataValid(['id_jadwal' => $jadwalBesar->id_jadwal]));
        $this->actingAs($this->pengguna, 'web')
            ->post(route('pengguna.konsultasi.store'), $this->dataValid(['id_jadwal' => $jadwalBesar->id_jadwal]))
            ->assertSessionHas('error');

        $this->assertSame(1, PermintaanKonsultasi::where('id_pengguna', $this->pengguna->id_pengguna)->count());
    }

    public function test_konsultasi_saya_hanya_menampilkan_milik_pengguna(): void
    {
        $penggunaLain = $this->buatPengguna('Pengguna Lain');
        $milikLain = PermintaanKonsultasi::create([
            'id_pengguna' => $penggunaLain->id_pengguna,
            'id_jadwal' => $this->jadwal->id_jadwal,
            'jenis_konsultasi' => 'online',
            'deskripsi_konsultasi' => 'Topik lain',
            'status_permintaan' => 'menunggu',
        ]);
        $milikSendiri = PermintaanKonsultasi::create([
            'id_pengguna' => $this->pengguna->id_pengguna,
            'id_jadwal' => $this->jadwal->id_jadwal,
            'jenis_konsultasi' => 'online',
            'deskripsi_konsultasi' => 'Topik saya',
            'status_permintaan' => 'menunggu',
        ]);

        $this->actingAs($this->pengguna, 'web')
            ->get(route('pengguna.konsultasi.saya'))
            ->assertOk()
            ->assertSee($milikSendiri->kode)
            ->assertDontSee($milikLain->kode);

        // Detail milik orang lain tidak bisa dibuka
        $this->actingAs($this->pengguna, 'web')
            ->get(route('pengguna.konsultasi.detail', $milikLain->id_permintaan))
            ->assertNotFound();
    }

    public function test_pengguna_dapat_membatalkan_dan_slot_dilepas(): void
    {
        $this->actingAs($this->pengguna, 'web')
            ->post(route('pengguna.konsultasi.store'), $this->dataValid());
        $permintaan = PermintaanKonsultasi::where('id_pengguna', $this->pengguna->id_pengguna)->firstOrFail();
        $this->assertSame('penuh', $this->jadwal->fresh()->status_jadwal);

        $this->actingAs($this->pengguna, 'web')
            ->patch(route('pengguna.konsultasi.batal', $permintaan->id_permintaan))
            ->assertRedirect(route('pengguna.konsultasi.detail', $permintaan->id_permintaan))
            ->assertSessionHas('success');

        $this->assertSame('dibatalkan', $permintaan->fresh()->status_permintaan);
        $this->assertSame('tersedia', $this->jadwal->fresh()->status_jadwal);
    }

    public function test_konsultasi_selesai_tidak_dapat_dibatalkan(): void
    {
        $permintaan = PermintaanKonsultasi::create([
            'id_pengguna' => $this->pengguna->id_pengguna,
            'id_jadwal' => $this->jadwal->id_jadwal,
            'jenis_konsultasi' => 'online',
            'deskripsi_konsultasi' => 'Topik saya',
            'status_permintaan' => 'selesai',
        ]);

        $this->actingAs($this->pengguna, 'web')
            ->patch(route('pengguna.konsultasi.batal', $permintaan->id_permintaan))
            ->assertSessionHas('error');

        $this->assertSame('selesai', $permintaan->fresh()->status_permintaan);
    }

    public function test_pengguna_belum_login_diarahkan_ke_halaman_masuk(): void
    {
        $this->get(route('pengguna.konsultasi.index'))
            ->assertRedirect(route('login'));
    }
}
