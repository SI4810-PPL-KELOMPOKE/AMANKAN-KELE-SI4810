<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lowongan_kerja', function (Blueprint $table) {
            $table->increments('id_lowongan');
            $table->unsignedInteger('id_admin');
            $table->string('judul_lowongan', 150);
            $table->string('nama_perusahaan', 150);
            $table->text('deskripsi_pekerjaan');
            $table->text('persyaratan')->nullable();
            $table->string('lokasi_kerja', 150);
            $table->date('batas_pendaftaran');

            $table->enum('status_lowongan', [
                'dibuka',
                'ditutup'
            ])->default('dibuka');

            $table->foreign('id_admin')
                ->references('id_admin')
                ->on('admin')
                ->onUpdate('cascade')
                ->onDelete('restrict');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lowongan_kerja');
    }
};