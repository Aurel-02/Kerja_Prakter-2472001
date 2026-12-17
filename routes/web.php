<?php

use App\Http\Controllers\AbsensiController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GaleriController;
use App\Http\Controllers\GuruController;
use App\Http\Controllers\KalenderController;
use App\Http\Controllers\KurikulumController;
use App\Http\Controllers\OrangTuaController;
use App\Http\Controllers\PenjemputanController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\SekolahController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// Auth Routes (Login & Logout)
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::match(['get', 'post'], '/logout', [AuthController::class, 'logout'])->name('logout');

// Edit Profil Akun (Admin & Guru)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
});

// Public Page Routes
Route::get('/', [PublicController::class, 'home'])->name('home');
Route::get('/about', [PublicController::class, 'about'])->name('about');
Route::get('/kurikulum', [PublicController::class, 'kurikulum'])->name('kurikulum');
Route::get('/teacher', [PublicController::class, 'teacher'])->name('teacher');
Route::get('/vehicle', [PublicController::class, 'vehicle'])->name('vehicle');
Route::get('/contact', [PublicController::class, 'contact'])->name('contact');
Route::post('/contact', [PublicController::class, 'sendContact'])->name('contact.send');
Route::get('/kalender', [PublicController::class, 'kalender'])->name('kalender');
Route::get('/galeri', [PublicController::class, 'galeri'])->name('galeri');

// Admin Routes (Dilindungi Auth & Admin Role Middleware - Hanya Admin)
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    // Dashboard & Profil Sekolah
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/sekolah', [SekolahController::class, 'index'])->name('sekolah');
    Route::put('/sekolah', [SekolahController::class, 'update'])->name('sekolah.update');

    // Kelola Akun Pengguna (Hanya Admin)
    Route::get('/users', [UserController::class, 'index'])->name('users');
    Route::post('/users', [UserController::class, 'store'])->name('users.store');
    Route::put('/users/{id}', [UserController::class, 'update'])->name('users.update');
    Route::delete('/users/{id}', [UserController::class, 'destroy'])->name('users.destroy');

    // CRUD Struktur Sekolah / Guru
    Route::get('/guru', [GuruController::class, 'index'])->name('guru');
    Route::post('/guru', [GuruController::class, 'store'])->name('guru.store');
    Route::put('/guru/{nip}', [GuruController::class, 'update'])->name('guru.update');
    Route::delete('/guru/{nip}', [GuruController::class, 'destroy'])->name('guru.destroy');

    // CRUD Data Siswa
    Route::get('/siswa', [SiswaController::class, 'index'])->name('siswa');
    Route::post('/siswa', [SiswaController::class, 'store'])->name('siswa.store');
    Route::put('/siswa/{id}', [SiswaController::class, 'update'])->name('siswa.update');
    Route::delete('/siswa/{id}', [SiswaController::class, 'destroy'])->name('siswa.destroy');

    // CRUD Data Orang Tua / Wali
    Route::get('/orang-tua', [OrangTuaController::class, 'index'])->name('orang-tua');
    Route::post('/orang-tua', [OrangTuaController::class, 'store'])->name('orang-tua.store');
    Route::put('/orang-tua/{id}', [OrangTuaController::class, 'update'])->name('orang-tua.update');
    Route::delete('/orang-tua/{id}', [OrangTuaController::class, 'destroy'])->name('orang-tua.destroy');

    // CRUD Kalender Akademik
    Route::get('/kalender', [KalenderController::class, 'index'])->name('kalender');
    Route::post('/kalender', [KalenderController::class, 'store'])->name('kalender.store');
    Route::put('/kalender/{id}', [KalenderController::class, 'update'])->name('kalender.update');
    Route::delete('/kalender/{id}', [KalenderController::class, 'destroy'])->name('kalender.destroy');

    // CRUD Galeri Foto
    Route::get('/galeri', [GaleriController::class, 'index'])->name('galeri');
    Route::post('/galeri', [GaleriController::class, 'store'])->name('galeri.store');
    Route::put('/galeri/{id}', [GaleriController::class, 'update'])->name('galeri.update');
    Route::delete('/galeri/{id}', [GaleriController::class, 'destroy'])->name('galeri.destroy');

    // CRUD Kurikulum
    Route::get('/kurikulum', [KurikulumController::class, 'index'])->name('kurikulum');
    Route::post('/kurikulum', [KurikulumController::class, 'store'])->name('kurikulum.store');
    Route::put('/kurikulum/{id}', [KurikulumController::class, 'update'])->name('kurikulum.update');
    Route::delete('/kurikulum/{id}', [KurikulumController::class, 'destroy'])->name('kurikulum.destroy');

    // Scan QR Penjemputan (Admin)
    Route::get('/scan-qr', [PenjemputanController::class, 'scanQr'])->name('scan-qr');
    Route::post('/scan-qr/cek-otomatis', [PenjemputanController::class, 'cekOtomatis'])->name('scan-qr.cek-otomatis');
    Route::post('/scan-qr/cek-siswa', [PenjemputanController::class, 'cekSiswa'])->name('scan-qr.cek-siswa');
    Route::post('/scan-qr/absen-siswa', [PenjemputanController::class, 'absenPulangSiswa'])->name('scan-qr.absen-siswa');
    Route::post('/scan-qr/cek-ortu', [PenjemputanController::class, 'cekOrtu'])->name('scan-qr.cek-ortu');
    Route::post('/scan-qr/simpan', [PenjemputanController::class, 'simpanPenjemputan'])->name('scan-qr.simpan');

    // Presensi Kehadiran & Riwayat (Admin)
    Route::get('/absensi', [AbsensiController::class, 'index'])->name('absensi');
    Route::post('/absensi/scan', [AbsensiController::class, 'scanQr'])->name('absensi.scan');
    Route::post('/absensi/status', [AbsensiController::class, 'updateStatus'])->name('absensi.status');
    Route::post('/absensi/bulk-status', [AbsensiController::class, 'bulkUpdateStatus'])->name('absensi.bulk-status');
    Route::get('/riwayat-presensi', [AbsensiController::class, 'riwayat'])->name('riwayat-presensi');
    Route::get('/riwayat-presensi/rekap-bulanan', [AbsensiController::class, 'rekapBulanan'])->name('riwayat-presensi.rekap-bulanan');
    Route::get('/riwayat-penjemputan', [AbsensiController::class, 'riwayatPenjemputan'])->name('riwayat-penjemputan');
});

// Guru Routes (Dilindungi Auth Middleware)
Route::prefix('guru')->name('guru.')->middleware('auth')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/scan-qr', [PenjemputanController::class, 'scanQr'])->name('scan-qr');
    Route::post('/scan-qr/cek-otomatis', [PenjemputanController::class, 'cekOtomatis'])->name('scan-qr.cek-otomatis');
    Route::post('/scan-qr/cek-siswa', [PenjemputanController::class, 'cekSiswa'])->name('scan-qr.cek-siswa');
    Route::post('/scan-qr/absen-siswa', [PenjemputanController::class, 'absenPulangSiswa'])->name('scan-qr.absen-siswa');
    Route::post('/scan-qr/cek-ortu', [PenjemputanController::class, 'cekOrtu'])->name('scan-qr.cek-ortu');
    Route::post('/scan-qr/simpan', [PenjemputanController::class, 'simpanPenjemputan'])->name('scan-qr.simpan');

    // Presensi Kehadiran & Riwayat (Guru)
    Route::get('/absensi', [AbsensiController::class, 'index'])->name('absensi');
    Route::post('/absensi/scan', [AbsensiController::class, 'scanQr'])->name('absensi.scan');
    Route::post('/absensi/status', [AbsensiController::class, 'updateStatus'])->name('absensi.status');
    Route::post('/absensi/bulk-status', [AbsensiController::class, 'bulkUpdateStatus'])->name('absensi.bulk-status');
    Route::get('/riwayat-presensi', [AbsensiController::class, 'riwayat'])->name('riwayat-presensi');
    Route::get('/riwayat-presensi/rekap-bulanan', [AbsensiController::class, 'rekapBulanan'])->name('riwayat-presensi.rekap-bulanan');
    Route::get('/riwayat-penjemputan', [AbsensiController::class, 'riwayatPenjemputan'])->name('riwayat-penjemputan');

    // Data Siswa, Orang Tua, Kalender & Kurikulum untuk Guru (Hanya Lihat)
    Route::get('/siswa', [SiswaController::class, 'index'])->name('siswa');
    Route::get('/orang-tua', [OrangTuaController::class, 'index'])->name('orang-tua');
    Route::get('/kalender', [KalenderController::class, 'index'])->name('kalender');
    Route::get('/kurikulum', [KurikulumController::class, 'index'])->name('kurikulum');
});
