<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('admin')->updateOrInsert(
            ['email' => 'admin@amankankele.com'],
            [
                'nama_admin' => 'Administrator',
                'kata_sandi' => Hash::make('Admin12345'),
                'nomor_hp' => '081234567890',
            ]
        );
    }
}
