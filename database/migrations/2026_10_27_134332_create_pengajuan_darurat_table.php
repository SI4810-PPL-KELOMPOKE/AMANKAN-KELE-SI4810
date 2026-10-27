<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengajuan_darurat', function (Blueprint $table) {
            $table->increments('id_pengajuan');
            $table->unsignedInteger('id_pengguna');
            $table->unsignedInteger('id_bantuan_darurat');
            $table->unsignedInteger('id_admin')->nullable();
            $table->text('deskripsi_kejadian');
            $table->string('lokasi_kejadian', 255);
            $table->string('nomor_kontak', 20);
            $table->dateTime('waktu_pengajuan')->useCurrent();

            $table->enum('status_pengajuan', [
                'menunggu',
                'diproses',
                'selesai',
                'dibatalkan'
            ])->default('menunggu');

            $table->foreign('id_pengguna')
                ->references('id_pengguna')
                ->on('pengguna')
                ->onUpdate('cascade')
                ->onDelete('cascade');

            $table->foreign('id_bantuan_darurat')
                ->references('id_bantuan_darurat')
                ->on('bantuan_darurat')
                ->onUpdate('cascade')
                ->onDelete('restrict');

            $table->foreign('id_admin')
                ->references('id_admin')
                ->on('admin')
                ->onUpdate('cascade')
                ->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengajuan_darurat');
    }
};