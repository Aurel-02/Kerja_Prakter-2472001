<?php

namespace App\Http\Controllers;

use App\Models\KalenderAkademik;
use App\Models\Kurikulum;
use App\Models\Sekolah;
use App\Models\StrukturSekolah;
use Illuminate\Http\Request;

class SekolahController extends Controller
{
    public function index()
    {
        $sekolah = Sekolah::first();

        try {
            $guruList = StrukturSekolah::orderBy('nama', 'asc')->get();
        } catch (\Throwable $e) {
            $guruList = collect();
        }

        try {
            $kurikulumList = Kurikulum::all();
        } catch (\Throwable $e) {
            $kurikulumList = collect();
        }

        try {
            $kalenderList = KalenderAkademik::orderBy('tanggal', 'asc')->get();
        } catch (\Throwable $e) {
            $kalenderList = collect();
        }

        return view('admin.sekolah', compact('sekolah', 'guruList', 'kurikulumList', 'kalenderList'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'deskripsi_beranda' => 'nullable|string',
            'deskripsi_profil' => 'nullable|string',
            'visi' => 'required|string',
            'misi' => 'required|string',
            'link_maps' => 'nullable|string',
            'kontak' => 'nullable|string|max:255',
        ]);

        $sekolah = Sekolah::first();

        if ($sekolah) {
            $sekolah->update($validated);
        } else {
            Sekolah::create($validated);
        }

        return back()->with('success', 'Data Profil, Visi, dan Misi Sekolah berhasil diperbarui!');
    }
}

