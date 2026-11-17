<?php

namespace Tests\Feature\CatatanKonsultasi;

use App\Models\Admin;
use App\Models\CatatanKonsultasi;
use App\Models\JadwalKonsultasi;
use App\Models\Pengguna;
use App\Models\PermintaanKonsultasi;
use App\Models\Psikolog;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

/**
 * Pengelolaan Catatan Konsultasi Psikologis (UC-24)
 */
class PengelolaanCatatanKonsultasiTest extends TestCase
{
    use DatabaseTransactions;

    private Psikolog $psikolog;
    private Psikolog $psikologLain;
    private PermintaanKonsultasi $sesiSelesai;
    private PermintaanKonsultasi $sesiLain;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();

        // Guard psikolog khusus pengujian (login psikolog belum ada di aplikasi)
        config([
            'auth.guards.psikolog' => ['driver' => 'session', 'provider' => 'psikologs'],
            'auth.providers.psikologs' => ['driver' => 'eloquent', 'model' => Psikolog::class],
        ]);

        $admin = Admin::create([
            'nama_admin' => 'Admin Uji',
            'email' => 'admin.uji.' . uniqid() . '@contoh.id',
            'kata_sandi' => Hash::make('rahasia'),
            'nomor_hp' => '0800000000',
        ]);
        $pengguna = Pengguna::create([
            'nama_pengguna' => 'Pengguna Uji',
            'email' => 'pengguna.uji.' . uniqid() . '@contoh.id',
            'kata_sandi' => Hash::make('rahasia'),
            'nomor_hp' => '0811111111',
        ]);

        $this->psikolog = $this->buatPsikolog('Psikolog Uji, M.Psi.');
        $this->psikologLain = $this->buatPsikolog('Psikolog Lain, M.Psi.');

        $this->sesiSelesai = $this->buatSesi($admin, $pengguna, $this->psikolog, 'selesai');
        $this->sesiLain = $this->buatSesi($admin, $pengguna, $this->psikologLain, 'selesai');
    }

    private function buatPsikolog(string $nama): Psikolog
    {
        return Psikolog::create([
            'nama_psikolog' => $nama,
            'email' => 'psikolog.uji.' . uniqid() . '@contoh.id',
            'kata_sandi' => Hash::make('rahasia'),
            'nomor_hp' => '0800000001',
            'spesialisasi' => 'Uji',
        ]);
    }

    private function buatSesi(Admin $admin, Pengguna $pengguna, Psikolog $psikolog, string $status): PermintaanKonsultasi
    {
        $jadwal = JadwalKonsultasi::create([
            'id_admin' => $admin->id_admin,
            'id_psikolog' => $psikolog->id_psikolog,
            'tanggal_konsultasi' => Carbon::yesterday()->toDateString(),
            'waktu_mulai' => '10:00:00',
            'waktu_selesai' => '10:50:00',
            'kapasitas' => 1,
            'status_jadwal' => 'penuh',
        ]);

        return PermintaanKonsultasi::create([
            'id_pengguna' => $pengguna->id_pengguna,
            'id_jadwal' => $jadwal->id_jadwal,
            'jenis_konsultasi' => 'online',
            'deskripsi_konsultasi' => 'Topik uji',
            'status_permintaan' => $status,
        ]);
    }

    private function dataCatatan(array $ubah = []): array
    {
        return array_merge([
            'id_permintaan' => $this->sesiSelesai->id_permintaan,
            'observasi' => 'Pengguna hadir dan mengikuti percakapan.',
            'ringkasan' => 'Mengenali tanda awal ketegangan.',
            'intervensi' => 'Validasi emosi dan latihan napas.',
            'tindak_lanjut' => 'Tinjau latihan pada sesi berikutnya.',
            'persetujuan' => '1',
        ], $ubah);
    }

    private function buatCatatan(PermintaanKonsultasi $sesi, Psikolog $psikolog): CatatanKonsultasi
    {
        return CatatanKonsultasi::create([
            'id_permintaan' => $sesi->id_permintaan,
            'id_psikolog' => $psikolog->id_psikolog,
            'isi_catatan' => CatatanKonsultasi::susunIsi([
                'observasi' => 'Obs', 'ringkasan' => 'Ring', 'intervensi' => 'Int',
            ]),
            'tindak_lanjut' => 'Lanjut',
            'tanggal_catatan' => Carbon::today()->toDateString(),
        ]);
    }

    public function test_daftar_hanya_menampilkan_sesi_yang_ditugaskan(): void
    {
        $this->actingAs($this->psikolog, 'psikolog')
            ->get(route('psikolog.catatan.index'))
            ->assertOk()
            ->assertSee(CatatanKonsultasi::aliasSesi($this->sesiSelesai))
            ->assertDontSee(CatatanKonsultasi::aliasSesi($this->sesiLain))
            ->assertSee('Belum diisi');
    }

    public function test_halaman_tambah_menampilkan_sesi_selesai_tanpa_catatan(): void
    {
        $this->actingAs($this->psikolog, 'psikolog')
            ->get(route('psikolog.catatan.create'))
            ->assertOk()
            ->assertSee('Catatan sesi baru')
            ->assertSee(CatatanKonsultasi::kodeSesi($this->sesiSelesai));
    }

    public function test_psikolog_dapat_menambah_catatan(): void
    {
        $response = $this->actingAs($this->psikolog, 'psikolog')
            ->post(route('psikolog.catatan.store'), $this->dataCatatan());

        $catatan = CatatanKonsultasi::where('id_permintaan', $this->sesiSelesai->id_permintaan)->first();
        $this->assertNotNull($catatan);
        $this->assertSame($this->psikolog->id_psikolog, (int) $catatan->id_psikolog);
        $this->assertSame('Tinjau latihan pada sesi berikutnya.', $catatan->tindak_lanjut);

        $bagian = $catatan->bagianIsi();
        $this->assertSame('Pengguna hadir dan mengikuti percakapan.', $bagian['observasi']);
        $this->assertSame('Mengenali tanda awal ketegangan.', $bagian['ringkasan']);
        $this->assertSame('Validasi emosi dan latihan napas.', $bagian['intervensi']);

        $response->assertRedirect(route('psikolog.catatan.show', $catatan->id_catatan));
    }

    public function test_validasi_isian_wajib(): void
    {
        $this->actingAs($this->psikolog, 'psikolog')
            ->post(route('psikolog.catatan.store'), ['id_permintaan' => $this->sesiSelesai->id_permintaan])
            ->assertSessionHasErrors(['observasi', 'ringkasan', 'intervensi', 'tindak_lanjut', 'persetujuan']);

        $this->assertSame(0, CatatanKonsultasi::where('id_permintaan', $this->sesiSelesai->id_permintaan)->count());
    }

    public function test_tidak_bisa_menambah_catatan_untuk_sesi_orang_lain(): void
    {
        $this->actingAs($this->psikolog, 'psikolog')
            ->post(route('psikolog.catatan.store'), $this->dataCatatan(['id_permintaan' => $this->sesiLain->id_permintaan]))
            ->assertForbidden()
            ->assertSee('Kamu hanya dapat membuka sesi yang ditugaskan.');

        $this->assertSame(0, CatatanKonsultasi::where('id_permintaan', $this->sesiLain->id_permintaan)->count());
    }

    public function test_sesi_yang_sudah_punya_catatan_tidak_bisa_ditambah_lagi(): void
    {
        $catatan = $this->buatCatatan($this->sesiSelesai, $this->psikolog);

        $this->actingAs($this->psikolog, 'psikolog')
            ->post(route('psikolog.catatan.store'), $this->dataCatatan())
            ->assertRedirect(route('psikolog.catatan.edit', $catatan->id_catatan));

        $this->assertSame(1, CatatanKonsultasi::where('id_permintaan', $this->sesiSelesai->id_permintaan)->count());
    }

    public function test_melihat_catatan_sendiri_dan_ditolak_untuk_catatan_orang_lain(): void
    {
        $milikSendiri = $this->buatCatatan($this->sesiSelesai, $this->psikolog);
        $milikLain = $this->buatCatatan($this->sesiLain, $this->psikologLain);

        $this->actingAs($this->psikolog, 'psikolog')
            ->get(route('psikolog.catatan.show', $milikSendiri->id_catatan))
            ->assertOk()
            ->assertSee('Observasi &amp; ringkasan', false)
            ->assertSee('Lanjut');

        $this->actingAs($this->psikolog, 'psikolog')
            ->get(route('psikolog.catatan.show', $milikLain->id_catatan))
            ->assertForbidden()
            ->assertDontSee('Lanjut');
    }

    public function test_menyunting_catatan_wajib_alasan(): void
    {
        $catatan = $this->buatCatatan($this->sesiSelesai, $this->psikolog);

        $this->actingAs($this->psikolog, 'psikolog')
            ->put(route('psikolog.catatan.update', $catatan->id_catatan), $this->dataCatatan())
            ->assertSessionHasErrors('alasan_perubahan');

        $this->actingAs($this->psikolog, 'psikolog')
            ->put(route('psikolog.catatan.update', $catatan->id_catatan), $this->dataCatatan([
                'tindak_lanjut' => 'Rencana baru.',
                'alasan_perubahan' => 'Memperjelas rencana tindak lanjut.',
            ]))
            ->assertRedirect(route('psikolog.catatan.show', $catatan->id_catatan));

        $this->assertSame('Rencana baru.', $catatan->fresh()->tindak_lanjut);
    }

    public function test_menghapus_catatan_wajib_alasan(): void
    {
        $catatan = $this->buatCatatan($this->sesiSelesai, $this->psikolog);

        $this->actingAs($this->psikolog, 'psikolog')
            ->delete(route('psikolog.catatan.destroy', $catatan->id_catatan), [])
            ->assertSessionHasErrors('alasan_penghapusan');
        $this->assertNotNull($catatan->fresh());

        $this->actingAs($this->psikolog, 'psikolog')
            ->delete(route('psikolog.catatan.destroy', $catatan->id_catatan), ['alasan_penghapusan' => 'Catatan tersimpan ganda.'])
            ->assertRedirect(route('psikolog.catatan.index'));

        $this->assertNull($catatan->fresh());
        // Sesinya tetap ada
        $this->assertNotNull($this->sesiSelesai->fresh());
    }

    public function test_tidak_bisa_menghapus_catatan_orang_lain(): void
    {
        $milikLain = $this->buatCatatan($this->sesiLain, $this->psikologLain);

        $this->actingAs($this->psikolog, 'psikolog')
            ->delete(route('psikolog.catatan.destroy', $milikLain->id_catatan), ['alasan_penghapusan' => 'Coba hapus'])
            ->assertForbidden();

        $this->assertNotNull($milikLain->fresh());
    }

    public function test_catatan_lama_tanpa_format_tetap_terbaca(): void
    {
        $catatan = CatatanKonsultasi::create([
            'id_permintaan' => $this->sesiSelesai->id_permintaan,
            'id_psikolog' => $this->psikolog->id_psikolog,
            'isi_catatan' => 'Catatan lama dari dashboard.',
            'tindak_lanjut' => null,
            'tanggal_catatan' => Carbon::today()->toDateString(),
        ]);

        $this->assertSame('Catatan lama dari dashboard.', $catatan->bagianIsi()['ringkasan']);
        $this->assertSame('', $catatan->bagianIsi()['observasi']);
    }
}
