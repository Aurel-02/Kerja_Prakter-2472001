<?php

namespace App\Http\Controllers;

use App\Models\OrangTuaWali;
use App\Models\Siswa;
use Illuminate\Http\Request;

class SiswaController extends Controller
{
    /**
     * Tampilkan data siswa (mendukung peran Admin maupun Guru)
     */
    public function index()
    {
        $siswaList = Siswa::with('orangTua')
            ->orderBy('nama', 'asc')
            ->get();

        $tahunAjaranOptions = $siswaList
            ->pluck('tahun_ajaran')
            ->map(fn ($ta) => trim((string) ($ta ?: '2026/2027')))
            ->filter()
            ->unique()
            ->sortDesc()
            ->values();

        if (request()->routeIs('guru.*')) {
            return view('guru.siswa', compact('siswaList', 'tahunAjaranOptions'));
        }

        $orangTuaList = OrangTuaWali::orderBy('nama', 'asc')->get();
        $nextNis = $this->generateUniqueNis();

        return view('admin.siswa', compact('siswaList', 'orangTuaList', 'nextNis', 'tahunAjaranOptions'));
    }

    /**
     * Simpan data siswa baru beserta data orang tua/wali (Admin)
     */
    public function store(Request $request)
    {
        $ortuMode = $request->input('ortu_mode', 'baru');

        $rules = [
            'nama'          => 'required|string|max:255',
            'nis'           => 'nullable|string|max:50|unique:siswa,nis',
            'jenis_kelamin' => 'required|string|max:20',
            'tahun_ajaran'  => 'nullable|string|max:50',
            'ortu_mode'     => 'nullable|in:baru,existing',
        ];

        if ($ortuMode === 'existing') {
            $rules['id_ortu_wali'] = 'required|exists:orang_tua_wali,id_ortu_wali';
        } else {
            $rules['nama_ortu'] = 'required|string|max:255';
            $rules['no_telp_ortu'] = 'required|string|max:50';
        }

        $request->validate($rules, [
            'nama.required'         => 'Nama siswa wajib diisi.',
            'nis.unique'            => 'NIS ini sudah terdaftar.',
            'id_ortu_wali.required' => 'Silakan pilih orang tua / wali yang sudah terdaftar.',
            'id_ortu_wali.exists'   => 'Data orang tua / wali yang dipilih tidak ditemukan.',
            'nama_ortu.required'    => 'Nama orang tua / wali wajib diisi.',
            'no_telp_ortu.required' => 'Nomor telepon orang tua wajib diisi.',
        ]);

        if ($ortuMode === 'existing') {
            $ortuId = (int) $request->id_ortu_wali;
        } else {
            $qrCodePenjemput = $this->generateUniqueOrtuQr();

            $ortu = OrangTuaWali::create([
                'nama'              => $request->nama_ortu,
                'no_telp'           => $request->no_telp_ortu,
                'qr_code_penjemput' => $qrCodePenjemput,
            ]);
            $ortuId = $ortu->id_ortu_wali;
        }

        $nis = trim((string) $request->input('nis', '')) ?: $this->generateUniqueNis();
        $qrCodeSiswa = $this->generateUniqueSiswaQr();

        Siswa::create([
            'nama'          => $request->nama,
            'nis'           => $nis,
            'jenis_kelamin' => $request->jenis_kelamin,
            'tahun_ajaran'  => $request->tahun_ajaran ?: '2026/2027',
            'status'        => 'aktif',
            'id_ortu_wali'  => $ortuId,
            'qr_code_siswa' => $qrCodeSiswa,
        ]);

        $msg = $ortuMode === 'existing'
            ? 'Data siswa berhasil ditambahkan dan dihubungkan ke QR Orang Tua yang sama.'
            : 'Data siswa dan data orang tua berhasil ditambahkan.';

        return redirect()->route('admin.siswa')->with('success', $msg);
    }

    private function generateUniqueNis(): string
    {
        $existingNis = Siswa::pluck('nis');
        $prefix = 'TK-' . date('y');
        $maxNum = 0;
        $padLen = 2;

        // Lanjutkan urutan angka dari NIS terakhir/terbesar yang sudah terdaftar
        foreach ($existingNis as $nis) {
            if (preg_match('/^(.*?)(\d+)$/', trim((string) $nis), $m)) {
                $numStr = $m[2];
                $num = (int) $numStr;
                if ($num > $maxNum) {
                    $maxNum = $num;
                    $prefix = $m[1];
                    $padLen = strlen($numStr);
                }
            }
        }

        $nextNumber = $maxNum + 1;
        do {
            $code = $prefix . str_pad((string) $nextNumber, $padLen, '0', STR_PAD_LEFT);
            $nextNumber++;
        } while (Siswa::where('nis', $code)->exists());

        return $code;
    }

    private function generateUniqueSiswaQr(): string
    {
        $nextNumber = (int) Siswa::max('id_siswa') + 1;
        do {
            $code = 'SISWA-TK-' . str_pad((string) $nextNumber, 3, '0', STR_PAD_LEFT);
            $nextNumber++;
        } while (Siswa::where('qr_code_siswa', $code)->exists());

        return $code;
    }

    private function generateUniqueOrtuQr(): string
    {
        $nextNumber = (int) OrangTuaWali::max('id_ortu_wali') + 1;
        do {
            $code = 'ORTU-TK-' . str_pad((string) $nextNumber, 3, '0', STR_PAD_LEFT);
            $nextNumber++;
        } while (OrangTuaWali::where('qr_code_penjemput', $code)->exists());

        return $code;
    }

    /**
     * Update data siswa beserta data orang tua/wali (Admin)
     */
    public function update(Request $request, $id)
    {
        $siswa = Siswa::findOrFail($id);
        $ortuId = $siswa->id_ortu_wali;

        $request->validate([
            'nama'              => 'required|string|max:255',
            'nis'               => 'required|string|max:50|unique:siswa,nis,' . $id . ',id_siswa',
            'jenis_kelamin'     => 'required|string|max:20',
            'tahun_ajaran'      => 'nullable|string|max:50',
            'qr_code_siswa'     => 'required|string|max:255|unique:siswa,qr_code_siswa,' . $id . ',id_siswa',
            'nama_ortu'         => 'required|string|max:255',
            'no_telp_ortu'      => 'required|string|max:50',
            'qr_code_penjemput' => 'required|string|max:255|unique:orang_tua_wali,qr_code_penjemput,' . ($ortuId ?: 'NULL') . ',id_ortu_wali',
        ], [
            'nama.required'              => 'Nama siswa wajib diisi.',
            'nis.required'               => 'NIS siswa wajib diisi.',
            'nis.unique'                 => 'NIS ini sudah terdaftar.',
            'qr_code_siswa.required'     => 'Kode QR siswa wajib diisi.',
            'qr_code_siswa.unique'       => 'Kode QR siswa ini sudah digunakan oleh siswa lain.',
            'nama_ortu.required'         => 'Nama orang tua / wali wajib diisi.',
            'no_telp_ortu.required'      => 'Nomor telepon orang tua wajib diisi.',
            'qr_code_penjemput.required' => 'Kode QR penjemput wajib diisi.',
            'qr_code_penjemput.unique'   => 'Kode QR penjemput ini sudah digunakan oleh orang tua lain.',
        ]);

        if ($siswa->orangTua) {
            $siswa->orangTua->update([
                'nama'              => $request->nama_ortu,
                'no_telp'           => $request->no_telp_ortu,
                'qr_code_penjemput' => trim($request->qr_code_penjemput),
            ]);
        } else {
            $ortu = OrangTuaWali::create([
                'nama'              => $request->nama_ortu,
                'no_telp'           => $request->no_telp_ortu,
                'qr_code_penjemput' => trim($request->qr_code_penjemput),
            ]);
            $siswa->id_ortu_wali = $ortu->id_ortu_wali;
        }

        $siswa->update([
            'nama'          => $request->nama,
            'nis'           => $request->nis,
            'jenis_kelamin' => $request->jenis_kelamin,
            'tahun_ajaran'  => $request->tahun_ajaran ?: $siswa->tahun_ajaran,
            'qr_code_siswa' => trim($request->qr_code_siswa),
        ]);

        return redirect()->route('admin.siswa')
            ->with('success', 'Data siswa dan orang tua berhasil diperbarui.');
    }

    /**
     * Hapus data siswa (hapus otomatis data orang tua jika tidak terhubung ke siswa lain)
     */
    public function destroy($id)
    {
        $siswa = Siswa::findOrFail($id);
        $nama = $siswa->nama;
        $ortuId = $siswa->id_ortu_wali;
        $siswa->delete();

        $ortuDihapus = false;
        if ($ortuId) {
            $sisaAnak = Siswa::where('id_ortu_wali', $ortuId)->count();
            if ($sisaAnak === 0) {
                OrangTuaWali::where('id_ortu_wali', $ortuId)->delete();
                $ortuDihapus = true;
            }
        }

        $msg = $ortuDihapus
            ? 'Data siswa ' . $nama . ' beserta data orang tua/wali terkait berhasil dihapus.'
            : 'Data siswa ' . $nama . ' berhasil dihapus. Data orang tua/wali tetap disimpan karena masih terhubung dengan siswa lain.';

        return redirect()->route('admin.siswa')->with('success', $msg);
    }
}
