<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('permintaan_konsultasi', function (Blueprint $table) {
            $table->increments('id_permintaan');
            $table->unsignedInteger('id_pengguna');
            $table->unsignedInteger('id_jadwal');

            $table->enum('jenis_konsultasi', [
                'online',
                'tatap_muka'
            ])->default('online');

            $table->text('deskripsi_konsultasi')->nullable();

            $table->enum('status_permintaan', [
                'menunggu',
                'disetujui',
                'ditolak',
                'selesai',
                'dibatalkan'
            ])->default('menunggu');

            $table->foreign('id_pengguna')
                ->references('id_pengguna')
                ->on('pengguna')
                ->onUpdate('cascade')
                ->onDelete('cascade');

            $table->foreign('id_jadwal')
                ->references('id_jadwal')
                ->on('jadwal_konsultasi')
                ->onUpdate('cascade')
                ->onDelete('restrict');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('permintaan_konsultasi');
    }
};