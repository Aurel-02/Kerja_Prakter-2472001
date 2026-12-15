<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\KalenderAkademik;
use App\Models\Kurikulum;
use App\Models\OrangTuaWali;
use App\Models\Penjemputan;
use App\Models\Siswa;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        if (request()->routeIs('guru.*')) {
            return $this->guruDashboard();
        }

        return $this->adminDashboard();
    }

    private function adminDashboard()
    {
        try {
            $today = today();

            $totalSiswa = Siswa::count();
            $totalLakiLaki = Siswa::where('jenis_kelamin', 'Laki-laki')->count();
            $totalPerempuan = Siswa::where('jenis_kelamin', 'Perempuan')->count();
            $totalOrangTua = OrangTuaWali::count();
            $totalPengguna = User::count();
            $totalAdmin = User::where('role', 'admin')->count();
            $totalGuruAkun = User::where('role', 'guru')->count();

            $kegiatanTerdekat = KalenderAkademik::whereDate('tanggal', '>=', $today)
                ->orderBy('tanggal', 'asc')
                ->take(4)
                ->get();
            if ($kegiatanTerdekat->isEmpty()) {
                $kegiatanTerdekat = KalenderAkademik::orderBy('tanggal', 'asc')->take(4)->get();
            }

            $absensiHariIni = Absensi::whereDate('tanggal', $today)->get();
            $hadirHariIni = $absensiHariIni->where('status', 'hadir')->count();
            $izinHariIni = $absensiHariIni->where('status', 'izin')->count();
            $sakitHariIni = $absensiHariIni->where('status', 'sakit')->count();
            $alphaHariIni = $absensiHariIni->where('status', 'alpha')->count();
            $belumPresensiCount = max(0, $totalSiswa - $absensiHariIni->pluck('id_siswa')->unique()->count());

            $penjemputanHariIni = Penjemputan::with(['siswa.orangTua', 'orangTua', 'user'])
                ->whereDate('waktu', $today)
                ->orderByDesc('waktu')
                ->get();

            $sudahDijemputCount = $penjemputanHariIni->where('status', 'selesai')->count();
            $belumDijemputCount = $penjemputanHariIni->where('status', 'menunggu')->count();
            $siswaBelumDijemput = $penjemputanHariIni->where('status', 'menunggu')->values();
        } catch (\Throwable $e) {
            $totalSiswa = 0;
            $totalLakiLaki = 0;
            $totalPerempuan = 0;
            $totalOrangTua = 0;
            $totalPengguna = 0;
            $totalAdmin = 0;
            $totalGuruAkun = 0;
            $kegiatanTerdekat = collect();
            $hadirHariIni = 0;
            $izinHariIni = 0;
            $sakitHariIni = 0;
            $alphaHariIni = 0;
            $belumPresensiCount = 0;
            $sudahDijemputCount = 0;
            $belumDijemputCount = 0;
            $siswaBelumDijemput = collect();
        }

        return view('admin.dashboard', compact(
            'totalSiswa',
            'totalLakiLaki',
            'totalPerempuan',
            'totalOrangTua',
            'totalPengguna',
            'totalAdmin',
            'totalGuruAkun',
            'kegiatanTerdekat',
            'hadirHariIni',
            'izinHariIni',
            'sakitHariIni',
            'alphaHariIni',
            'belumPresensiCount',
            'sudahDijemputCount',
            'belumDijemputCount',
            'siswaBelumDijemput'
        ));
    }

    private function guruDashboard()
    {
        try {
            $today = today();

            $totalSiswa = Siswa::count();
            $totalLakiLaki = Siswa::where('jenis_kelamin', 'Laki-laki')->count();
            $totalPerempuan = Siswa::where('jenis_kelamin', 'Perempuan')->count();
            $totalKurikulum = Kurikulum::count();
            $kegiatanTerdekat = KalenderAkademik::orderBy('tanggal', 'asc')->take(4)->get();

            $absensiHariIni = Absensi::whereDate('tanggal', $today)->get();
            $hadirHariIni = $absensiHariIni->where('status', 'hadir')->count();
            $izinHariIni = $absensiHariIni->where('status', 'izin')->count();
            $sakitHariIni = $absensiHariIni->where('status', 'sakit')->count();
            $alphaHariIni = $absensiHariIni->where('status', 'alpha')->count();

            $sudahAbsenIds = $absensiHariIni->pluck('id_siswa')->all();
            $siswaBelumAbsen = Siswa::whereNotIn('id_siswa', $sudahAbsenIds)
                ->orderBy('nama', 'asc')
                ->get();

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
