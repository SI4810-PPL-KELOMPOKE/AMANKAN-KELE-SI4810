<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('target_pribadi', function (Blueprint $table) {
            if (!Schema::hasColumn('target_pribadi', 'satuan')) {
                $table->string('satuan', 40)->default('Hari')->after('deskripsi_target');
            }
            if (!Schema::hasColumn('target_pribadi', 'total_langkah')) {
                $table->unsignedInteger('total_langkah')->default(1)->after('satuan');
            }
            if (!Schema::hasColumn('target_pribadi', 'progres_saat_ini')) {
                $table->unsignedInteger('progres_saat_ini')->default(0)->after('total_langkah');
            }
            if (!Schema::hasColumn('target_pribadi', 'catatan_progres')) {
                $table->text('catatan_progres')->nullable()->after('progres_saat_ini');
            }
        });
    }

    public function down(): void
    {
        Schema::table('target_pribadi', function (Blueprint $table) {
            $cols = array_filter(
                ['satuan', 'total_langkah', 'progres_saat_ini', 'catatan_progres'],
                fn ($col) => Schema::hasColumn('target_pribadi', $col)
            );
            if (!empty($cols)) {
                $table->dropColumn($cols);
            }
        });
    }
};
