<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('sekolah', 'no_wa')) {
            Schema::table('sekolah', function (Blueprint $table) {
                $table->string('no_wa', 30)->nullable()->after('kontak');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('sekolah', 'no_wa')) {
            Schema::table('sekolah', function (Blueprint $table) {
                $table->dropColumn('no_wa');
            });
        }
    }
};
