<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pendaftaran_lowongan', function (Blueprint $table) {
            $table->increments('id_lamaran');
            $table->unsignedInteger('id_lowongan');
            $table->unsignedInteger('id_pengguna');
            $table->date('tanggal_daftar');
            $table->string('pendidikan_terakhir', 50);
            $table->text('pengalaman_kerja')->nullable();
            $table->string('berkas_cv', 255);

            $table->enum('status_lamaran', [
                'dikirim',
                'diseleksi',
                'diterima',
                'ditolak'
            ])->default('dikirim');

            $table->unique(
                ['id_lowongan', 'id_pengguna'],
                'uq_lamaran'
            );

            $table->foreign('id_lowongan')
                ->references('id_lowongan')
                ->on('lowongan_kerja')
                ->onUpdate('cascade')
                ->onDelete('cascade');

            $table->foreign('id_pengguna')
                ->references('id_pengguna')
                ->on('pengguna')
                ->onUpdate('cascade')
                ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pendaftaran_lowongan');
    }
};