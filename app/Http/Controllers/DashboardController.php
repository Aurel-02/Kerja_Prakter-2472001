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
            $totalOrangTua = OrangTuaWali::count();
            $totalPengguna = User::count();
            $totalAdmin = User::where('role', 'admin')->count();
            $totalGuruAkun = User::where('role', 'guru')->count();

            $absensiHariIni = Absensi::whereDate('tanggal', $today)->get();
            $hadirHariIni = $absensiHariIni->where('status', 'hadir')->count();
            $izinHariIni = $absensiHariIni->where('status', 'izin')->count();
            $sakitHariIni = $absensiHariIni->where('status', 'sakit')->count();
            $alphaHariIni = $absensiHariIni->where('status', 'alpha')->count();
            $belumPresensiCount = max(0, $totalSiswa - $absensiHariIni->pluck('id_siswa')->unique()->count());

            $penjemputanHariIni = Penjemputan::with(['siswa', 'orangTua', 'user'])
                ->whereDate('waktu', $today)
                ->orderByDesc('waktu')
                ->get();

            $sudahDijemputCount = $penjemputanHariIni->where('status', 'selesai')->count();
            $belumDijemputCount = $penjemputanHariIni->where('status', 'menunggu')->count();

            $penjemputanManual = $penjemputanHariIni->filter(function ($item) {
                $ket = strtolower($item->keterangan ?? '');

                return $item->status === 'selesai'
                    && (str_contains($ket, 'manual') || str_contains($ket, 'tanpa qr'));
            })->values();

            $startDate = $today->copy()->subDays(6);
            $absensiMingguan = Absensi::whereBetween('tanggal', [$startDate->toDateString(), $today->toDateString()])->get();

            $weeklyLabels = [];
            $weeklyHadir = [];
            $weeklyIzinSakit = [];
            $weeklyAlpa = [];

            for ($i = 6; $i >= 0; $i--) {
                $day = $today->copy()->subDays($i);
                $dayStr = $day->toDateString();
                $dayRows = $absensiMingguan->filter(fn ($a) => Carbon::parse($a->tanggal)->toDateString() === $dayStr);

                $weeklyLabels[] = $day->locale('id')->isoFormat('ddd, D/M');
                $weeklyHadir[] = $dayRows->where('status', 'hadir')->count();
                $weeklyIzinSakit[] = $dayRows->whereIn('status', ['izin', 'sakit'])->count();
                $weeklyAlpa[] = $dayRows->where('status', 'alpha')->count();
            }

            $recentAbsensi = Absensi::with(['siswa', 'user'])
                ->orderByDesc('updated_at')
                ->take(6)
                ->get()
                ->map(function ($a) {
                    $ts = $a->updated_at ?? $a->created_at ?? Carbon::parse($a->tanggal);

                    return [
                        'timestamp' => $ts,
                        'waktu'     => Carbon::parse($ts)->format('d M, H:i'),
                        'jenis'     => 'Presensi',
                        'judul'     => 'Presensi ' . ucfirst($a->status) . ' — ' . ($a->siswa->nama ?? 'Siswa'),
                        'detail'    => $a->keterangan ?: 'Dicatat ke sistem presensi',
                        'petugas'   => $a->user->nama ?? 'Sistem',
                        'is_manual' => false,
                    ];
                });

            $recentJemput = Penjemputan::with(['siswa', 'orangTua', 'user'])
                ->orderByDesc('waktu')
                ->take(6)
                ->get()
                ->map(function ($p) {
                    $ket = strtolower($p->keterangan ?? '');
                    $isManual = str_contains($ket, 'manual') || str_contains($ket, 'tanpa qr');
                    $statusLabel = $p->status === 'selesai' ? 'Penjemputan Selesai' : 'Menunggu Penjemputan';

                    return [
                        'timestamp' => $p->waktu,
                        'waktu'     => Carbon::parse($p->waktu)->format('d M, H:i'),
                        'jenis'     => 'Penjemputan',
                        'judul'     => $statusLabel . ' — ' . ($p->siswa->nama ?? 'Siswa'),
                        'detail'    => ($p->orangTua ? 'Penjemput: ' . $p->orangTua->nama . ' • ' : '') . ($p->keterangan ?: '-'),
                        'petugas'   => $p->user->nama ?? 'Sistem',
                        'is_manual' => $isManual,
                    ];
                });

            $aktivitasTerbaru = $recentAbsensi
                ->concat($recentJemput)
                ->sortByDesc('timestamp')
                ->take(7)
                ->values();
        } catch (\Throwable $e) {
            $totalSiswa = 0;
            $totalOrangTua = 0;
            $totalPengguna = 0;
            $totalAdmin = 0;
            $totalGuruAkun = 0;
            $hadirHariIni = 0;
            $izinHariIni = 0;
            $sakitHariIni = 0;
            $alphaHariIni = 0;
            $belumPresensiCount = 0;
            $sudahDijemputCount = 0;
            $belumDijemputCount = 0;
            $penjemputanManual = collect();
            $weeklyLabels = [];
            $weeklyHadir = [];
            $weeklyIzinSakit = [];
            $weeklyAlpa = [];
            $aktivitasTerbaru = collect();
        }

        return view('admin.dashboard', compact(
            'totalSiswa',
            'totalOrangTua',
            'totalPengguna',
            'totalAdmin',
            'totalGuruAkun',
            'hadirHariIni',
            'izinHariIni',
            'sakitHariIni',
            'alphaHariIni',
            'belumPresensiCount',
            'sudahDijemputCount',
            'belumDijemputCount',
            'penjemputanManual',
            'weeklyLabels',
            'weeklyHadir',
            'weeklyIzinSakit',
            'weeklyAlpa',
            'aktivitasTerbaru'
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
