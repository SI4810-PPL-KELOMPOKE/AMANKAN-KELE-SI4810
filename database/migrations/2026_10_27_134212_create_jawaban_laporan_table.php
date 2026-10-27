<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jawaban_laporan', function (Blueprint $table) {
            $table->increments('id_jawaban');
            $table->unsignedInteger('id_laporan');
            $table->unsignedInteger('id_pertanyaan');
            $table->text('isi_jawaban')->nullable();

            $table->unique(
                ['id_laporan', 'id_pertanyaan'],
                'uq_jawaban'
            );

            $table->foreign('id_laporan')
                ->references('id_laporan')
                ->on('laporan_kekerasan')
                ->onUpdate('cascade')
                ->onDelete('cascade');

            $table->foreign('id_pertanyaan')
                ->references('id_pertanyaan')
                ->on('pertanyaan_laporan')
                ->onUpdate('cascade')
                ->onDelete('restrict');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jawaban_laporan');
    }
};