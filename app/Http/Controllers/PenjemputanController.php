<?php

namespace App\Http\Controllers;

use App\Models\OrangTuaWali;
use App\Models\Penjemputan;
use App\Models\Siswa;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PenjemputanController extends Controller
{
    /**
     * Arahkan ke halaman terpadu Absensi & Penjemputan QR (Tab Penjemputan)
     */
    public function scanQr()
    {
        $prefix = request()->routeIs('admin.*') ? 'admin' : 'guru';
        return redirect()->route($prefix . '.absensi', ['tab' => 'penjemputan']);
    }

    /**
     * Cek QR Otomatis (Tanpa harus memilih siswa terlebih dahulu):
     * Mengenali QR Penjemput (Orang Tua) maupun QR Siswa & mengecek status jemput hari ini.
     */
    public function cekOtomatis(Request $request)
    {
        $kode = trim((string) $request->input('kode'));
        if ($kode === '') {
            return response()->json([
                'success' => false,
                'message' => 'Kode QR tidak boleh kosong.',
            ], 400);
        }

        // 1. Prioritaskan pencocokan kode QR spesifik (qr_code_penjemput / qr_code_siswa / nis)
        $ortu = OrangTuaWali::where('qr_code_penjemput', $kode)->first();
        $siswa = null;

        if (!$ortu) {
            $siswa = Siswa::with('orangTua')
                ->where('qr_code_siswa', $kode)
                ->orWhere('nis', $kode)
                ->first();
        }

        // 2. Fallback pencarian berdasarkan primary key ID jika belum ditemukan
        if (!$ortu && !$siswa) {
            $ortu = OrangTuaWali::where('id_ortu_wali', $kode)->first();
            if (!$ortu) {
                $siswa = Siswa::with('orangTua')->where('id_siswa', $kode)->first();
            }
        }

        if ($ortu) {
            $anakList = $ortu->siswa()->where('status', 'Aktif')->orderBy('nama', 'asc')->get();
            if ($anakList->isEmpty()) {
                $anakList = $ortu->siswa()->orderBy('nama', 'asc')->get();
            }

            if ($anakList->isEmpty()) {
                return response()->json([
                    'success' => false,
                    'type' => 'ortu',
                    'message' => 'QR Code atas nama "' . $ortu->nama . '" belum terhubung dengan data siswa di sistem.',
                ], 404);
            }

            $belumDijemput = [];
            $sudahDijemput = [];

            foreach ($anakList as $anak) {
                $selesai = Penjemputan::where('id_siswa', $anak->id_siswa)
                    ->whereDate('waktu', today())
                    ->where('status', 'selesai')
                    ->latest('waktu')
                    ->first();

                if ($selesai) {
                    $sudahDijemput[] = [
                        'id_siswa' => $anak->id_siswa,
                        'nama' => $anak->nama,
                        'nis' => $anak->nis ?? '-',
                        'waktu' => $selesai->waktu->format('H:i') . ' WIB',
                    ];
                } else {
                    $belumDijemput[] = [
                        'id_siswa' => $anak->id_siswa,
                        'nama' => $anak->nama,
                        'nis' => $anak->nis ?? '-',
                    ];
                }
            }

            if (count($belumDijemput) === 0) {
                $ringkasan = collect($sudahDijemput)
                    ->map(fn ($item) => '<strong>' . e($item['nama']) . '</strong> (' . $item['waktu'] . ')')
                    ->implode(', ');

                return response()->json([
                    'success' => true,
                    'type' => 'ortu',
                    'already_picked_up' => true,
                    'penjemput' => [
                        'id_ortu_wali' => $ortu->id_ortu_wali,
                        'nama' => $ortu->nama,
                        'no_telp' => $ortu->no_telp ?? '-',
                    ],
                    'sudah_dijemput_list' => $sudahDijemput,
                    'message' => 'Siswa ' . $ringkasan . ' sudah selesai dijemput hari ini.',
                ]);
            }

            return response()->json([
                'success' => true,
                'type' => 'ortu',
                'already_picked_up' => false,
                'penjemput' => [
                    'id_ortu_wali' => $ortu->id_ortu_wali,
                    'nama' => $ortu->nama,
                    'no_telp' => $ortu->no_telp ?? '-',
                ],
                'siswa_list' => $belumDijemput,
                'sudah_dijemput_list' => $sudahDijemput,
                'message' => 'QR Code penjemput atas nama ' . $ortu->nama . ' terverifikasi.',
            ]);
        }

        if ($siswa) {
            $sudahDijemput = Penjemputan::where('id_siswa', $siswa->id_siswa)
                ->whereDate('waktu', today())
                ->where('status', 'selesai')
                ->latest('waktu')
                ->first();

            return response()->json([
                'success' => true,
                'type' => 'siswa',
                'already_picked_up' => (bool) $sudahDijemput,
                'siswa' => [
                    'id_siswa' => $siswa->id_siswa,
                    'nama' => $siswa->nama,
                    'nis' => $siswa->nis ?? '-',
                    'jenis_kelamin' => $siswa->jenis_kelamin ?? '-',
                    'tahun_ajaran' => $siswa->tahun_ajaran ?? '-',
                    'status' => $siswa->status ?? 'Aktif',
                    'id_ortu_wali' => $siswa->id_ortu_wali,
                    'nama_ortu' => $siswa->orangTua ? $siswa->orangTua->nama : 'Belum dihubungkan',
                    'no_telp_ortu' => $siswa->orangTua ? $siswa->orangTua->no_telp : '-',
                ],
                'sudah_dijemput' => $sudahDijemput ? [
                    'waktu' => $sudahDijemput->waktu->format('H:i') . ' WIB',
                    'keterangan' => $sudahDijemput->keterangan,
                ] : null,
                'message' => $sudahDijemput
                    ? 'Siswa <strong>' . e($siswa->nama) . '</strong> sudah dijemput hari ini pada pukul ' . $sudahDijemput->waktu->format('H:i') . ' WIB.'
                    : 'Berhasil di-scan! Nama Siswa: ' . $siswa->nama,
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Kode QR "' . $kode . '" tidak ditemukan atau belum terdaftar di sistem.',
        ], 404);
    }

    /**
     * Langkah 1: Cek & Validasi Kode QR Siswa
     */
    public function cekSiswa(Request $request)
    {
        $kode = trim($request->input('kode'));
        if (!$kode) {
            return response()->json([
                'success' => false,
                'message' => 'Kode QR siswa tidak boleh kosong.'
            ], 400);
        }

        // Cari berdasarkan qr_code_siswa, nis, atau id_siswa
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

        // Cek apakah siswa sudah absen pulang (menunggu jemputan) hari ini
        $sedangMenunggu = Penjemputan::where('id_siswa', $siswa->id_siswa)
            ->whereDate('waktu', today())
            ->where('status', 'menunggu')
            ->latest('waktu')
            ->first();

        // Cek apakah siswa sudah selesai dijemput hari ini
        $sudahDijemput = Penjemputan::where('id_siswa', $siswa->id_siswa)
            ->whereDate('waktu', today())
            ->where('status', 'selesai')
            ->latest('waktu')
            ->first();

        return response()->json([
            'success' => true,
            'message' => 'Berhasil di-scan! Nama Siswa: ' . $siswa->nama,
            'siswa' => [
                'id_siswa' => $siswa->id_siswa,
                'nama' => $siswa->nama,
                'nis' => $siswa->nis ?? '-',
                'jenis_kelamin' => $siswa->jenis_kelamin ?? '-',
                'tahun_ajaran' => $siswa->tahun_ajaran ?? '-',
                'status' => $siswa->status ?? 'Aktif',
                'id_ortu_wali' => $siswa->id_ortu_wali,
                'nama_ortu' => $siswa->orangTua ? $siswa->orangTua->nama : 'Belum dihubungkan',
                'no_telp_ortu' => $siswa->orangTua ? $siswa->orangTua->no_telp : '-',
            ],
            'sedang_menunggu' => $sedangMenunggu ? [
                'id_penjemputan' => $sedangMenunggu->id_penjemputan,
                'waktu' => $sedangMenunggu->waktu->format('H:i') . ' WIB',
            ] : null,
            'sudah_dijemput' => $sudahDijemput ? [
                'waktu' => $sudahDijemput->waktu->format('H:i') . ' WIB',
                'keterangan' => $sudahDijemput->keterangan,
            ] : null,
        ]);
    }

    /**
     * Simpan status Absen Pulang Siswa Dulu (Status: menunggu penjemput)
     */
    public function absenPulangSiswa(Request $request)
    {
        $request->validate([
            'id_siswa' => 'required|exists:siswa,id_siswa',
        ]);

        $siswa = Siswa::with('orangTua')->findOrFail($request->id_siswa);

        if (!$siswa->id_ortu_wali) {
            return response()->json([
                'success' => false,
                'message' => 'Siswa "' . $siswa->nama . '" belum memiliki data Orang Tua / Wali yang terhubung.'
            ], 422);
        }

        // Cek apakah sudah ada dalam daftar tunggu hari ini
        $existing = Penjemputan::where('id_siswa', $siswa->id_siswa)
            ->whereDate('waktu', today())
            ->where('status', 'menunggu')
            ->first();

        if ($existing) {
            return response()->json([
                'success' => true,
                'already_exists' => true,
                'message' => 'Siswa "' . $siswa->nama . '" sudah tercatat di daftar absen pulang.',
                'data' => [
                    'id_penjemputan' => $existing->id_penjemputan,
                    'id_siswa' => $siswa->id_siswa,
                    'nama' => $siswa->nama,
                    'nis' => $siswa->nis ?? '-',
                    'jenis_kelamin' => $siswa->jenis_kelamin ?? '-',
                    'tahun_ajaran' => $siswa->tahun_ajaran ?? '-',
                    'id_ortu_wali' => $siswa->id_ortu_wali,
                    'nama_ortu' => $siswa->orangTua ? $siswa->orangTua->nama : '-',
                    'no_telp_ortu' => $siswa->orangTua ? $siswa->orangTua->no_telp : '-',
                    'waktu' => $existing->waktu->format('H:i') . ' WIB',
                ]
            ]);
        }

        $penjemputan = Penjemputan::create([
            'id_user' => Auth::id() ?? 1,
            'id_siswa' => $siswa->id_siswa,
            'id_ortu_wali' => $siswa->id_ortu_wali,
            'waktu' => now(),
            'keterangan' => 'Siswa sudah absen pulang, menunggu penjemput',
            'status' => 'menunggu',
        ]);

        return response()->json([
            'success' => true,
            'already_exists' => false,
            'message' => 'Absen pulang siswa "' . $siswa->nama . '" berhasil dicatat!',
            'data' => [
                'id_penjemputan' => $penjemputan->id_penjemputan,
                'id_siswa' => $siswa->id_siswa,
                'nama' => $siswa->nama,
                'nis' => $siswa->nis ?? '-',
                'jenis_kelamin' => $siswa->jenis_kelamin ?? '-',
                'tahun_ajaran' => $siswa->tahun_ajaran ?? '-',
                'id_ortu_wali' => $siswa->id_ortu_wali,
                'nama_ortu' => $siswa->orangTua ? $siswa->orangTua->nama : '-',
                'no_telp_ortu' => $siswa->orangTua ? $siswa->orangTua->no_telp : '-',
                'waktu' => $penjemputan->waktu->format('H:i') . ' WIB',
            ]
        ]);
    }

    /**
     * Langkah 2: Cek & Verifikasi Kode QR Orang Tua / Wali terhadap Siswa Terpilih
     */
    public function cekOrtu(Request $request)
    {
        $idSiswa = $request->input('id_siswa');
        $kodeOrtu = trim($request->input('kode_ortu'));

        if (!$idSiswa || !$kodeOrtu) {
            return response()->json([
                'success' => false,
                'message' => 'Data siswa dan kode penjemput wajib diisi.'
            ], 400);
        }

        $siswa = Siswa::with('orangTua')->find($idSiswa);
        if (!$siswa) {
            return response()->json([
                'success' => false,
                'message' => 'Data siswa tidak ditemukan.'
            ], 404);
        }

        // Cari orang tua berdasarkan qr_code_penjemput atau id_ortu_wali
        $ortuScanned = OrangTuaWali::where('qr_code_penjemput', $kodeOrtu)
            ->orWhere('id_ortu_wali', $kodeOrtu)
            ->first();

        if (!$ortuScanned) {
            return response()->json([
                'success' => false,
                'matched' => false,
                'message' => 'Kode QR penjemput tidak terdaftar dalam database sistem.',
                'siswa' => [
                    'nama' => $siswa->nama,
                    'nama_ortu_sah' => $siswa->orangTua ? $siswa->orangTua->nama : '-',
                ]
            ], 404);
        }

        // Cek kesesuaian orang tua penjemput dengan orang tua terdaftar siswa
        $isMatch = ($siswa->id_ortu_wali && $siswa->id_ortu_wali == $ortuScanned->id_ortu_wali);

        if (!$isMatch) {
            return response()->json([
                'success' => true,
                'matched' => false,
                'message' => 'QR Code penjemput TIDAK COCOK dengan orang tua / wali terdaftar!',
                'penjemput' => [
                    'nama' => $ortuScanned->nama,
                    'no_telp' => $ortuScanned->no_telp,
                ],
                'siswa' => [
                    'nama' => $siswa->nama,
                    'nama_ortu_sah' => $siswa->orangTua ? $siswa->orangTua->nama : 'Belum Ditentukan',
                ]
            ]);
        }

        // Cek apakah siswa sudah dijemput hari ini
        $sudahDijemput = Penjemputan::where('id_siswa', $siswa->id_siswa)
            ->whereDate('waktu', today())
            ->where('status', 'selesai')
            ->latest('waktu')
            ->first();

        if ($sudahDijemput) {
            return response()->json([
                'success' => true,
                'matched' => true,
                'already_picked_up' => true,
                'message' => 'Siswa <strong>' . e($siswa->nama) . '</strong> sudah dijemput hari ini pada pukul ' . $sudahDijemput->waktu->format('H:i') . ' WIB.',
                'penjemput' => [
                    'id_ortu_wali' => $ortuScanned->id_ortu_wali,
                    'nama' => $ortuScanned->nama,
                    'no_telp' => $ortuScanned->no_telp,
                ],
                'siswa' => [
                    'id_siswa' => $siswa->id_siswa,
                    'nama' => $siswa->nama,
                    'nis' => $siswa->nis ?? '-',
                ],
                'sudah_dijemput' => [
                    'waktu' => $sudahDijemput->waktu->format('H:i') . ' WIB',
                ],
            ]);
        }

        // Verifikasi Sukses dan Cocok
        return response()->json([
            'success' => true,
            'matched' => true,
            'already_picked_up' => false,
            'message' => 'Verifikasi berhasil! Penjemput cocok dan terverifikasi.',
            'penjemput' => [
                'id_ortu_wali' => $ortuScanned->id_ortu_wali,
                'nama' => $ortuScanned->nama,
                'no_telp' => $ortuScanned->no_telp,
            ],
            'siswa' => [
                'id_siswa' => $siswa->id_siswa,
                'nama' => $siswa->nama,
                'nis' => $siswa->nis ?? '-',
            ]
        ]);
    }

    /**
     * Normalisasi nomor telepon menjadi format 62... untuk tautan wa.me.
     */
    public static function normalizeWaPhone(?string $phone): ?string
    {
        $digits = preg_replace('/\D+/', '', (string) $phone);
        if (!$digits || strlen($digits) < 8) {
            return null;
        }

        if (str_starts_with($digits, '0')) {
            return '62' . substr($digits, 1);
        }

        if (str_starts_with($digits, '8')) {
            return '62' . $digits;
        }

        return $digits;
    }

    /**
     * Susun tautan wa.me notifikasi penjemputan ke WhatsApp orang tua siswa.
     *
     * @param  iterable<int, Penjemputan>  $records
     */
    public static function buildPickupWaLinks(iterable $records): array
    {
        $items = collect($records)->filter(fn ($p) => $p instanceof Penjemputan);
        if ($items->isEmpty()) {
            return [];
        }

        $bulanIndo = [
            1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
            'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember',
        ];

        $links = [];
        $grouped = $items->groupBy(function (Penjemputan $p) {
            $raw = $p->siswa?->orangTua?->no_telp ?: $p->orangTua?->no_telp;
            return self::normalizeWaPhone($raw) ?: 'invalid';
        });

        foreach ($grouped as $waNumber => $group) {
            if ($waNumber === 'invalid') {
                continue;
            }

            /** @var Penjemputan $first */
            $first = $group->first();
            $namaOrtu = $first->siswa?->orangTua?->nama
                ?? $first->orangTua?->nama
                ?? 'Orang Tua / Wali';

            $waktu = Carbon::parse($first->waktu);
            $tanggalStr = $waktu->format('d') . ' ' . $bulanIndo[(int) $waktu->format('n')] . ' ' . $waktu->format('Y');
            $jamStr = $waktu->format('H:i') . ' WIB';

            $ket = trim((string) $first->keterangan);
            $infoPenjemput = ($ket !== '' && $ket !== '-')
                ? 'Diwakilkan / Keterangan: ' . $ket
                : 'Dijemput oleh: ' . ($first->orangTua?->nama ?? $namaOrtu) . ' (Terverifikasi QR)';

            if ($group->count() === 1) {
                $namaSiswa = $first->siswa?->nama ?? 'Siswa';
                $text = "Halo *{$namaOrtu}*,\n\n"
                    . "Kami informasikan bahwa ananda *{$namaSiswa}* telah selesai dijemput pulang dari *TK Harapan Bunda*.\n\n"
                    . "Tanggal: {$tanggalStr}\n"
                    . "Waktu: {$jamStr}\n"
                    . "{$infoPenjemput}\n\n"
                    . "Terima kasih.";
            } else {
                $daftarAnak = $group
                    ->map(fn (Penjemputan $p) => '- *' . ($p->siswa?->nama ?? 'Siswa') . '*')
                    ->implode("\n");

                $text = "Halo Bapak/Ibu *{$namaOrtu}*,\n\n"
                    . "Kami informasikan bahwa putra/putri Anda berikut ini telah selesai dijemput pulang dari *TK Harapan Bunda*:\n"
                    . "{$daftarAnak}\n\n"
                    . "Tanggal: {$tanggalStr}\n"
                    . "Waktu: {$jamStr}\n"
                    . "{$infoPenjemput}\n\n"
                    . "Terima kasih.";
            }

            $links[] = [
                'no_telp' => $waNumber,
                'nama_ortu' => $namaOrtu,
                'url' => 'https://wa.me/' . $waNumber . '?text=' . rawurlencode($text),
            ];
        }

        return $links;
    }

    /**
     * Konfirmasi & Simpan Riwayat Penjemputan
     */
    public function simpanPenjemputan(Request $request)
    {
        $request->validate([
            'id_siswa' => 'nullable|exists:siswa,id_siswa',
            'id_siswa_list' => 'nullable|array|min:1',
            'id_siswa_list.*' => 'exists:siswa,id_siswa',
            'id_ortu_wali' => 'required|exists:orang_tua_wali,id_ortu_wali',
            'keterangan' => 'nullable|string|max:500',
        ]);

        $siswaIds = collect($request->input('id_siswa_list', []));
        if ($siswaIds->isEmpty() && $request->filled('id_siswa')) {
            $siswaIds = collect([$request->input('id_siswa')]);
        }

        $siswaIds = $siswaIds->filter()->unique()->values();
        if ($siswaIds->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'Pilih minimal satu siswa untuk dicatat penjemputannya.',
            ], 422);
        }

        $keterangan = trim((string) $request->keterangan) ?: '-';
        $savedItems = [];
        $savedModels = [];

        foreach ($siswaIds as $idSiswa) {
            // Cek apakah siswa sudah ada dalam daftar tunggu hari ini
            $penjemputan = Penjemputan::where('id_siswa', $idSiswa)
                ->whereDate('waktu', today())
                ->where('status', 'menunggu')
                ->first();

            if ($penjemputan) {
                $penjemputan->update([
                    'id_user' => Auth::id() ?? 1,
                    'id_ortu_wali' => $request->id_ortu_wali,
                    'waktu' => now(),
                    'keterangan' => $keterangan,
                    'status' => 'selesai',
                ]);
            } else {
                $penjemputan = Penjemputan::create([
                    'id_user' => Auth::id() ?? 1,
                    'id_siswa' => $idSiswa,
                    'id_ortu_wali' => $request->id_ortu_wali,
                    'waktu' => now(),
                    'keterangan' => $keterangan,
                    'status' => 'selesai',
                ]);
            }

            $penjemputan->load(['siswa.orangTua', 'orangTua']);
            $savedModels[] = $penjemputan;
            $singleWaLinks = self::buildPickupWaLinks([$penjemputan]);

            $savedItems[] = [
                'id_penjemputan' => $penjemputan->id_penjemputan,
                'id_siswa' => $penjemputan->id_siswa,
                'nama_siswa' => $penjemputan->siswa->nama ?? 'Siswa',
                'nama_ortu' => $penjemputan->orangTua->nama ?? 'Orang Tua / Wali',
                'waktu' => $penjemputan->waktu->format('H:i') . ' WIB',
                'keterangan' => $penjemputan->keterangan,
                'wa_url' => $singleWaLinks[0]['url'] ?? null,
            ];
        }

        $waLinks = self::buildPickupWaLinks($savedModels);
        $namaList = collect($savedItems)->pluck('nama_siswa')->implode(', ');

        return response()->json([
            'success' => true,
            'message' => 'Penjemputan ' . $namaList . ' berhasil dicatat!',
            'data' => $savedItems[0],
            'items' => $savedItems,
            'wa_url' => $waLinks[0]['url'] ?? null,
            'wa_links' => $waLinks,
        ]);
    }
}
