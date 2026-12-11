<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('kalender_akademik')) {
            return;
        }

        if (!Schema::hasColumn('kalender_akademik', 'tanggal')) {
            Schema::table('kalender_akademik', function (Blueprint $table) {
                $table->date('tanggal')->nullable()->after('icon');
            });
        }

        if (Schema::hasColumn('kalender_akademik', 'tanggal_mulai')) {
            DB::table('kalender_akademik')
                ->whereNull('tanggal')
                ->update(['tanggal' => DB::raw('tanggal_mulai')]);
        }

        Schema::table('kalender_akademik', function (Blueprint $table) {
            if (Schema::hasColumn('kalender_akademik', 'tanggal_mulai')) {
                $table->dropColumn('tanggal_mulai');
            }
            if (Schema::hasColumn('kalender_akademik', 'tanggal_selesai')) {
                $table->dropColumn('tanggal_selesai');
            }
        });
    }

    public function down(): void
    {
        if (!Schema::hasTable('kalender_akademik')) {
            return;
        }

        Schema::table('kalender_akademik', function (Blueprint $table) {
            if (!Schema::hasColumn('kalender_akademik', 'tanggal_mulai')) {
                $table->date('tanggal_mulai')->nullable()->after('icon');
            }
            if (!Schema::hasColumn('kalender_akademik', 'tanggal_selesai')) {
                $table->date('tanggal_selesai')->nullable()->after('tanggal_mulai');
            }
        });

        if (Schema::hasColumn('kalender_akademik', 'tanggal')) {
            DB::table('kalender_akademik')->update([
                'tanggal_mulai'   => DB::raw('tanggal'),
                'tanggal_selesai' => DB::raw('tanggal'),
            ]);

            Schema::table('kalender_akademik', function (Blueprint $table) {
                $table->dropColumn('tanggal');
            });
        }
    }
};
