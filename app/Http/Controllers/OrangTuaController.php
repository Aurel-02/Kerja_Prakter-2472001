<?php

namespace App\Http\Controllers;

use App\Models\OrangTuaWali;
use Illuminate\Http\Request;

class OrangTuaController extends Controller
{
    /**
     * Tampilkan daftar Orang Tua / Wali (mendukung peran Admin maupun Guru)
     */
    public function index()
    {
        $orangTuaList = OrangTuaWali::with('siswa')
            ->orderBy('nama', 'asc')
            ->get();

        if (request()->routeIs('guru.*')) {
            return view('guru.orang-tua', compact('orangTuaList'));
        }

        return view('admin.orang-tua', compact('orangTuaList'));
    }

    /**
     * Simpan data Orang Tua / Wali baru (Admin)
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama'    => 'required|string|max:255',
            'no_telp' => 'required|string|max:50',
        ], [
            'nama.required'    => 'Nama orang tua / wali wajib diisi.',
            'no_telp.required' => 'Nomor telepon wajib diisi.',
        ]);

        $nextNumber = (int) OrangTuaWali::max('id_ortu_wali') + 1;
        do {
            $qrCode = 'ORTU-TK-' . str_pad((string) $nextNumber, 3, '0', STR_PAD_LEFT);
            $nextNumber++;
        } while (OrangTuaWali::where('qr_code_penjemput', $qrCode)->exists());

        OrangTuaWali::create([
            'nama'              => $request->nama,
            'no_telp'           => $request->no_telp,
            'qr_code_penjemput' => $qrCode,
        ]);

        return redirect()->route('admin.orang-tua')
            ->with('success', 'Data orang tua / wali berhasil ditambahkan.');
    }

    /**
     * Update data Orang Tua / Wali (Admin)
     */
    public function update(Request $request, $id)
    {
        $ortu = OrangTuaWali::findOrFail($id);

        $request->validate([
            'nama'              => 'required|string|max:255',
            'no_telp'           => 'required|string|max:50',
            'qr_code_penjemput' => 'required|string|max:255|unique:orang_tua_wali,qr_code_penjemput,' . $id . ',id_ortu_wali',
        ], [
            'nama.required'              => 'Nama orang tua / wali wajib diisi.',
            'no_telp.required'           => 'Nomor telepon wajib diisi.',
            'qr_code_penjemput.required' => 'Kode QR penjemput wajib diisi.',
            'qr_code_penjemput.unique'   => 'Kode QR ini sudah digunakan oleh orang tua / wali lain.',
        ]);

        $ortu->update([
            'nama'              => $request->nama,
            'no_telp'           => $request->no_telp,
            'qr_code_penjemput' => trim($request->qr_code_penjemput),
        ]);

        return redirect()->route('admin.orang-tua')
            ->with('success', 'Data orang tua / wali berhasil diperbarui.');
    }

    /**
     * Hapus data Orang Tua / Wali (Admin)
     */
    public function destroy($id)
    {
        $ortu = OrangTuaWali::findOrFail($id);
        $nama = $ortu->nama;
        $ortu->delete();

        return redirect()->route('admin.orang-tua')
            ->with('success', 'Data ' . $nama . ' berhasil dihapus.');
    }
}
