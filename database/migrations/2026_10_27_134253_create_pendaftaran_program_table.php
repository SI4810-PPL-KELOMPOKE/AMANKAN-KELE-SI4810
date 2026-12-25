<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pendaftaran_program', function (Blueprint $table) {

            // Primary Key
            $table->increments('id_pendaftaran');

            // Relasi
            $table->unsignedInteger('id_program');
            $table->unsignedInteger('id_pengguna');
            $table->unsignedInteger('id_admin')->nullable();

            // Informasi Pendaftaran
            $table->string('alias_peserta', 100)->nullable();
            $table->string('wilayah_domisili', 150);
            $table->text('motivasi')->nullable();
            $table->boolean('persetujuan_aturan')->default(false);

            // Waktu Pendaftaran
            $table->dateTime('tanggal_daftar');

            // Status Pendaftaran
            $table->enum('status_pendaftaran', [
                'menunggu',
                'diterima',
                'ditolak',
                'dibatalkan'
            ])->default('menunggu');

            // Status Kehadiran
            $table->enum('status_kehadiran', [
                'belum',
                'hadir',
                'tidak_hadir'
            ])->default('belum');

            // Mencegah pengguna mendaftar dua kali pada program yang sama
            $table->unique(
                ['id_program', 'id_pengguna'],
                'uq_pendaftaran'
            );

            // Foreign Key Program
            $table->foreign('id_program')
                ->references('id_program')
                ->on('program_pemberdayaan')
                ->onUpdate('cascade')
                ->onDelete('cascade');

            // Foreign Key Pengguna
            $table->foreign('id_pengguna')
                ->references('id_pengguna')
                ->on('pengguna')
                ->onUpdate('cascade')
                ->onDelete('cascade');

            // Foreign Key Admin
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