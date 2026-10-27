<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bantuan_darurat', function (Blueprint $table) {
            $table->increments('id_bantuan_darurat');
            $table->unsignedInteger('id_admin');
            $table->string('nama_bantuan', 150);
            $table->text('deskripsi')->nullable();
            $table->string('nomor_darurat', 20);

            $table->enum('status_bantuan', [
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
        Schema::dropIfExists('bantuan_darurat');
    }
};