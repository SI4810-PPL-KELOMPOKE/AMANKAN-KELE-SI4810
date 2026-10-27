<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('komunitas_perempuan', function (Blueprint $table) {
            $table->increments('id_komunitas');
            $table->unsignedInteger('id_admin');
            $table->string('nama_komunitas', 150);
            $table->text('deskripsi')->nullable();
            $table->string('wilayah', 100);
            $table->string('kontak', 100)->nullable();

            $table->enum('status_komunitas', [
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
        Schema::dropIfExists('komunitas_perempuan');
    }
};