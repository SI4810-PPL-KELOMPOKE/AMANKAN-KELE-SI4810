<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('keanggotaan_komunitas', function (Blueprint $table) {
            $table->increments('id_keanggotaan');
            $table->unsignedInteger('id_komunitas');
            $table->unsignedInteger('id_pengguna');

            $table->enum('status_keanggotaan', [
                'menunggu',
                'aktif',
                'keluar'
            ])->default('menunggu');

            $table->unique(
                ['id_komunitas', 'id_pengguna'],
                'uq_keanggotaan'
            );

            $table->foreign('id_komunitas')
                ->references('id_komunitas')
                ->on('komunitas_perempuan')
                ->onUpdate('cascade')
                ->onDelete('cascade');

            $table->foreign('id_pengguna')
                ->references('id_pengguna')
                ->on('pengguna')
                ->onUpdate('cascade')
                ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('keanggotaan_komunitas');
    }
};