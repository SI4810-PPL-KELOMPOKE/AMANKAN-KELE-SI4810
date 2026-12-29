<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('materi_psikoedukasi', function (Blueprint $table) {
            $table->increments('id_materi');
            $table->unsignedInteger('id_psikolog');
            $table->string('judul_materi', 200);
            $table->string('kategori_materi', 50);
            $table->text('ringkasan_materi')->nullable();
            $table->text('isi_materi');
            $table->string('audience', 100)->default('Pengguna AMANKAN');
            $table->string('lampiran', 255)->nullable();
            $table->integer('ukuran_lampiran_kb')->nullable();
            $table->dateTime('tanggal_diperbarui')->nullable();

            $table->enum('status_materi', [
                'draft',
                'terbit',
                'arsip'
            ])->default('draft');

            $table->foreign('id_psikolog')
                ->references('id_psikolog')
                ->on('psikolog')
                ->onUpdate('cascade')
                ->onDelete('restrict');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('materi_psikoedukasi');
    }
};