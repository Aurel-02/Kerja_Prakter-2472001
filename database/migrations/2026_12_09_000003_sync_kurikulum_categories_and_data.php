<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('kurikulum')) {
            return;
        }

        $sekolah = Schema::hasTable('sekolah') ? DB::table('sekolah')->first() : null;
        $idProfil = $sekolah ? $sekolah->id_profil : 1;
        $now = now();

        // Normalisasi kategori Nilai CERDAS lama (misal "Nilai CERDAS - C" -> "Nilai CERDAS")
        DB::table('kurikulum')
            ->where('kategori', 'like', 'Nilai CERDAS%')
            ->update(['kategori' => 'Nilai CERDAS', 'updated_at' => $now]);

        $initialItems = [
            // Aspek Perkembangan Anak
            [
                'kategori' => 'Aspek Perkembangan',
                'judul' => 'Nilai Agama & Moral',
                'deskripsi' => 'Mengenal dan mencintai Tuhan, pembiasaan berdoa, mengenal ibadah sederhana, meneladani akhlak mulia, bersikap jujur, sopan santun, serta saling menghargai.',
            ],
            [
                'kategori' => 'Aspek Perkembangan',
                'judul' => 'Fisik Motorik',
                'deskripsi' => 'Stimulasi motorik kasar (berlari, melompat, senam irama) serta motorik halus (meronce, melipat, menggunting, dan memegang alat tulis).',
            ],
            [
                'kategori' => 'Aspek Perkembangan',
                'judul' => 'Kognitif',
                'deskripsi' => 'Mengasah kemampuan berpikir logis, rasa ingin tahu, pengenalan konsep bentuk, ukuran, pola, warna, serta pemecahan masalah secara kreatif.',
            ],
            [
                'kategori' => 'Aspek Perkembangan',
                'judul' => 'Bahasa',
                'deskripsi' => 'Penguatan bahasa reseptif (menyimak, memahami) serta ekspresif (berani berbicara, menceritakan kembali), beserta kesiapan literasi awal.',
            ],
            [
                'kategori' => 'Aspek Perkembangan',
                'judul' => 'Sosial Emosional',
                'deskripsi' => 'Membangun kemandirian, mengenali dan mengelola emosi, menumbuhkan empati, kemampuan berbagi, toleransi, dan bekerja sama.',
            ],
            [
                'kategori' => 'Aspek Perkembangan',
                'judul' => 'Seni',
                'deskripsi' => 'Eksplorasi dan ekspresi daya cipta estetika melalui menggambar, mewarnai, bermain musik, menyanyi, menari, dan bermain peran imajinatif.',
            ],

            // Kegiatan Intrakurikuler
            [
                'kategori' => 'Kegiatan Intrakurikuler',
                'judul' => 'Kegiatan Awal',
                'deskripsi' => 'Menyambut anak, berdoa bersama, menyanyikan lagu nasional, diskusi ringan tentang tema hari ini.',
            ],
            [
                'kategori' => 'Kegiatan Intrakurikuler',
                'judul' => 'Kegiatan Inti',
                'deskripsi' => 'Kegiatan tematik, bermain peran, eksperimen sains sederhana, dan proyek mini sesuai minat anak.',
            ],
            [
                'kategori' => 'Kegiatan Intrakurikuler',
                'judul' => 'Kegiatan Penutup',
                'deskripsi' => 'Refleksi bersama, apresiasi hasil karya, evaluasi ringan dan berdoa sebelum pulang.',
            ],

            // Kegiatan Ekstrakurikuler
            [
                'kategori' => 'Kegiatan Ekstrakurikuler',
                'judul' => 'Shalat Dhuha',
                'deskripsi' => 'Membiasakan ibadah sunnah, menumbuhkan kedisiplinan, serta menanamkan nilai spiritual dalam keseharian.',
            ],
            [
                'kategori' => 'Kegiatan Ekstrakurikuler',
                'judul' => 'Bacaan Surat-Surat Pendek',
                'deskripsi' => 'Mengembangkan kemampuan membaca Al-Quran dengan tartil dan benar.',
            ],
            [
                'kategori' => 'Kegiatan Ekstrakurikuler',
                'judul' => 'Tari Tradisional',
                'deskripsi' => 'Melestarikan budaya daerah dan mengembangkan apresiasi seni tradisional.',
            ],
            [
                'kategori' => 'Kegiatan Ekstrakurikuler',
                'judul' => 'English for Kids',
                'deskripsi' => 'Mengenalkan bahasa Inggris dasar melalui lagu dan permainan sederhana.',
            ],
            [
                'kategori' => 'Kegiatan Ekstrakurikuler',
                'judul' => 'Kamis Nyunda',
                'deskripsi' => 'Mengenalkan undak usuk bahasa Sunda serta menanamkan rasa cinta terhadap budaya lokal dan makanan tradisional.',
            ],
        ];

        foreach ($initialItems as $item) {
            $exists = DB::table('kurikulum')
                ->where('kategori', $item['kategori'])
                ->where('judul', $item['judul'])
                ->exists();

            if (!$exists) {
                DB::table('kurikulum')->insert([
                    'id_profil' => $idProfil,
                    'kategori' => $item['kategori'],
                    'judul' => $item['judul'],
                    'deskripsi' => $item['deskripsi'],
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }
    }

    public function down(): void
    {
        if (!Schema::hasTable('kurikulum')) {
            return;
        }

        DB::table('kurikulum')
            ->whereIn('kategori', ['Aspek Perkembangan', 'Kegiatan Intrakurikuler', 'Kegiatan Ekstrakurikuler'])
            ->delete();
    }
};
