<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('layanan_bantuan', function (Blueprint $table) {
            $table->increments('id_layanan');
            $table->unsignedInteger('id_admin');
            $table->string('nama_layanan', 150);
            $table->string('kategori_layanan', 50);
            $table->text('deskripsi')->nullable();
            $table->string('alamat', 255);
            $table->string('nomor_telepon', 20);
            $table->string('jam_operasional', 100)->nullable();

            $table->enum('status_layanan', [
                'aktif',
                'nonaktif'
            ])->default('aktif');

            $table->foreign('id_admin')
                ->references('id_admin')
                ->on('admin')
                ->onUpdate('cascade')
                ->onDelete('restrict');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('layanan_bantuan');
    }
};