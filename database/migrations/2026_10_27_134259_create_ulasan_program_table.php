<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ulasan_program', function (Blueprint $table) {
            $table->increments('id_ulasan');
            $table->unsignedInteger('id_program');
            $table->unsignedInteger('id_pengguna');
            $table->tinyInteger('nilai_ulasan');
            $table->text('komentar')->nullable();

            $table->unique(
                ['id_program', 'id_pengguna'],
                'uq_ulasan'
            );

            $table->foreign('id_program')
                ->references('id_program')
                ->on('program_pemberdayaan')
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
        Schema::dropIfExists('ulasan_program');
    }
};