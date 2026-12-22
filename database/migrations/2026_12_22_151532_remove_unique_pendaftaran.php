<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Membuat index pengganti untuk foreign key id_program.
        Schema::table('pendaftaran_program', function (Blueprint $table) {
            $table->index(
                'id_program',
                'idx_pendaftaran_program_id_program'
            );
        });

        // 2. Menghapus UNIQUE gabungan.
        Schema::table('pendaftaran_program', function (Blueprint $table) {
            $table->dropUnique('uq_pendaftaran');
        });
    }

    public function down(): void
    {
        // 1. Mengembalikan UNIQUE gabungan.
        Schema::table('pendaftaran_program', function (Blueprint $table) {
            $table->unique(
                ['id_program', 'id_pengguna'],
                'uq_pendaftaran'
            );
        });

        // 2. Menghapus index pengganti.
        Schema::table('pendaftaran_program', function (Blueprint $table) {
            $table->dropIndex(
                'idx_pendaftaran_program_id_program'
            );
        });
    }
};