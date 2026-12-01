<?php

namespace Tests\Feature\Admin;

use App\Models\Admin;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ProfilAdminTest extends TestCase
{
    public function test_tamu_tidak_dapat_mengakses_halaman_profil_admin(): void
    {
        $response = $this->get(route('admin.profil.index'));

        $response->assertRedirect(route('login'));
    }

    public function test_admin_dapat_melihat_halaman_profil(): void
    {
        $admin = Admin::first();

        if (!$admin) {
            $this->markTestSkipped('Data admin kosong.');
        }

        $response = $this->actingAs($admin, 'admin')
            ->get(route('admin.profil.index'));

        $response->assertStatus(200);
        $response->assertSee($admin->nama_admin);
        $response->assertSee($admin->email);
    }

    public function test_admin_dapat_memperbarui_informasi_profil(): void
    {
        $admin = Admin::create([
            'nama_admin' => 'Admin Uji Profil',
            'email'      => 'uji.profil.' . uniqid() . '@amankan.test',
            'kata_sandi' => Hash::make('password123'),
            'nomor_hp'   => '081200000001',
        ]);

        try {
            $emailBaru = 'uji.profil.updated.' . uniqid() . '@amankan.test';

            $response = $this->actingAs($admin, 'admin')
                ->put(route('admin.profil.update'), [
                    'nama_admin' => 'Admin Uji Updated',
                    'email'      => $emailBaru,
                    'nomor_hp'   => '081299998888',
                ]);

            $response->assertRedirect(route('admin.profil.index'));
            $response->assertSessionHas('success');

            $admin->refresh();
            $this->assertEquals('Admin Uji Updated', $admin->nama_admin);
            $this->assertEquals($emailBaru, $admin->email);
            $this->assertEquals('081299998888', $admin->nomor_hp);
        } finally {
            $admin->delete();
        }
    }

    public function test_update_profil_ditolak_jika_email_sudah_digunakan(): void
    {
        $adminA = Admin::create([
            'nama_admin' => 'Admin A',
            'email'      => 'admin.a.' . uniqid() . '@amankan.test',
            'kata_sandi' => Hash::make('password123'),
            'nomor_hp'   => '081200000002',
        ]);

        $adminB = Admin::create([
            'nama_admin' => 'Admin B',
            'email'      => 'admin.b.' . uniqid() . '@amankan.test',
            'kata_sandi' => Hash::make('password123'),
            'nomor_hp'   => '081200000003',
        ]);

        try {
            $response = $this->actingAs($adminA, 'admin')
                ->put(route('admin.profil.update'), [
                    'nama_admin' => 'Admin A',
                    'email'      => $adminB->email,
                    'nomor_hp'   => '081200000002',
                ]);

            $response->assertSessionHasErrors('email');
        } finally {
            $adminA->delete();
            $adminB->delete();
        }
    }

    public function test_admin_dapat_memperbarui_kata_sandi_dengan_bcrypt(): void
    {
        $admin = Admin::create([
            'nama_admin' => 'Admin Uji Password',
            'email'      => 'uji.pass.' . uniqid() . '@amankan.test',
            'kata_sandi' => Hash::make('passwordLama123'),
            'nomor_hp'   => '081200000004',
        ]);

        try {
            $response = $this->actingAs($admin, 'admin')
                ->put(route('admin.profil.updatePassword'), [
                    'kata_sandi_lama'              => 'passwordLama123',
                    'kata_sandi_baru'              => 'passwordBaru456',
                    'kata_sandi_baru_confirmation' => 'passwordBaru456',
                ]);

            $response->assertRedirect(route('admin.profil.index'));
            $response->assertSessionHas('success');

            $admin->refresh();
            $this->assertNotEquals('passwordBaru456', $admin->kata_sandi);
            $this->assertTrue(Hash::check('passwordBaru456', $admin->kata_sandi));
        } finally {
            $admin->delete();
        }
    }
}
