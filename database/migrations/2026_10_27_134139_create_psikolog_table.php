<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('psikolog', function (Blueprint $table) {
            $table->increments('id_psikolog');
            $table->string('nama_psikolog', 100);
            $table->string('email', 100)->unique();
            $table->string('kata_sandi', 255);
            $table->string('nomor_hp', 20);
            $table->string('spesialisasi', 100);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('psikolog');
    }
};