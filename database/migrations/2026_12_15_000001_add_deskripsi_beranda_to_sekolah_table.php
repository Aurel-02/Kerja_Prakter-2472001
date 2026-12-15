<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('sekolah', 'deskripsi_beranda')) {
            Schema::table('sekolah', function (Blueprint $table) {
                $table->text('deskripsi_beranda')->nullable()->after('id_profil');
            });
        }

        $defaultRingkasan = 'TK Harapan Bunda merupakan taman kanak-kanak di bawah naungan Yayasan Pendidikan Cahaya Pelita yang berlokasi di Babakan Ciparay, Kota Bandung, untuk anak usia 4–6 tahun (Kelompok A dan B). Kami berkomitmen menciptakan lingkungan belajar yang aman, inklusif, dan penuh keceriaan bagi semua anak.';
        $defaultProfilLengkap = "Berlokasi di Babakan Ciparay, Kota Bandung, TK Harapan Bunda merupakan sekolah taman kanak-kanak di bawah naungan Yayasan Pendidikan Cahaya Pelita yang melayani pendidikan anak usia 4–6 tahun (Kelompok A dan B).\n\nKami menghadirkan lingkungan belajar yang aman, inklusif, dan menyenangkan bagi anak-anak dari berbagai latar belakang. Melalui metode belajar berbasis bermain dan eksplorasi aktif, kami menumbuhkan rasa ingin tahu alami anak sekaligus mengasah 6 aspek fondasi perkembangannya mulai dari budi pekerti, motorik, kognitif, literasi dasar, kemandirian sosial serta emosional, hingga kreativitas seni. Didukung kemitraan erat dengan orang tua, TK Harapan Bunda siap menjadi rumah kedua terbaik untuk langkah awal pendidikan buah hati Anda.";

        $rows = DB::table('sekolah')->get();
        foreach ($rows as $row) {
            $profil = trim((string) ($row->deskripsi_profil ?? ''));
            $isShortSummary = $profil !== '' && mb_strlen($profil) < 400 && ! str_contains($profil, "\n");

            $updates = [];
            if (empty($row->deskripsi_beranda)) {
                $updates['deskripsi_beranda'] = $isShortSummary ? $profil : $defaultRingkasan;
            }
            if ($profil === '' || $isShortSummary) {
                $updates['deskripsi_profil'] = $defaultProfilLengkap;
            }

            if (! empty($updates)) {
                DB::table('sekolah')
                    ->where('id_profil', $row->id_profil)
                    ->update($updates);
            }
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('sekolah', 'deskripsi_beranda')) {
            Schema::table('sekolah', function (Blueprint $table) {
                $table->dropColumn('deskripsi_beranda');
            });
        }
    }
};
