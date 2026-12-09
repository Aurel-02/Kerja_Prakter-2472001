<?php

namespace Database\Seeders;

use App\Models\Galeri;
use App\Models\KalenderAkademik;
use App\Models\Kurikulum;
use App\Models\OrangTuaWali;
use App\Models\Sekolah;
use App\Models\Siswa;
use App\Models\StrukturSekolah;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 0. Akun Pengguna (User Admin & Guru)
        User::updateOrCreate(
            ['username' => 'admin1'],
            [
                'password' => bcrypt('adminadmin'),
                'nama' => 'Administrator',
                'role' => 'admin',
                'status' => 'aktif',
            ]
        );

        User::updateOrCreate(
            ['username' => 'guru1'],
            [
                'password' => bcrypt('guruguru'),
                'nama' => 'Guru Pengajar',
                'role' => 'guru',
                'status' => 'aktif',
            ]
        );

        // 1. Profil Sekolah (Visi & Misi)
        $sekolah = Sekolah::create([
            'deskripsi_profil' => "Berlokasi di Babakan Ciparay, Kota Bandung, TK Harapan Bunda merupakan sekolah taman kanak-kanak di bawah naungan Yayasan Pendidikan Cahaya Pelita yang melayani pendidikan anak usia 4–6 tahun (Kelompok A dan B).\n\nKami menghadirkan lingkungan belajar yang aman, inklusif, dan menyenangkan bagi anak-anak dari berbagai latar belakang. Melalui metode belajar berbasis bermain dan eksplorasi aktif, kami menumbuhkan rasa ingin tahu alami anak sekaligus mengasah 6 aspek fondasi perkembangannya mulai dari budi pekerti, motorik, kognitif, literasi dasar, kemandirian sosial serta emosional, hingga kreativitas seni. Didukung kemitraan erat dengan orang tua, TK Harapan Bunda siap menjadi rumah kedua terbaik untuk langkah awal pendidikan buah hati Anda.",
            'visi' => 'Terwujudnya murid yang membentuk anak yang berahlak mulia, cerdas, kreatif, mandiri, sehat dan kuat.',
            'misi' => "1. Menanamkan nilai-nilai keimanan dan ketaqwaan sejak dini.\n2. Mengembangkan kreatifitas dalam setiap kegiatan pembelajaran dan mengembangkan bakat dan minat anak.\n3. Membiasakan sikap mandiri pada anak.\n4. Membiasakan hidup sehat.",
            'link_maps' => 'https://maps.google.com/maps?q=Jl.+Babakan+Ciparay+No.251,+Sukahaji,+Kec.+Babakan+Ciparay,+Kota+Bandung,+Jawa+Barat+40242&output=embed',
            'kontak' => 'Jl. Babakan Ciparay No.251, Bandung | Telp: (022) 1234567 | info@tkharapanbunda.sch.id',
        ]);

        // 2. Galeri Foto & Fasilitas (Seluruh gambar yang bisa diubah dimasukkan ke database)
        $galeriList = [
            // Foto Kegiatan
            [
                'judul' => 'Pentas Seni',
                'kategori' => 'Pentas Seni',
                'link_foto' => 'adward/images/kids.jpg',
                'deskripsi' => 'Penampilan bakat anak di panggung pertunjukan seni.',
            ],
            [
                'judul' => 'Lomba Agustusan',
                'kategori' => 'Lomba',
                'link_foto' => 'adward/images/kidss.jpg',
                'deskripsi' => 'Lomba ceria dan seru dalam menyambut hari kemerdekaan Republik Indonesia.',
            ],
            [
                'judul' => 'Kegiatan Belajar',
                'kategori' => 'Kegiatan Belajar',
                'link_foto' => 'adward/images/harbun.png',
                'deskripsi' => 'Suasana pembelajaran tematik berbasis bermain aktif di ruang kelas.',
            ],
            [
                'judul' => 'Wisuda Kelulusan',
                'kategori' => 'Wisuda',
                'link_foto' => 'adward/images/kids.jpg',
                'deskripsi' => 'Momen pelepasan dan wisuda kelulusan siswa kelompok B.',
            ],
            [
                'judul' => 'Cooking Class',
                'kategori' => 'Kegiatan Belajar',
                'link_foto' => 'adward/images/kidss.jpg',
                'deskripsi' => 'Praktik membuat camilan sehat bersama untuk melatih kemandirian dan motorik halus.',
            ],
            [
                'judul' => 'Market Day & Profesi',
                'kategori' => 'Lomba',
                'link_foto' => 'adward/images/harbun.png',
                'deskripsi' => 'Bazaar cilik dan pengenalan cita-cita serta profesi kepada anak didik.',
            ],
            [
                'judul' => 'Pentas Seni TVRI',
                'kategori' => 'Pentas Seni',
                'link_foto' => 'adward/images/kids.jpg',
                'deskripsi' => 'Penampilan tari dan gerak lagu anak yang diliput secara khusus oleh stasiun TVRI.',
            ],
            [
                'judul' => 'Manasik Haji Kecil',
                'kategori' => 'Kegiatan Belajar',
                'link_foto' => 'adward/images/kidss.jpg',
                'deskripsi' => 'Simulasi peragaan ibadah haji untuk menanamkan nilai agama dan ketakwaan sejak dini.',
            ],
            [
                'judul' => 'Peringatan Hari Kartini',
                'kategori' => 'Kegiatan Belajar',
                'link_foto' => 'adward/images/harbun.png',
                'deskripsi' => 'Karnaval pakaian adat daerah nusantara menumbuhkan rasa cinta budaya tanah air.',
            ],

            // Foto Fasilitas & Sarana Prasarana
            [
                'judul' => 'Ruang Kepala Sekolah',
                'kategori' => 'Fasilitas',
                'link_foto' => 'adward/images/ruang kepala sekolah.jpeg',
                'deskripsi' => 'Ruang kerja, koordinasi dewan guru, dan pelayanan administrasi orang tua murid.',
            ],
            [
                'judul' => 'Area Bermain Luar 1',
                'kategori' => 'Fasilitas',
                'link_foto' => 'adward/images/area bermain - 1.jpeg',
                'deskripsi' => 'Wahana outdoor ayunan dan perosotan aman untuk melatih motorik kasar anak.',
            ],
            [
                'judul' => 'Area Bermain Luar 2',
                'kategori' => 'Fasilitas',
                'link_foto' => 'adward/images/area bermain -2.jpeg',
                'deskripsi' => 'Halaman terbuka hijau untuk senam pagi, upacara, dan kegiatan bermain bersama.',
            ],
            [
                'judul' => 'Area Bermain Edukasi',
                'kategori' => 'Fasilitas',
                'link_foto' => 'adward/images/area bermain - 3.jpeg',
                'deskripsi' => 'Fasilitas ketangkasan sensori dan keseimbangan tubuh anak usia dini.',
            ],
            [
                'judul' => 'Media Pembelajaran',
                'kategori' => 'Fasilitas',
                'link_foto' => 'adward/images/media pembelajaran.jpeg',
                'deskripsi' => 'Alat peraga edukatif (APE), puzzle, balok rancang bangun, dan buku cerita bergambar.',
            ],
            [
                'judul' => 'Loker Murid',
                'kategori' => 'Fasilitas',
                'link_foto' => 'adward/images/loker murid.jpeg',
                'deskripsi' => 'Loker pribadi masing-masing siswa untuk melatih kerapian dan tanggung jawab barang sendiri.',
            ],
        ];

        foreach ($galeriList as $g) {
            Galeri::create([
                'id_profil' => $sekolah->id_profil,
                'judul' => $g['judul'],
                'kategori' => $g['kategori'],
                'link_foto' => $g['link_foto'],
                'deskripsi' => $g['deskripsi'],
            ]);
        }

        // 3. Struktur Sekolah (Guru & Kepala Sekolah)
        StrukturSekolah::create([
            'nip' => '19780512 200501 2 003',
            'id_profil' => $sekolah->id_profil,
            'nama' => 'Neneng Nurmayanti, S.Pd',
            'jabatan' => 'Kepala Sekolah',
            'pendidikan' => 'S1 PGPAUD',
            'foto' => 'adward/images/kepala sekolah.jpeg',
        ]);

        StrukturSekolah::create([
            'nip' => '19850614 201001 2 015',
            'id_profil' => $sekolah->id_profil,
            'nama' => 'Nita Yulianti, S.Pd',
            'jabatan' => 'Guru Kelas',
            'pendidikan' => 'S1 PGPAUD',
            'foto' => 'adward/images/guru-1.jpeg',
        ]);

        StrukturSekolah::create([
            'nip' => '19900320 201502 2 008',
            'id_profil' => $sekolah->id_profil,
            'nama' => 'Nia Herlina, S.Pd',
            'jabatan' => 'Guru Kelas',
            'pendidikan' => 'S1 PGPAUD',
            'foto' => 'adward/images/guru-2.jpeg',
        ]);

        // 4. Seluruh Kalender Akademik (12 Bulan Semester 1 & 2 dari Tampilan Website)
        $kalenderLengkap = [
            // Semester 1 (Ganjil)
            [
                'judul_kegiatan' => 'MPLS Siswa Baru',
                'tahun_ajaran' => '2025/2026',
                'semester' => 1,
                'icon' => 'fa-star',
                'tanggal_mulai' => '2025-07-14',
                'tanggal_selesai' => '2025-07-18',
                'keterangan' => 'Masa Pengenalan Lingkungan Sekolah bagi siswa baru.',
            ],
            [
                'judul_kegiatan' => 'Lomba Agustusan',
                'tahun_ajaran' => '2025/2026',
                'semester' => 1,
                'icon' => 'fa-trophy',
                'tanggal_mulai' => '2025-08-16',
                'tanggal_selesai' => '2025-08-17',
                'keterangan' => 'Lomba seru menyambut HUT Kemerdekaan RI.',
            ],
            [
                'judul_kegiatan' => 'Parenting Class',
                'tahun_ajaran' => '2025/2026',
                'semester' => 1,
                'icon' => 'fa-users',
                'tanggal_mulai' => '2025-09-20',
                'tanggal_selesai' => '2025-09-20',
                'keterangan' => 'Pertemuan kerja sama orang tua dan guru.',
            ],
            [
                'judul_kegiatan' => 'Manasik Haji Kecil',
                'tahun_ajaran' => '2025/2026',
                'semester' => 1,
                'icon' => 'fa-book',
                'tanggal_mulai' => '2025-10-25',
                'tanggal_selesai' => '2025-10-25',
                'keterangan' => 'Peragaan ibadah haji untuk mengenalkan nilai agama.',
            ],
            [
                'judul_kegiatan' => 'Market Day & Profesi',
                'tahun_ajaran' => '2025/2026',
                'semester' => 1,
                'icon' => 'fa-briefcase',
                'tanggal_mulai' => '2025-11-20',
                'tanggal_selesai' => '2025-11-20',
                'keterangan' => 'Bazaar cilik dan peragaan kostum cita-cita anak.',
            ],
            [
                'judul_kegiatan' => 'Pentas Seni & Rapot',
                'tahun_ajaran' => '2025/2026',
                'semester' => 1,
                'icon' => 'fa-music',
                'tanggal_mulai' => '2025-12-18',
                'tanggal_selesai' => '2025-12-19',
                'keterangan' => 'Panggung bakat anak dan penerimaan rapot semester 1.',
            ],

            // Semester 2 (Genap)
            [
                'judul_kegiatan' => 'Pentas Seni TVRI',
                'tahun_ajaran' => '2025/2026',
                'semester' => 2,
                'icon' => 'fa-television',
                'tanggal_mulai' => '2026-01-20',
                'tanggal_selesai' => '2026-01-20',
                'keterangan' => 'Penampilan kreatif anak yang diliput oleh TVRI.',
            ],
            [
                'judul_kegiatan' => 'Cek Kesehatan Anak',
                'tahun_ajaran' => '2025/2026',
                'semester' => 2,
                'icon' => 'fa-user-md',
                'tanggal_mulai' => '2026-02-15',
                'tanggal_selesai' => '2026-02-15',
                'keterangan' => 'Pemeriksaan kesehatan oleh tenaga medis Puskesmas.',
            ],
            [
                'judul_kegiatan' => 'Cooking Class',
                'tahun_ajaran' => '2025/2026',
                'semester' => 2,
                'icon' => 'fa-cutlery',
                'tanggal_mulai' => '2026-03-18',
                'tanggal_selesai' => '2026-03-18',
                'keterangan' => 'Belajar membuat camilan sehat untuk melatih kemandirian.',
            ],
            [
                'judul_kegiatan' => 'Peringatan Hari Kartini',
                'tahun_ajaran' => '2025/2026',
                'semester' => 2,
                'icon' => 'fa-female',
                'tanggal_mulai' => '2026-04-21',
                'tanggal_selesai' => '2026-04-21',
                'keterangan' => 'Pawai pakaian adat Nusantara.',
            ],
            [
                'judul_kegiatan' => 'Kunjungan Edukasi',
                'tahun_ajaran' => '2025/2026',
                'semester' => 2,
                'icon' => 'fa-bus',
                'tanggal_mulai' => '2026-05-12',
                'tanggal_selesai' => '2026-05-12',
                'keterangan' => 'Outing class belajar mengenal profesi di luar kelas.',
            ],
            [
                'judul_kegiatan' => 'Wisuda & Rapot Sem 2',
                'tahun_ajaran' => '2025/2026',
                'semester' => 2,
                'icon' => 'fa-graduation-cap',
                'tanggal_mulai' => '2026-06-20',
                'tanggal_selesai' => '2026-06-21',
                'keterangan' => 'Pelepasan siswa kelompok B dan penerimaan rapot.',
            ],
        ];

        foreach ($kalenderLengkap as $agenda) {
            KalenderAkademik::create(array_merge($agenda, ['id_profil' => $sekolah->id_profil]));
        }

        // 5. Kurikulum (4 Kategori: Nilai CERDAS, Aspek Perkembangan, Intrakurikuler, Ekstrakurikuler)
        $kurikulumList = [
            ['kategori' => 'Nilai CERDAS', 'judul' => 'Cinta', 'deskripsi' => 'Pembelajaran dengan kasih sayang dan kehangatan.'],
            ['kategori' => 'Nilai CERDAS', 'judul' => 'Eksplorasi', 'deskripsi' => 'Memberi kesempatan mencoba dan menemukan hal baru.'],
            ['kategori' => 'Nilai CERDAS', 'judul' => 'Religius', 'deskripsi' => 'Membiasakan nilai iman dan akhlak mulia sejak dini.'],
            ['kategori' => 'Nilai CERDAS', 'judul' => 'Disiplin', 'deskripsi' => 'Melatih rasa tanggung jawab dan ketertiban sejak dini.'],
            ['kategori' => 'Nilai CERDAS', 'judul' => 'Aktif', 'deskripsi' => 'Mendorong keaktifan fisik, mental, dan sosial anak.'],
            ['kategori' => 'Nilai CERDAS', 'judul' => 'Santun', 'deskripsi' => 'Menanamkan tutur kata yang baik dan sikap saling menghormati.'],

            ['kategori' => 'Aspek Perkembangan', 'judul' => 'Nilai Agama & Moral', 'deskripsi' => 'Mengenal dan mencintai Tuhan, pembiasaan berdoa, mengenal ibadah sederhana, meneladani akhlak mulia, bersikap jujur, sopan santun, serta saling menghargai.'],
            ['kategori' => 'Aspek Perkembangan', 'judul' => 'Fisik Motorik', 'deskripsi' => 'Stimulasi motorik kasar (berlari, melompat, senam irama) serta motorik halus (meronce, melipat, menggunting, dan memegang alat tulis).'],
            ['kategori' => 'Aspek Perkembangan', 'judul' => 'Kognitif', 'deskripsi' => 'Mengasah kemampuan berpikir logis, rasa ingin tahu, pengenalan konsep bentuk, ukuran, pola, warna, serta pemecahan masalah secara kreatif.'],
            ['kategori' => 'Aspek Perkembangan', 'judul' => 'Bahasa', 'deskripsi' => 'Penguatan bahasa reseptif (menyimak, memahami) serta ekspresif (berani berbicara, menceritakan kembali), beserta kesiapan literasi awal.'],
            ['kategori' => 'Aspek Perkembangan', 'judul' => 'Sosial Emosional', 'deskripsi' => 'Membangun kemandirian, mengenali dan mengelola emosi, menumbuhkan empati, kemampuan berbagi, toleransi, dan bekerja sama.'],
            ['kategori' => 'Aspek Perkembangan', 'judul' => 'Seni', 'deskripsi' => 'Eksplorasi dan ekspresi daya cipta estetika melalui menggambar, mewarnai, bermain musik, menyanyi, menari, dan bermain peran imajinatif.'],

            ['kategori' => 'Kegiatan Intrakurikuler', 'judul' => 'Kegiatan Awal', 'deskripsi' => 'Menyambut anak, berdoa bersama, menyanyikan lagu nasional, diskusi ringan tentang tema hari ini.'],
            ['kategori' => 'Kegiatan Intrakurikuler', 'judul' => 'Kegiatan Inti', 'deskripsi' => 'Kegiatan tematik, bermain peran, eksperimen sains sederhana, dan proyek mini sesuai minat anak.'],
            ['kategori' => 'Kegiatan Intrakurikuler', 'judul' => 'Kegiatan Penutup', 'deskripsi' => 'Refleksi bersama, apresiasi hasil karya, evaluasi ringan dan berdoa sebelum pulang.'],

            ['kategori' => 'Kegiatan Ekstrakurikuler', 'judul' => 'Shalat Dhuha', 'deskripsi' => 'Membiasakan ibadah sunnah, menumbuhkan kedisiplinan, serta menanamkan nilai spiritual dalam keseharian.'],
            ['kategori' => 'Kegiatan Ekstrakurikuler', 'judul' => 'Bacaan Surat-Surat Pendek', 'deskripsi' => 'Mengembangkan kemampuan membaca Al-Quran dengan tartil dan benar.'],
            ['kategori' => 'Kegiatan Ekstrakurikuler', 'judul' => 'Tari Tradisional', 'deskripsi' => 'Melestarikan budaya daerah dan mengembangkan apresiasi seni tradisional.'],
            ['kategori' => 'Kegiatan Ekstrakurikuler', 'judul' => 'English for Kids', 'deskripsi' => 'Mengenalkan bahasa Inggris dasar melalui lagu dan permainan sederhana.'],
            ['kategori' => 'Kegiatan Ekstrakurikuler', 'judul' => 'Kamis Nyunda', 'deskripsi' => 'Mengenalkan undak usuk bahasa Sunda serta menanamkan rasa cinta terhadap budaya lokal dan makanan tradisional.'],
        ];

        foreach ($kurikulumList as $kuri) {
            Kurikulum::create(array_merge($kuri, ['id_profil' => $sekolah->id_profil]));
        }

        // 6. Data Orang Tua / Wali & Siswa
        $ortu1 = OrangTuaWali::updateOrCreate(
            ['qr_code_penjemput' => 'ORTU-TK-001'],
            ['nama' => 'Bpk. Hendra Kusuma', 'no_telp' => '081234567890']
        );
        Siswa::updateOrCreate(
            ['nis' => 'TK-2401'],
            [
                'id_ortu_wali' => $ortu1->id_ortu_wali,
                'nama' => 'Aisyah Putri Ramadhani',
                'tahun_ajaran' => '2026/2027',
                'status' => 'aktif',
                'jenis_kelamin' => 'Perempuan',
                'qr_code_siswa' => 'SISWA-TK-001',
            ]
        );

        $ortu2 = OrangTuaWali::updateOrCreate(
            ['qr_code_penjemput' => 'ORTU-TK-002'],
            ['nama' => 'Ibu Dewi Sartika', 'no_telp' => '081398765432']
        );
        Siswa::updateOrCreate(
            ['nis' => 'TK-2402'],
            [
                'id_ortu_wali' => $ortu2->id_ortu_wali,
                'nama' => 'Muhammad Rizky Pratama',
                'tahun_ajaran' => '2026/2027',
                'status' => 'aktif',
                'jenis_kelamin' => 'Laki-laki',
                'qr_code_siswa' => 'SISWA-TK-002',
            ]
        );

        $ortu3 = OrangTuaWali::updateOrCreate(
            ['qr_code_penjemput' => 'ORTU-TK-003'],
            ['nama' => 'Bpk. Fajar Nugraha', 'no_telp' => '085712348765']
        );
        Siswa::updateOrCreate(
            ['nis' => 'TK-2403'],
            [
                'id_ortu_wali' => $ortu3->id_ortu_wali,
                'nama' => 'Bilal Ramadhan',
                'tahun_ajaran' => '2026/2027',
                'status' => 'aktif',
                'jenis_kelamin' => 'Laki-laki',
                'qr_code_siswa' => 'SISWA-TK-003',
            ]
        );
    }
}
