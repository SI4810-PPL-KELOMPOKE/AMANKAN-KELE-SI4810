<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('diary', function (Blueprint $table) {
            $table->increments('id_diary');
            $table->unsignedInteger('id_pengguna');
            $table->string('judul_diary', 150);
            $table->text('isi_diary');
            $table->date('tanggal_diary');

            $table->foreign('id_pengguna')
                ->references('id_pengguna')
                ->on('pengguna')
                ->onUpdate('cascade')
                ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('diary');
    }
};