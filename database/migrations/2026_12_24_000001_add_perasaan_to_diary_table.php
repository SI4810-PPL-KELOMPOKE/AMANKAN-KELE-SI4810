<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('diary', 'perasaan')) {
            Schema::table('diary', function (Blueprint $table) {
                $table->string('perasaan', 50)->nullable()->default('Belum tahu')->after('isi_diary');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('diary', 'perasaan')) {
            Schema::table('diary', function (Blueprint $table) {
                $table->dropColumn('perasaan');
            });
        }
    }
};
