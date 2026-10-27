<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pertanyaan_laporan', function (Blueprint $table) {
            $table->increments('id_pertanyaan');
            $table->unsignedInteger('id_admin');
            $table->text('teks_pertanyaan');

            $table->enum('tipe_isian', [
                'teks',
                'paragraf',
                'pilihan_ganda',
                'checkbox',
                'tanggal',
                'angka'
            ])->default('teks');

            $table->text('pilihan_jawaban')->nullable();
            $table->boolean('wajib_diisi')->default(true);
            $table->integer('urutan')->default(1);
            $table->boolean('status_aktif')->default(true);

            $table->foreign('id_admin')
                ->references('id_admin')
                ->on('admin')
                ->onUpdate('cascade')
                ->onDelete('restrict');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pertanyaan_laporan');
    }
};