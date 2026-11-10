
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

            // Relasi
            $table->unsignedInteger('id_program');
            $table->unsignedInteger('id_pengguna');
            $table->unsignedInteger('id_admin')->nullable();

            // Informasi pendaftaran
            $table->string('alias_peserta', 100)->nullable();
            $table->string('wilayah_domisili', 150);
            $table->text('motivasi')->nullable();
            $table->boolean('persetujuan_aturan')->default(false);

            // Waktu pendaftaran
            $table->dateTime('tanggal_daftar');

            // Status pendaftaran
            $table->enum('status_pendaftaran', [
                'menunggu',
                'diterima',
                'ditolak',
                'dibatalkan'
            ])->default('menunggu');

            // Status kehadiran
            $table->enum('status_kehadiran', [
                'belum',
                'hadir',
                'tidak_hadir'
            ])->default('belum');

            // Satu pengguna hanya boleh mendaftar sekali
            // pada program yang sama
            $table->unique(
                ['id_program', 'id_pengguna'],
                'uq_pendaftaran'
            );

            // Relasi ke program
            $table->foreign('id_program')
                ->references('id_program')
                ->on('program_pemberdayaan')
                ->onUpdate('cascade')
                ->onDelete('cascade');

            // Relasi ke pengguna
            $table->foreign('id_pengguna')
                ->references('id_pengguna')
                ->on('pengguna')
                ->onUpdate('cascade')
                ->onDelete('cascade');

            // Admin yang memproses pendaftaran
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
