<?php

namespace Tests\Feature\User;

use App\Models\Diary;
use App\Models\Pengguna;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class JurnalPribadiUserTest extends TestCase
{
    use DatabaseTransactions;

    private function buatPengguna(string $nama = 'Pengguna Uji Jurnal'): Pengguna
    {
        return Pengguna::create([
            'nama_pengguna' => $nama,
            'email'         => 'user.jurnal.' . uniqid() . '@amankan.test',
            'kata_sandi'    => Hash::make('password123'),
            'nomor_hp'      => '081234000222',
        ]);
    }

    private function buatJurnal(Pengguna $pengguna, array $overrides = []): Diary
    {
        return Diary::create(array_merge([
            'id_pengguna'   => $pengguna->id_pengguna,
            'judul_diary'   => 'Catatan Pribadi Uji ' . uniqid(),
            'isi_diary'     => 'Hari ini aku meluangkan waktu untuk bernapas lebih tenang.',
            'perasaan'      => 'Tenang',
            'tanggal_diary' => '2026-12-24',
        ], $overrides));
    }

    public function test_pengguna_dapat_melihat_daftar_jurnal_miliknya_sendiri(): void
    {
        $pemilik = $this->buatPengguna('Pemilik');
        $orangLain = $this->buatPengguna('Orang Lain');

        $jurnalMilik = $this->buatJurnal($pemilik, [
            'judul_diary' => 'Jurnal Milik Sendiri',
        ]);
        $this->buatJurnal($orangLain, [
            'judul_diary' => 'Jurnal Rahasia Orang Lain',
        ]);

        $response = $this->actingAs($pemilik, 'web')
            ->get(route('pengguna.jurnal.index'));

        $response->assertStatus(200);
        $response->assertSee($jurnalMilik->judul_diary);
        $response->assertDontSee('Jurnal Rahasia Orang Lain');
    }

    public function test_pengguna_dapat_membuka_halaman_tambah_jurnal(): void
    {
        $pengguna = $this->buatPengguna();

        $response = $this->actingAs($pengguna, 'web')
            ->get(route('pengguna.jurnal.create'));

        $response->assertStatus(200);
        $response->assertSee('Tulis jurnal baru');
    }

    public function test_pengguna_dapat_menyimpan_jurnal_baru(): void
    {
        $pengguna = $this->buatPengguna();

        $response = $this->actingAs($pengguna, 'web')
            ->post(route('pengguna.jurnal.store'), [
                'judul_diary'   => 'Langkah Kecil Hari Ini',
                'tanggal_diary' => '2026-12-29',
                'perasaan'      => 'Bersyukur',
                'isi_diary'     => 'Aku bersyukur bisa menyelesaikan pekerjaan tanpa terburu-buru.',
            ]);

        $response->assertRedirect(route('pengguna.jurnal.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('diary', [
            'id_pengguna' => $pengguna->id_pengguna,
            'judul_diary' => 'Langkah Kecil Hari Ini',
            'perasaan'    => 'Bersyukur',
        ]);
    }

    public function test_validasi_gagal_saat_menyimpan_jurnal_kosong(): void
    {
        $pengguna = $this->buatPengguna();

        $response = $this->actingAs($pengguna, 'web')
            ->post(route('pengguna.jurnal.store'), [
                'judul_diary'   => '',
                'tanggal_diary' => '',
                'isi_diary'     => '',
            ]);

        $response->assertSessionHasErrors([
            'judul_diary',
            'tanggal_diary',
            'isi_diary',
        ]);
    }

    public function test_pengguna_dapat_melihat_detail_jurnal_miliknya(): void
    {
        $pengguna = $this->buatPengguna();
        $jurnal = $this->buatJurnal($pengguna, [
            'judul_diary' => 'Detail Catatan Uji',
            'isi_diary'   => 'Isi lengkap catatan pribadi untuk dibaca kembali.',
        ]);

        $response = $this->actingAs($pengguna, 'web')
            ->get(route('pengguna.jurnal.show', $jurnal->id_diary));

        $response->assertStatus(200);
        $response->assertSee('Detail Catatan Uji');
        $response->assertSee('Isi lengkap catatan pribadi untuk dibaca kembali.');
    }

    public function test_pengguna_dapat_membuka_halaman_edit_dan_memperbarui_jurnal(): void
    {
        $pengguna = $this->buatPengguna();
        $jurnal = $this->buatJurnal($pengguna, [
            'judul_diary' => 'Judul Sebelum Edit',
            'perasaan'    => 'Lelah',
        ]);

        $editPage = $this->actingAs($pengguna, 'web')
            ->get(route('pengguna.jurnal.edit', $jurnal->id_diary));
        $editPage->assertStatus(200);
        $editPage->assertSee('Judul Sebelum Edit');

        $updateResponse = $this->actingAs($pengguna, 'web')
            ->put(route('pengguna.jurnal.update', $jurnal->id_diary), [
                'judul_diary'   => 'Judul Sesudah Edit',
                'tanggal_diary' => '2026-12-29',
                'perasaan'      => 'Tenang',
                'isi_diary'     => 'Setelah beristirahat, pikiranku terasa jauh lebih tenang.',
            ]);

        $updateResponse->assertRedirect(route('pengguna.jurnal.show', $jurnal->id_diary));
        $updateResponse->assertSessionHas('success');

        $this->assertDatabaseHas('diary', [
            'id_diary'    => $jurnal->id_diary,
            'judul_diary' => 'Judul Sesudah Edit',
            'perasaan'    => 'Tenang',
        ]);
    }

    public function test_pengguna_dapat_menghapus_jurnal_miliknya(): void
    {
        $pengguna = $this->buatPengguna();
        $jurnal = $this->buatJurnal($pengguna, [
            'judul_diary' => 'Jurnal Untuk Dihapus',
        ]);

        $response = $this->actingAs($pengguna, 'web')
            ->delete(route('pengguna.jurnal.destroy', $jurnal->id_diary));

        $response->assertRedirect(route('pengguna.jurnal.index'));
        $response->assertSessionHas('success');
        $this->assertDatabaseMissing('diary', [
            'id_diary' => $jurnal->id_diary,
        ]);
    }

    public function test_pengguna_tidak_dapat_mengakses_atau_mengubah_jurnal_pengguna_lain(): void
    {
        $pemilik = $this->buatPengguna('Pemilik Asli');
        $penyusup = $this->buatPengguna('Pengguna Lain');
        $jurnal = $this->buatJurnal($pemilik);

        $this->actingAs($penyusup, 'web')
            ->get(route('pengguna.jurnal.show', $jurnal->id_diary))
            ->assertStatus(404);

        $this->actingAs($penyusup, 'web')
            ->get(route('pengguna.jurnal.edit', $jurnal->id_diary))
            ->assertStatus(404);

        $this->actingAs($penyusup, 'web')
            ->delete(route('pengguna.jurnal.destroy', $jurnal->id_diary))
            ->assertStatus(404);

        $this->assertDatabaseHas('diary', [
            'id_diary' => $jurnal->id_diary,
        ]);
    }
}
