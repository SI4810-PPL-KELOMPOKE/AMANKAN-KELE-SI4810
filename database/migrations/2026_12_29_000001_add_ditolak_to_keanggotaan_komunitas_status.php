<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("ALTER TABLE keanggotaan_komunitas MODIFY COLUMN status_keanggotaan ENUM('menunggu', 'aktif', 'keluar', 'ditolak') NOT NULL DEFAULT 'menunggu'");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE keanggotaan_komunitas MODIFY COLUMN status_keanggotaan ENUM('menunggu', 'aktif', 'keluar') NOT NULL DEFAULT 'menunggu'");
    }
};
