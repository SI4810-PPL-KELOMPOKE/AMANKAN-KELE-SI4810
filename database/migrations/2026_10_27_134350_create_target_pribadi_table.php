<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('target_pribadi', function (Blueprint $table) {
            $table->increments('id_target');
            $table->unsignedInteger('id_pengguna');
            $table->string('judul_target', 150);
            $table->text('deskripsi_target')->nullable();
            $table->date('tenggat_target')->nullable();

            $table->enum('status_target', [
                'belum_mulai',
                'berjalan',
                'tercapai'
            ])->default('belum_mulai');

            $table->foreign('id_pengguna')
                ->references('id_pengguna')
                ->on('pengguna')
                ->onUpdate('cascade')
                ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('target_pribadi');
    }
};