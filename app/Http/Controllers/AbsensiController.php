<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\KalenderAkademik;
use App\Models\Penjemputan;
use App\Models\Siswa;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AbsensiController extends Controller
{
    /**
     * Format tanggal ke Bahasa Indonesia (contoh: 25 November 2026)
     */
    private function formatTanggalIndo(string $tanggal): string
    {
        $bulanIndo = [
            1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
            'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
        ];
        $date = Carbon::parse($tanggal);
        return $date->format('d') . ' ' . $bulanIndo[(int) $date->format('n')] . ' ' . $date->format('Y');
    }

    /**
     * Tampilkan halaman Absensi Siswa (QR Code)
     */
    public function index(Request $request)
    {
        $tanggal = $request->input('tanggal', today()->toDateString());
        try {
            $tanggal = Carbon::parse($tanggal)->toDateString();
        } catch (\Exception $e) {
            $tanggal = today()->toDateString();
        }

        $tanggalFormatted = $this->formatTanggalIndo($tanggal);

        $siswaList = Siswa::orderBy('nama', 'asc')->get();
        $absensiMap = Absensi::whereDate('tanggal', $tanggal)
            ->get()
            ->keyBy('id_siswa');

        $totalSiswa      = $siswaList->count();
        $totalHadir      = $absensiMap->where('status', 'hadir')->count();
        $totalIzin       = $absensiMap->where('status', 'izin')->count();
        $totalSakit      = $absensiMap->where('status', 'sakit')->count();
        $totalAlpha      = $absensiMap->where('status', 'alpha')->count();
        $totalBelumAbsen = max(0, $totalSiswa - $absensiMap->count());

        // Data Penjemputan Hari Ini untuk Tab Penjemputan
        $menungguPenjemputan = Penjemputan::with(['siswa', 'orangTua'])
            ->whereDate('waktu', today())
            ->where('status', 'menunggu')
            ->orderBy('waktu', 'desc')
            ->get();

        $riwayatHariIni = Penjemputan::with(['siswa.orangTua', 'orangTua'])
            ->whereDate('waktu', today())
            ->where('status', 'selesai')
            ->orderBy('waktu', 'desc')
            ->take(25)
            ->get();

        $tanggalTodayFormatted = $this->formatTanggalIndo(today()->toDateString());
        $activeTab = $request->input('tab', 'absensi');

        return view('guru.absensi', compact(
            'siswaList',
            'absensiMap',
            'tanggal',
            'tanggalFormatted',
            'tanggalTodayFormatted',
            'totalSiswa',
            'totalHadir',
            'totalIzin',
            'totalSakit',
            'totalAlpha',
            'totalBelumAbsen',
            'menungguPenjemputan',
            'riwayatHariIni',
            'activeTab'
        ));
    }

    /**
     * Proses Scan QR Code untuk Absensi Hadir Siswa
     */
    public function scanQr(Request $request)
    {
        $kode    = trim($request->input('kode'));
        $tanggal = $request->input('tanggal', today()->toDateString());

        if (!$kode) {
            return response()->json([
                'success' => false,
                'message' => 'Kode QR / NIS siswa tidak boleh kosong.'
            ], 400);
        }

        $siswa = Siswa::with('orangTua')
            ->where('qr_code_siswa', $kode)
            ->orWhere('nis', $kode)
            ->orWhere('id_siswa', $kode)
            ->first();

        if (!$siswa) {
            return response()->json([
                'success' => false,
                'message' => 'Data siswa dengan kode "' . $kode . '" tidak ditemukan di sistem.'
            ], 404);
        }

        $existing = Absensi::where('id_siswa', $siswa->id_siswa)
            ->whereDate('tanggal', $tanggal)
            ->first();

        if ($existing && $existing->status === 'hadir') {
            return response()->json([
                'success'        => true,
                'already_exists' => true,
                'message'        => 'Siswa "' . $siswa->nama . '" sudah tercatat hadir hari ini.',
                'data'           => [
                    'id_absensi'    => $existing->id_absensi,
                    'id_siswa'      => $siswa->id_siswa,
                    'nama'          => $siswa->nama,
                    'nis'           => $siswa->nis ?? '-',
                    'jenis_kelamin' => $siswa->jenis_kelamin ?? '-',
                    'status'        => 'hadir',
                    'keterangan'    => $existing->keterangan,
                ]
            ]);
        }

        $absensi = Absensi::updateOrCreate(
            [
                'id_siswa' => $siswa->id_siswa,
                'tanggal'  => $tanggal,
            ],
            [
                'id_user'    => Auth::id() ?? 1,
                'status'     => 'hadir',
                'keterangan' => null,
            ]
        );

        // Otomatis masukkan ke daftar penjemputan (menunggu) untuk hari ini
        if ($siswa->id_ortu_wali) {
            $sudahAdaPenjemputan = Penjemputan::where('id_siswa', $siswa->id_siswa)
                ->whereDate('waktu', $tanggal)
                ->exists();

            if (!$sudahAdaPenjemputan) {
                Penjemputan::create([
                    'id_user'      => Auth::id() ?? 1,
                    'id_siswa'     => $siswa->id_siswa,
                    'id_ortu_wali' => $siswa->id_ortu_wali,
                    'waktu'        => now(),
                    'keterangan'   => 'Hadir sekolah, siap dijemput',
                    'status'       => 'menunggu',
                ]);
            }
        }

        return response()->json([
            'success'        => true,
            'already_exists' => false,
            'message'        => 'Berhasil absen hadir! ' . $siswa->nama,
            'data'           => [
                'id_absensi'    => $absensi->id_absensi,
                'id_siswa'      => $siswa->id_siswa,
                'nama'          => $siswa->nama,
                'nis'           => $siswa->nis ?? '-',
                'jenis_kelamin' => $siswa->jenis_kelamin ?? '-',
                'tahun_ajaran'  => $siswa->tahun_ajaran ?? '-',
                'id_ortu_wali'  => $siswa->id_ortu_wali,
                'nama_ortu'     => $siswa->orangTua ? $siswa->orangTua->nama : '-',
                'no_telp_ortu'  => $siswa->orangTua ? $siswa->orangTua->no_telp : '-',
                'waktu'         => now()->format('H:i') . ' WIB',
                'status'        => 'hadir',
                'keterangan'    => $absensi->keterangan,
            ]
        ]);
    }

    /**
     * Update Status Absensi Manual (Hadir / Izin / Sakit / Alpha)
     */
    public function updateStatus(Request $request)
    {
        $validated = $request->validate([
            'id_siswa'   => 'required|exists:siswa,id_siswa',
            'tanggal'    => 'required|date',
            'status'     => 'required|in:hadir,izin,sakit,alpha',
            'keterangan' => 'nullable|required_if:status,izin,sakit|string|max:255',
        ], [
            'keterangan.required_if' => 'Keterangan wajib diisi untuk status Izin atau Sakit.',
        ]);

        $absensi = $this->syncAbsensiAndPenjemputan(
            (int) $validated['id_siswa'],
            $validated['tanggal'],
            $validated['status'],
            $validated['keterangan'] ?? null
        );

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Status kehadiran berhasil diperbarui.',
                'data'    => $absensi
            ]);
        }

        return back()->with('success', 'Status kehadiran siswa berhasil diperbarui.');
    }

    /**
     * Update Status Absensi Massal (Beberapa Siswa Sekaligus)
     */
    public function bulkUpdateStatus(Request $request)
    {
        $validated = $request->validate([
            'id_siswa'   => 'required|array|min:1',
            'id_siswa.*' => 'exists:siswa,id_siswa',
            'tanggal'    => 'required|date',
            'status'     => 'required|in:hadir,izin,sakit,alpha',
            'keterangan' => 'nullable|required_if:status,izin,sakit|string|max:255',
        ], [
            'keterangan.required_if' => 'Keterangan wajib diisi untuk status Izin atau Sakit.',
        ]);

        $ids = array_unique(array_map('intval', $validated['id_siswa']));
        foreach ($ids as $siswaId) {
            $this->syncAbsensiAndPenjemputan(
                $siswaId,
                $validated['tanggal'],
                $validated['status'],
                $validated['keterangan'] ?? null
            );
        }

        return back()->with('success', 'Status kehadiran ' . count($ids) . ' siswa berhasil diperbarui menjadi ' . strtoupper($validated['status']) . '.');
    }

    private function syncAbsensiAndPenjemputan(int $siswaId, string $tanggal, string $status, ?string $keterangan = null): Absensi
    {
        $absensi = Absensi::updateOrCreate(
            [
                'id_siswa' => $siswaId,
                'tanggal'  => $tanggal,
            ],
            [
                'id_user'    => Auth::id() ?? 1,
                'status'     => $status,
                // Status hadir tidak memerlukan keterangan (ditampilkan "-")
                'keterangan' => $status === 'hadir' ? null : (trim((string) $keterangan) ?: null),
            ]
        );

        $siswa = Siswa::find($siswaId);
        if ($siswa && $siswa->id_ortu_wali) {
            if ($status === 'hadir') {
                $exists = Penjemputan::where('id_siswa', $siswa->id_siswa)
                    ->whereDate('waktu', $tanggal)
                    ->exists();
                if (!$exists) {
                    Penjemputan::create([
                        'id_user'      => Auth::id() ?? 1,
                        'id_siswa'     => $siswa->id_siswa,
                        'id_ortu_wali' => $siswa->id_ortu_wali,
                        'waktu'        => now(),
                        'keterangan'   => 'Hadir sekolah, siap dijemput',
                        'status'       => 'menunggu',
                    ]);
                }
            } else {
                Penjemputan::where('id_siswa', $siswa->id_siswa)
                    ->whereDate('waktu', $tanggal)
                    ->where('status', 'menunggu')
                    ->delete();
            }
        }

        return $absensi;
    }

    /**
     * Daftar pilihan semester yang diambil dari Kalender Akademik.
     * Rentang tanggal semester = tanggal agenda paling awal s.d. paling akhir
     * pada tahun ajaran & semester yang sama.
     */
    private function getSemesterOptions()
    {
        try {
            return KalenderAkademik::whereNotNull('semester')
                ->selectRaw('tahun_ajaran, semester, MIN(tanggal) as mulai, MAX(tanggal) as selesai')
                ->groupBy('tahun_ajaran', 'semester')
                ->orderBy('tahun_ajaran', 'desc')
                ->orderBy('semester', 'desc')
                ->get()
                ->map(function ($row) {
                    return [
                        'key'     => $row->tahun_ajaran . '|' . $row->semester,
                        'label'   => $row->tahun_ajaran . ' - Semester ' . $row->semester,
                        'mulai'   => Carbon::parse($row->mulai)->toDateString(),
                        'selesai' => Carbon::parse($row->selesai)->toDateString(),
                    ];
                });
        } catch (\Throwable $e) {
            return collect();
        }
    }

    /**
     * Tentukan rentang tanggal riwayat berdasarkan input semester / tanggal.
     * Tanpa input apa pun, dipakai semester yang sedang berjalan (jika ada).
     */
    private function resolveRentangRiwayat(Request $request, $semesterOptions): array
    {
        $semesterKey = $request->input('semester');
        $hasTanggalInput = $request->filled('tanggal_mulai') || $request->filled('tanggal_selesai');

        if (!$semesterKey && !$hasTanggalInput) {
            $today = today()->toDateString();
            $current = $semesterOptions->first(fn ($s) => $today >= $s['mulai'] && $today <= $s['selesai']);
            if ($current) {
                return [$current['mulai'], $current['selesai'], $current['key']];
            }
        }

        $tanggalMulai   = $request->input('tanggal_mulai', today()->startOfMonth()->toDateString());
        $tanggalSelesai = $request->input('tanggal_selesai', today()->toDateString());

        try {
            $tanggalMulai   = Carbon::parse($tanggalMulai)->toDateString();
            $tanggalSelesai = Carbon::parse($tanggalSelesai)->toDateString();
        } catch (\Exception $e) {
            $tanggalMulai   = today()->startOfMonth()->toDateString();
            $tanggalSelesai = today()->toDateString();
        }

        return [$tanggalMulai, $tanggalSelesai, $semesterKey ?: ''];
    }

    /**
     * Tampilkan halaman Riwayat Presensi & Penjemputan Siswa
     */
    public function riwayat(Request $request)
    {
        $semesterOptions = $this->getSemesterOptions();
        [$tanggalMulai, $tanggalSelesai, $semesterKey] = $this->resolveRentangRiwayat($request, $semesterOptions);
        $statusFilter   = $request->input('status', 'all');

        $query = Absensi::with(['siswa.orangTua', 'user'])
            ->whereDate('tanggal', '>=', $tanggalMulai)
            ->whereDate('tanggal', '<=', $tanggalSelesai);

        if ($statusFilter && $statusFilter !== 'all') {
            $query->where('status', $statusFilter);
        }

        $riwayatList = $query->orderBy('tanggal', 'desc')
            ->orderBy('id_absensi', 'desc')
            ->get();

        // Ambil data penjemputan pada rentang tanggal yang sama
        $penjemputanMap = Penjemputan::with('orangTua')
            ->whereDate('waktu', '>=', $tanggalMulai)
            ->whereDate('waktu', '<=', $tanggalSelesai)
            ->orderBy('waktu', 'desc')
            ->get()
            ->keyBy(function ($item) {
                return $item->id_siswa . '_' . Carbon::parse($item->waktu)->toDateString();
            });

        $totalHadir = $riwayatList->where('status', 'hadir')->count();
        $totalIzin  = $riwayatList->where('status', 'izin')->count();
        $totalSakit = $riwayatList->where('status', 'sakit')->count();
        $totalAlpha = $riwayatList->where('status', 'alpha')->count();

        return view('guru.riwayat-presensi', compact(
            'riwayatList',
            'penjemputanMap',
            'tanggalMulai',
            'tanggalSelesai',
            'statusFilter',
            'semesterOptions',
            'semesterKey',
            'totalHadir',
            'totalIzin',
            'totalSakit',
            'totalAlpha'
        ));
    }

    /**
     * Bangun matriks Rekap Absensi Bulanan (1-31) untuk rentang bulan tertentu
     */
    private function buildMonthlyRecapData(Carbon $startDate, Carbon $endDate): array
    {
        $startDate = $startDate->copy()->startOfMonth();
        $endDate   = $endDate->copy()->startOfMonth();
        if ($startDate->gt($endDate)) {
            [$startDate, $endDate] = [$endDate, $startDate];
        }

        $monthCursors = [];
        $cursor = $startDate->copy();
        while ($cursor->lte($endDate) && count($monthCursors) < 24) {
            $monthCursors[] = $cursor->copy();
            $cursor->addMonth();
        }

        $rangeStart = $monthCursors[0]->copy()->startOfMonth()->toDateString();
        $rangeEnd   = end($monthCursors)->copy()->endOfMonth()->toDateString();

        $siswaList = Siswa::where('status', 'Aktif')->orderBy('nama', 'asc')->get();
        if ($siswaList->isEmpty()) {
            $siswaList = Siswa::orderBy('nama', 'asc')->get();
        }

        $absensiGrouped = Absensi::whereDate('tanggal', '>=', $rangeStart)
            ->whereDate('tanggal', '<=', $rangeEnd)
            ->get()
            ->groupBy(function ($item) {
                return Carbon::parse($item->tanggal)->format('Y-m');
            });

        $bulanIndo = [
            1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
            'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
        ];

        $months = [];
        foreach ($monthCursors as $mDate) {
            $ym          = $mDate->format('Y-m');
            $monthNum    = (int) $mDate->format('n');
            $bulanNama   = $bulanIndo[$monthNum];
            $tahun       = $mDate->format('Y');
            $daysInMonth = (int) $mDate->daysInMonth;

            $monthAbsensiBySiswa = ($absensiGrouped->get($ym) ?? collect())->groupBy('id_siswa');

            $rows = [];
            foreach ($siswaList as $idx => $siswa) {
                $siswaAbsensi = ($monthAbsensiBySiswa->get($siswa->id_siswa) ?? collect())
                    ->keyBy(fn ($a) => (int) Carbon::parse($a->tanggal)->format('j'));

                $days = [];
                $sCount = 0;
                $iCount = 0;
                $aCount = 0;

                for ($d = 1; $d <= $daysInMonth; $d++) {
                    $rec = $siswaAbsensi->get($d);
                    if (!$rec) {
                        $days[] = '';
                        continue;
                    }

                    $st = strtolower((string) $rec->status);
                    if ($st === 'hadir') {
                        $days[] = '.';
                    } elseif ($st === 'izin') {
                        $days[] = 'I';
                        $iCount++;
                    } elseif ($st === 'sakit') {
                        $days[] = 'S';
                        $sCount++;
                    } elseif ($st === 'alpha') {
                        $days[] = 'A';
                        $aCount++;
                    } else {
                        $days[] = '';
                    }
                }

                $jkRaw = strtolower(trim((string) ($siswa->jenis_kelamin ?? '')));
                $lp = ($jkRaw === 'l' || str_contains($jkRaw, 'laki'))
                    ? 'L'
                    : (($jkRaw === 'p' || str_contains($jkRaw, 'perempuan')) ? 'P' : '-');

                $rows[] = [
                    'no'   => $idx + 1,
                    'nama' => $siswa->nama,
                    'lp'   => $lp,
                    'days' => $days,
                    's'    => $sCount,
                    'i'    => $iCount,
                    'a'    => $aCount,
                    'ket'  => '',
                ];
            }

            $months[] = [
                'ym'            => $ym,
                'bulan_nama'    => $bulanNama,
                'bulan_upper'   => strtoupper($bulanNama),
                'tahun'         => $tahun,
                'days_in_month' => $daysInMonth,
                'sheet_name'    => $bulanNama . ' ' . $tahun,
                'rows'          => $rows,
            ];
        }

        return $months;
    }

    /**
     * Data Rekap Absensi Bulanan (matriks tanggal 1-31 per siswa) untuk Export PDF & Excel
     */
    public function rekapBulanan(Request $request)
    {
        $mulaiYm   = trim((string) $request->input('bulan_mulai', ''));
        $selesaiYm = trim((string) $request->input('bulan_selesai', ''));

        if (preg_match('/^(\d{4})-(\d{2})$/', $mulaiYm, $m1) && preg_match('/^(\d{4})-(\d{2})$/', $selesaiYm, $m2)) {
            $startDate = Carbon::createFromDate((int) $m1[1], max(1, min(12, (int) $m1[2])), 1);
            $endDate   = Carbon::createFromDate((int) $m2[1], max(1, min(12, (int) $m2[2])), 1);
            $months    = $this->buildMonthlyRecapData($startDate, $endDate);
        } elseif ($request->filled('bulan') && $request->filled('tahun')) {
            $bulan  = max(1, min(12, (int) $request->input('bulan')));
            $tahun  = max(2000, min(2100, (int) $request->input('tahun')));
            $date   = Carbon::createFromDate($tahun, $bulan, 1);
            $months = $this->buildMonthlyRecapData($date, $date);
        } else {
            $semesterOptions = $this->getSemesterOptions();
            [$tanggalMulai, $tanggalSelesai] = $this->resolveRentangRiwayat($request, $semesterOptions);
            $months = $this->buildMonthlyRecapData(Carbon::parse($tanggalMulai), Carbon::parse($tanggalSelesai));
        }

        return response()->json([
            'success' => true,
            'months'  => $months,
        ]);
    }

    /**
     * Tampilkan halaman Riwayat Penjemputan Pulang Siswa (terpisah dari Riwayat Presensi)
     */
    public function riwayatPenjemputan(Request $request)
    {
        $semesterOptions = $this->getSemesterOptions();
        [$tanggalMulai, $tanggalSelesai, $semesterKey] = $this->resolveRentangRiwayat($request, $semesterOptions);

        $penjemputanList = Penjemputan::with(['siswa', 'orangTua', 'user'])
            ->where('status', 'selesai')
            ->whereDate('waktu', '>=', $tanggalMulai)
            ->whereDate('waktu', '<=', $tanggalSelesai)
            ->orderBy('waktu', 'desc')
            ->get();

        return view('guru.riwayat-penjemputan', compact(
            'penjemputanList',
            'tanggalMulai',
            'tanggalSelesai',
            'semesterOptions',
            'semesterKey'
        ));
    }
}
