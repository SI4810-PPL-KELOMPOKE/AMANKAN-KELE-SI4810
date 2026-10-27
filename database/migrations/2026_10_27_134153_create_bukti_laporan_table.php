<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bukti_laporan', function (Blueprint $table) {
            $table->increments('id_bukti');
            $table->unsignedInteger('id_laporan');
            $table->string('nama_file', 255);
            $table->string('path_file', 255);
            $table->string('jenis_file', 100)->nullable();
            $table->dateTime('tanggal_upload')->useCurrent();

            $table->foreign('id_laporan')
                ->references('id_laporan')
                ->on('laporan_kekerasan')
                ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bukti_laporan');
    }
};