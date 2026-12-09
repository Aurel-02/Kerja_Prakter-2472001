<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('kalender_akademik', 'semester')) {
            Schema::table('kalender_akademik', function (Blueprint $table) {
                $table->unsignedTinyInteger('semester')->nullable()->after('tahun_ajaran');
            });
        }

        // Konversi data lama: ambil dari teks kategori, jika tidak ada pakai bulan tanggal mulai
        if (Schema::hasColumn('kalender_akademik', 'kategori')) {
            foreach (DB::table('kalender_akademik')->get() as $row) {
                $kategori = strtolower((string) ($row->kategori ?? ''));
                if (str_contains($kategori, 'semester 2') || str_contains($kategori, 'genap')) {
                    $semester = 2;
                } elseif (str_contains($kategori, 'semester 1') || str_contains($kategori, 'ganjil')) {
                    $semester = 1;
                } else {
                    $bulan = (int) date('n', strtotime($row->tanggal_mulai));
                    $semester = $bulan >= 7 ? 1 : 2;
                }

                DB::table('kalender_akademik')
                    ->where('id_kalender', $row->id_kalender)
                    ->update(['semester' => $semester]);
            }

            Schema::table('kalender_akademik', function (Blueprint $table) {
                $table->dropColumn('kategori');
            });
        }
    }

    public function down(): void
    {
        if (!Schema::hasColumn('kalender_akademik', 'kategori')) {
            Schema::table('kalender_akademik', function (Blueprint $table) {
                $table->string('kategori', 100)->nullable()->after('tahun_ajaran');
            });
        }

        if (Schema::hasColumn('kalender_akademik', 'semester')) {
            DB::table('kalender_akademik')->whereNotNull('semester')->update([
                'kategori' => DB::raw("CONCAT('Semester ', semester)"),
            ]);

            Schema::table('kalender_akademik', function (Blueprint $table) {
                $table->dropColumn('semester');
            });
        }
    }
};
