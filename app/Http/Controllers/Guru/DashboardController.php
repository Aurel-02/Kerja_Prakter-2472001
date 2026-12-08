<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Absensi;
use App\Models\KalenderAkademik;
use App\Models\Kurikulum;
use App\Models\Penjemputan;
use App\Models\Siswa;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * Tampilkan halaman Dashboard Guru
     */
    public function index()
    {
        try {
            $today = today();

            $totalSiswa = Siswa::count();
            $totalLakiLaki = Siswa::where('jenis_kelamin', 'Laki-laki')->count();
            $totalPerempuan = Siswa::where('jenis_kelamin', 'Perempuan')->count();
            $totalKurikulum = Kurikulum::count();
            $kegiatanTerdekat = KalenderAkademik::orderBy('tanggal_mulai', 'asc')->take(4)->get();

            // 1. Ringkasan kehadiran hari ini
            $absensiHariIni = Absensi::whereDate('tanggal', $today)->get();
            $hadirHariIni = $absensiHariIni->where('status', 'hadir')->count();
            $izinHariIni = $absensiHariIni->where('status', 'izin')->count();
            $sakitHariIni = $absensiHariIni->where('status', 'sakit')->count();
            $alphaHariIni = $absensiHariIni->where('status', 'alpha')->count();

            // 2. Siswa yang belum dicatat presensinya hari ini
            $sudahAbsenIds = $absensiHariIni->pluck('id_siswa')->all();
            $siswaBelumAbsen = Siswa::whereNotIn('id_siswa', $sudahAbsenIds)
                ->orderBy('nama', 'asc')
                ->get();

            // 3. Status penjemputan hari ini
            $penjemputanHariIni = Penjemputan::with(['siswa', 'orangTua'])
                ->whereDate('waktu', $today)
                ->orderByDesc('waktu')
                ->get();

            $totalPenjemputanHariIni = $penjemputanHariIni->count();
            $sudahDijemputCount = $penjemputanHariIni->where('status', 'selesai')->count();
            $belumDijemputCount = $penjemputanHariIni->where('status', 'menunggu')->count();
            $penjemputanTerakhir = $penjemputanHariIni->where('status', 'selesai')->first();
        } catch (\Throwable $e) {
            $totalSiswa = 0;
            $totalLakiLaki = 0;
            $totalPerempuan = 0;
            $totalKurikulum = 0;
            $kegiatanTerdekat = collect();
            $hadirHariIni = 0;
            $izinHariIni = 0;
            $sakitHariIni = 0;
            $alphaHariIni = 0;
            $siswaBelumAbsen = collect();
            $totalPenjemputanHariIni = 0;
            $sudahDijemputCount = 0;
            $belumDijemputCount = 0;
            $penjemputanTerakhir = null;
        }

        $user = Auth::user();

        return view('guru.dashboard', compact(
            'user',
            'totalSiswa',
            'totalLakiLaki',
            'totalPerempuan',
            'totalKurikulum',
            'kegiatanTerdekat',
            'hadirHariIni',
            'izinHariIni',
            'sakitHariIni',
            'alphaHariIni',
            'siswaBelumAbsen',
            'totalPenjemputanHariIni',
            'sudahDijemputCount',
            'belumDijemputCount',
            'penjemputanTerakhir'
        ));
    }
}
