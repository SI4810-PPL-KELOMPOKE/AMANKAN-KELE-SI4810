<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('program_pemberdayaan', function (Blueprint $table) {
            $table->increments('id_program');

            $table->unsignedInteger('id_admin');

            // Informasi program
            $table->string('nama_program', 150);
            $table->string('jenis_program', 100);
            $table->string('fasilitator', 150);
            $table->text('deskripsi');
            $table->string('gambar', 255)->nullable();
            $table->text('syarat_peserta');

            // Jadwal program
            $table->date('tanggal_mulai');
            $table->date('tanggal_selesai');
            $table->time('waktu_mulai');
            $table->time('waktu_selesai');

            // Metode dan lokasi
            $table->enum('metode_program', ['daring', 'luring']);
            $table->string('lokasi_program', 255)->nullable();
            $table->string('link_webinar', 255)->nullable();

            // Kuota dan pendaftaran
            $table->integer('kapasitas')->default(0);
            $table->dateTime('tenggat_pendaftaran');

            // Status program
            $table->enum('status_program', [
                'draft',
                'akan_datang',
                'berlangsung',
                'selesai',
                'dibatalkan'
            ])->default('draft');

            // Relasi admin
            $table->foreign('id_admin')
                ->references('id_admin')
                ->on('admin')
                ->onUpdate('cascade')
                ->onDelete('restrict');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('program_pemberdayaan');
    }
};
