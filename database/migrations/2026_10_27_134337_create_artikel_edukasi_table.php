<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('artikel_edukasi', function (Blueprint $table) {
            $table->increments('id_artikel');
            $table->unsignedInteger('id_admin');
            $table->string('judul_artikel', 200);
            $table->string('kategori_artikel', 50);
            $table->string('penulis', 150)->default('Tim Edukasi AMANKAN');
            $table->text('ringkasan')->nullable();
            $table->text('isi_artikel');
            $table->string('gambar', 255)->nullable();
            $table->dateTime('tanggal_diperbarui')->nullable();

            $table->enum('status_artikel', [
                'draft',
                'terbit',
                'arsip'
            ])->default('draft');

            $table->foreign('id_admin')
                ->references('id_admin')
                ->on('admin')
                ->onUpdate('cascade')
                ->onDelete('restrict');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('artikel_edukasi');
    }
};