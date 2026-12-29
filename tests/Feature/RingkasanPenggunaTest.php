<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Pengguna;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class RingkasanPenggunaTest extends TestCase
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

    public function test_tamu_dan_sesi_simulasi_tidak_membaca_riwayat_pengguna(): void
    {
        $url = route('pengguna.dashboard');
        $this->get($url)->assertRedirect(route('login'));
        $this->laporan($this->pengguna->getKey());
        $this->withSession(['pengguna_simulasi' => [
            'nama_pengguna' => 'Simulasi', 'id_pengguna' => $this->pengguna->getKey(),
        ]])->get($url)->assertOk()->assertViewHas('laporanAktifCount', 0)
            ->assertViewHas('laporanTerbaru', null)->assertDontSee('AMK-2026-');
    }

    public function test_ringkasan_hanya_menampilkan_milik_sendiri_dan_jadwal_terdekat(): void
    {
        $lain = Pengguna::create([
            'nama_pengguna' => 'Pengguna Lain', 'email' => 'lain@example.test',
            'kata_sandi' => 'uji', 'nomor_hp' => 'dummy',
        ]);
        $this->laporan($lain->getKey());
        $this->actingAs($this->pengguna, 'web');
        $url = route('pengguna.dashboard');
        $this->get($url)->assertOk()->assertSee('Halo, Ayu')->assertSee('Belum ada laporan yang dikirim')
            ->assertSee('Belum ada pendaftaran program aktif')->assertSee('Belum ada jadwal konsultasi mendatang')
            ->assertDontSee('Dina Prameswari')->assertViewHas('laporanAktifCount', 0);

        $this->laporan($this->pengguna->getKey());
        $psikolog = DB::table('psikolog')->insertGetId([
            'nama_psikolog' => 'Psikolog Contoh', 'spesialisasi' => 'Klinis', 'email' => 'tes@example.test',
            'kata_sandi' => 'uji', 'nomor_hp' => 'dummy',
        ]);
        foreach ([1, 3, -1, 0] as $hari) {
            $jadwal = DB::table('jadwal_konsultasi')->insertGetId([
                'id_admin' => $this->admin->getKey(), 'id_psikolog' => $psikolog,
                'tanggal_konsultasi' => now('Asia/Jakarta')->addDays($hari)->toDateString(),
                'waktu_mulai' => '10:00:00', 'waktu_selesai' => '10:50:00',
                'status_jadwal' => $hari === 0 ? 'dibatalkan' : 'tersedia',
            ]);
            DB::table('permintaan_konsultasi')->insert([
                'id_pengguna' => $this->pengguna->getKey(), 'id_jadwal' => $jadwal, 'jenis_konsultasi' => 'online',
            ]);
        }
        $program = DB::table('program_pemberdayaan')->insertGetId([
            'id_admin' => $this->admin->getKey(), 'nama_program' => 'Kelas Uji', 'jenis_program' => 'Pelatihan',
            'fasilitator' => 'Contoh', 'deskripsi' => 'Kelas', 'syarat_peserta' => 'Umum',
            'tanggal_mulai' => '2027-01-01', 'tanggal_selesai' => '2027-01-01', 'waktu_mulai' => '08:00',
            'waktu_selesai' => '10:00', 'metode_program' => 'daring', 'tenggat_pendaftaran' => '2026-12-30 12:00:00',
        ]);
        DB::table('pendaftaran_program')->insert([
            'id_program' => $program, 'id_pengguna' => $this->pengguna->getKey(), 'tanggal_daftar' => now(),
            'wilayah_domisili' => 'Bandung', 'status_pendaftaran' => 'diterima',
        ]);

        $this->get($url)->assertOk()->assertViewHas('laporanAktifCount', 1)
            ->assertViewHas('konsultasiBerikutnya', fn ($item) => $item->id_jadwal === 1)
            ->assertSee('Psikolog Contoh')->assertSee('Kelas Uji')->assertViewHas('programDiterimaCount', 1)
            ->assertSee('Diproses')->assertDontSee('Isi rahasia');
    }

    private function laporan(int $id): void
    {
        DB::table('laporan_kekerasan')->insert([
            'id_pengguna' => $id, 'jenis_kekerasan' => 'Lainnya', 'tanggal_kejadian' => '2026-11-01',
            'tanggal_laporan' => '2026-11-01 10:00:00', 'lokasi_kejadian' => 'Uji',
            'kronologi' => 'Isi rahasia', 'status_laporan' => 'diproses',
        ]);
    }
}
