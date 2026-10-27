<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jadwal_konsultasi', function (Blueprint $table) {
            $table->increments('id_jadwal');
            $table->unsignedInteger('id_admin');
            $table->unsignedInteger('id_psikolog');
            $table->date('tanggal_konsultasi');
            $table->time('waktu_mulai');
            $table->time('waktu_selesai');
            $table->check('waktu_selesai > waktu_mulai');
            $table->integer('kapasitas')->default(1);

            $table->enum('status_jadwal', [
                'tersedia',
                'penuh',
                'dibatalkan'
            ])->default('tersedia');

            $table->foreign('id_admin')
                ->references('id_admin')
                ->on('admin')
                ->onUpdate('cascade')
                ->onDelete('restrict');

            $table->foreign('id_psikolog')
                ->references('id_psikolog')
                ->on('psikolog')
                ->onUpdate('cascade')
                ->onDelete('restrict');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jadwal_konsultasi');
    }
};