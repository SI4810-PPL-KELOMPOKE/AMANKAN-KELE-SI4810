<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('riwayat_penanganan', function (Blueprint $table) {
            $table->increments('id_riwayat');
            $table->unsignedInteger('id_laporan');
            $table->unsignedInteger('id_admin')->nullable();

            $table->enum('status_laporan', [
                'diajukan',
                'diverifikasi',
                'diproses',
                'selesai',
                'ditolak'
            ]);

            $table->text('catatan')->nullable();
            $table->dateTime('waktu_penanganan')->useCurrent();

            $table->foreign('id_laporan')
                ->references('id_laporan')
                ->on('laporan_kekerasan')
                ->onUpdate('cascade')
                ->onDelete('cascade');

            $table->foreign('id_admin')
                ->references('id_admin')
                ->on('admin')
                ->onUpdate('cascade')
                ->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('riwayat_penanganan');
    }
};