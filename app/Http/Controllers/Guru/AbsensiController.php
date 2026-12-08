<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Absensi;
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

        $riwayatHariIni = Penjemputan::with(['siswa', 'orangTua'])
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
            $jam = $existing->waktu_masuk ? Carbon::parse($existing->waktu_masuk)->format('H:i') . ' WIB' : '-';
            return response()->json([
                'success'        => true,
                'already_exists' => true,
                'message'        => 'Siswa "' . $siswa->nama . '" sudah tercatat hadir pada pukul ' . $jam . '.',
                'data'           => [
                    'id_absensi'    => $existing->id_absensi,
                    'id_siswa'      => $siswa->id_siswa,
                    'nama'          => $siswa->nama,
                    'nis'           => $siswa->nis ?? '-',
                    'jenis_kelamin' => $siswa->jenis_kelamin ?? '-',
                    'waktu_masuk'   => $jam,
                    'status'        => 'hadir',
                    'keterangan'    => $existing->keterangan,
                ]
            ]);
        }

        $waktuSekarang = now()->format('H:i:s');
        $absensi = Absensi::updateOrCreate(
            [
                'id_siswa' => $siswa->id_siswa,
                'tanggal'  => $tanggal,
            ],
            [
                'id_user'     => Auth::id() ?? 1,
                'waktu_masuk' => $waktuSekarang,
                'status'      => 'hadir',
                'keterangan'  => 'Scan QR Hadir',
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
                'waktu_masuk'   => Carbon::parse($waktuSekarang)->format('H:i') . ' WIB',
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
            'keterangan' => 'nullable|string|max:255',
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
                'message' => 'Status absensi berhasil diperbarui.',
                'data'    => $absensi
            ]);
        }

        return back()->with('success', 'Status absensi siswa berhasil diperbarui.');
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
            'keterangan' => 'nullable|string|max:255',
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

        return back()->with('success', 'Status absensi ' . count($ids) . ' siswa berhasil diperbarui menjadi ' . strtoupper($validated['status']) . '.');
    }

    private function syncAbsensiAndPenjemputan(int $siswaId, string $tanggal, string $status, ?string $keterangan = null): Absensi
    {
        $waktuMasuk = $status === 'hadir' ? now()->format('H:i:s') : null;

        $absensi = Absensi::updateOrCreate(
            [
                'id_siswa' => $siswaId,
                'tanggal'  => $tanggal,
            ],
            [
                'id_user'     => Auth::id() ?? 1,
                'waktu_masuk' => $waktuMasuk,
                'status'      => $status,
                'keterangan'  => $keterangan ?: ucfirst($status),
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
     * Tampilkan halaman Riwayat Presensi & Penjemputan Siswa
     */
    public function riwayat(Request $request)
    {
        $tanggalMulai   = $request->input('tanggal_mulai', today()->startOfMonth()->toDateString());
        $tanggalSelesai = $request->input('tanggal_selesai', today()->toDateString());
        $statusFilter   = $request->input('status', 'all');

        try {
            $tanggalMulai   = Carbon::parse($tanggalMulai)->toDateString();
            $tanggalSelesai = Carbon::parse($tanggalSelesai)->toDateString();
        } catch (\Exception $e) {
            $tanggalMulai   = today()->startOfMonth()->toDateString();
            $tanggalSelesai = today()->toDateString();
        }

        $query = Absensi::with(['siswa.orangTua', 'user'])
            ->whereDate('tanggal', '>=', $tanggalMulai)
            ->whereDate('tanggal', '<=', $tanggalSelesai);

        if ($statusFilter && $statusFilter !== 'all') {
            $query->where('status', $statusFilter);
        }

        $riwayatList = $query->orderBy('tanggal', 'desc')
            ->orderBy('waktu_masuk', 'desc')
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
            'totalHadir',
            'totalIzin',
            'totalSakit',
            'totalAlpha'
        ));
    }
}
