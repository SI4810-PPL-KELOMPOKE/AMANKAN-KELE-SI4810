<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('program_pemberdayaan', function (Blueprint $table) {
            $table->increments('id_program');
            $table->unsignedInteger('id_admin');
            $table->string('nama_program', 150);
            $table->text('deskripsi');
            $table->string('lokasi_program', 255)->nullable();
            $table->string('link_webinar', 255)->nullable();
            $table->date('tanggal_mulai');
            $table->date('tanggal_selesai');
            $table->check('tanggal_selesai >= tanggal_mulai');
            $table->integer('kapasitas')->default(0);

            $table->enum('status_program', [
                'akan_datang',
                'berlangsung',
                'selesai',
                'dibatalkan'
            ])->default('akan_datang');

            $table->foreign('id_admin')
                ->references('id_admin')
                ->on('admin')
                ->onUpdate('cascade')
                ->onDelete('restrict');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('program_pemberdayaan');
    }
};