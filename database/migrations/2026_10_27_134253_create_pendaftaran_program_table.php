<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pendaftaran_program', function (Blueprint $table) {
            $table->increments('id_pendaftaran');
            $table->unsignedInteger('id_program');
            $table->unsignedInteger('id_pengguna');
            $table->unsignedInteger('id_admin')->nullable();
            $table->date('tanggal_daftar');

            $table->enum('status_pendaftaran', [
                'menunggu',
                'diterima',
                'ditolak',
                'dibatalkan'
            ])->default('menunggu');

            $table->enum('status_kehadiran', [
                'belum',
                'hadir',
                'tidak_hadir'
            ])->default('belum');

            $table->unique(
                ['id_program', 'id_pengguna'],
                'uq_pendaftaran'
            );

            $table->foreign('id_program')
                ->references('id_program')
                ->on('program_pemberdayaan')
                ->onUpdate('cascade')
                ->onDelete('cascade');

            $table->foreign('id_pengguna')
                ->references('id_pengguna')
                ->on('pengguna')
                ->onUpdate('cascade')
                ->onDelete('cascade');

            $table->foreign('id_admin')
                ->references('id_admin')
                ->on('admin')
                ->onUpdate('cascade')
                ->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pendaftaran_program');
    }
};