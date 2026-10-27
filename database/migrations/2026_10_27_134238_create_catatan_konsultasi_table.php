<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('catatan_konsultasi', function (Blueprint $table) {
            $table->increments('id_catatan');
            $table->unsignedInteger('id_permintaan');
            $table->unsignedInteger('id_psikolog');
            $table->text('isi_catatan');
            $table->text('tindak_lanjut')->nullable();
            $table->date('tanggal_catatan');

            $table->foreign('id_permintaan')
                ->references('id_permintaan')
                ->on('permintaan_konsultasi')
                ->onUpdate('cascade')
                ->onDelete('cascade');

            $table->foreign('id_psikolog')
                ->references('id_psikolog')
                ->on('psikolog')
                ->onUpdate('cascade')
                ->onDelete('restrict');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('catatan_konsultasi');
    }
};