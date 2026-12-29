<?php

namespace Tests\Feature\User;

use App\Models\Pengguna;
use App\Models\TargetPribadi;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class TargetPribadiUserTest extends TestCase
{
    use DatabaseTransactions;

    private function buatPengguna(string $nama = 'Pengguna Uji Target'): Pengguna
    {
        return Pengguna::create([
            'nama_pengguna' => $nama,
            'email'         => 'user.target.' . uniqid() . '@amankan.test',
            'kata_sandi'    => Hash::make('password123'),
            'nomor_hp'      => '081234000333',
        ]);
    }

    private function buatTarget(Pengguna $pengguna, array $overrides = []): TargetPribadi
    {
        return TargetPribadi::create(array_merge([
            'id_pengguna'      => $pengguna->id_pengguna,
            'judul_target'     => 'Target Uji ' . uniqid(),
            'deskripsi_target' => 'Sisihkan 10 menit waktu tenang setiap hari.',
            'satuan'           => 'Hari',
            'total_langkah'    => 5,
            'progres_saat_ini' => 2,
            'catatan_progres'  => 'Baru berjalan dua hari.',
            'tenggat_target'   => '2027-01-15',
            'status_target'    => 'berjalan',
        ], $overrides));
    }

    public function test_pengguna_dapat_melihat_daftar_target_pribadi_miliknya(): void
    {
        $pemilik = $this->buatPengguna('Pemilik Target');
        $orangLain = $this->buatPengguna('Pengguna Lain');

        $targetMilik = $this->buatTarget($pemilik, [
            'judul_target' => 'Target Milik Sendiri',
        ]);
        $this->buatTarget($orangLain, [
            'judul_target' => 'Target Rahasia Orang Lain',
        ]);

        $response = $this->actingAs($pemilik, 'web')
            ->get(route('pengguna.target.index'));

        $response->assertStatus(200);
        $response->assertSee($targetMilik->judul_target);
        $response->assertDontSee('Target Rahasia Orang Lain');
    }

    public function test_pengguna_dapat_membuka_halaman_tambah_target(): void
    {
        $pengguna = $this->buatPengguna();

        $response = $this->actingAs($pengguna, 'web')
            ->get(route('pengguna.target.create'));

        $response->assertStatus(200);
        $response->assertSee('Tambah target diri');
    }

    public function test_pengguna_dapat_menambahkan_target_pribadi_baru(): void
    {
        $pengguna = $this->buatPengguna();

        $response = $this->actingAs($pengguna, 'web')
            ->post(route('pengguna.target.store'), [
                'judul_target'     => 'Menulis 5 menit sehari',
                'deskripsi_target' => 'Menulis satu hal yang kurasakan setiap malam.',
                'tenggat_target'   => '2027-01-30',
                'satuan'           => 'Hari',
                'total_langkah'    => 7,
                'progres_saat_ini' => 0,
            ]);

        $response->assertRedirect(route('pengguna.target.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('target_pribadi', [
            'id_pengguna'      => $pengguna->id_pengguna,
            'judul_target'     => 'Menulis 5 menit sehari',
            'total_langkah'    => 7,
            'progres_saat_ini' => 0,
            'status_target'    => 'belum_mulai',
        ]);
    }

    public function test_validasi_gagal_jika_progres_awal_melebihi_total_langkah(): void
    {
        $pengguna = $this->buatPengguna();

        $response = $this->actingAs($pengguna, 'web')
            ->post(route('pengguna.target.store'), [
                'judul_target'     => 'Target Tidak Valid',
                'deskripsi_target' => 'Langkah kecil',
                'satuan'           => 'Hari',
                'total_langkah'    => 5,
                'progres_saat_ini' => 8,
            ]);

        $response->assertSessionHasErrors(['progres_saat_ini']);
    }

    public function test_pengguna_dapat_membuka_halaman_edit_dan_memperbarui_target(): void
    {
        $pengguna = $this->buatPengguna();
        $target = $this->buatTarget($pengguna, [
            'judul_target'     => 'Target Lama',
            'total_langkah'    => 5,
            'progres_saat_ini' => 1,
            'status_target'    => 'berjalan',
        ]);

        $editPage = $this->actingAs($pengguna, 'web')
            ->get(route('pengguna.target.edit', $target->id_target));
        $editPage->assertStatus(200);
        $editPage->assertSee('Edit target diri');
        $editPage->assertSee('Target Lama');

        $updateResponse = $this->actingAs($pengguna, 'web')
            ->put(route('pengguna.target.update', $target->id_target), [
                'judul_target'     => 'Target Diperbarui',
                'deskripsi_target' => 'Langkah baru yang lebih realistis.',
                'tenggat_target'   => '2027-02-10',
                'satuan'           => 'Sesi',
                'total_langkah'    => 4,
                'progres_saat_ini' => 4,
            ]);

        $updateResponse->assertRedirect(route('pengguna.target.index'));
        $updateResponse->assertSessionHas('success');

        $this->assertDatabaseHas('target_pribadi', [
            'id_target'        => $target->id_target,
            'judul_target'     => 'Target Diperbarui',
            'satuan'           => 'Sesi',
            'total_langkah'    => 4,
            'progres_saat_ini' => 4,
            'status_target'    => 'tercapai',
        ]);
    }

    public function test_pengguna_dapat_memperbarui_progres_target_hingga_tercapai(): void
    {
        $pengguna = $this->buatPengguna();
        $target = $this->buatTarget($pengguna, [
            'total_langkah'    => 5,
            'progres_saat_ini' => 2,
            'status_target'    => 'berjalan',
        ]);

        $response = $this->actingAs($pengguna, 'web')
            ->patch(route('pengguna.target.progres', $target->id_target), [
                'progres_saat_ini' => 5,
                'catatan_progres'  => 'Berhasil menyelesaikan semua langkah!',
            ]);

        $response->assertRedirect(route('pengguna.target.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('target_pribadi', [
            'id_target'        => $target->id_target,
            'progres_saat_ini' => 5,
            'catatan_progres'  => 'Berhasil menyelesaikan semua langkah!',
            'status_target'    => 'tercapai',
        ]);
    }

    public function test_update_progres_gagal_jika_melebihi_total_langkah(): void
    {
        $pengguna = $this->buatPengguna();
        $target = $this->buatTarget($pengguna, [
            'total_langkah'    => 5,
            'progres_saat_ini' => 3,
            'status_target'    => 'berjalan',
        ]);

        $response = $this->actingAs($pengguna, 'web')
            ->patch(route('pengguna.target.progres', $target->id_target), [
                'progres_saat_ini' => 6,
            ]);

        $response->assertSessionHasErrors(['progres_saat_ini']);
        $this->assertDatabaseHas('target_pribadi', [
            'id_target'        => $target->id_target,
            'progres_saat_ini' => 3,
        ]);
    }

    public function test_pengguna_dapat_menghapus_target_miliknya(): void
    {
        $pengguna = $this->buatPengguna();
        $target = $this->buatTarget($pengguna, [
            'judul_target' => 'Target Akan Dihapus',
        ]);

        $response = $this->actingAs($pengguna, 'web')
            ->delete(route('pengguna.target.destroy', $target->id_target));

        $response->assertRedirect(route('pengguna.target.index'));
        $response->assertSessionHas('success');
        $this->assertDatabaseMissing('target_pribadi', [
            'id_target' => $target->id_target,
        ]);
    }

    public function test_pengguna_tidak_dapat_mengakses_atau_mengubah_target_pengguna_lain(): void
    {
        $pemilik = $this->buatPengguna('Pemilik Asli');
        $penyusup = $this->buatPengguna('Pengguna Lain');
        $target = $this->buatTarget($pemilik);

        $this->actingAs($penyusup, 'web')
            ->get(route('pengguna.target.edit', $target->id_target))
            ->assertStatus(404);

        $this->actingAs($penyusup, 'web')
            ->patch(route('pengguna.target.progres', $target->id_target), [
                'progres_saat_ini' => 4,
            ])
            ->assertStatus(404);

        $this->actingAs($penyusup, 'web')
            ->delete(route('pengguna.target.destroy', $target->id_target))
            ->assertStatus(404);

        $this->assertDatabaseHas('target_pribadi', [
            'id_target' => $target->id_target,
        ]);
    }
}
