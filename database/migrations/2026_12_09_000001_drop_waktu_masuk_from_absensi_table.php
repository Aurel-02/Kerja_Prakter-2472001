<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('absensi') && Schema::hasColumn('absensi', 'waktu_masuk')) {
            Schema::table('absensi', function (Blueprint $table) {
                $table->dropColumn('waktu_masuk');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('absensi') && !Schema::hasColumn('absensi', 'waktu_masuk')) {
            Schema::table('absensi', function (Blueprint $table) {
                $table->time('waktu_masuk')->nullable()->after('tanggal');
            });
        }
    }
};
