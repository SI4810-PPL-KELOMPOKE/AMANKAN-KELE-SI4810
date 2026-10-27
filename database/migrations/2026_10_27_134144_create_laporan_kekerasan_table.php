<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('laporan_kekerasan', function (Blueprint $table) {
            $table->increments('id_laporan');

            $table->unsignedInteger('id_pengguna');
            $table->string('jenis_kekerasan', 50);
            $table->date('tanggal_kejadian');
            $table->string('lokasi_kejadian', 255);
            $table->text('kronologi');
            $table->dateTime('tanggal_laporan')->useCurrent();

            $table->enum('status_laporan', [
                'diajukan',
                'diverifikasi',
                'diproses',
                'selesai',
                'ditolak'
            ])->default('diajukan');

            $table->foreign('id_pengguna')
                ->references('id_pengguna')
                ->on('pengguna')
                ->onUpdate('cascade')
                ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('laporan_kekerasan');
    }
};