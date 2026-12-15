<?php

namespace App\Http\Controllers;

use App\Models\Galeri;
use App\Models\Sekolah;
use Illuminate\Http\Request;

class GaleriController extends Controller
{
    public function index()
    {
        try {
            $galeriList = Galeri::latest()->get();
        } catch (\Throwable $e) {
            $galeriList = collect();
        }

        return view('admin.galeri', compact('galeriList'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'kategori' => 'required|in:Fasilitas,Kegiatan,Prestasi Siswa',
            'link_foto' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
        ]);

        $sekolah = Sekolah::first();
        $idProfil = $sekolah ? $sekolah->id_profil : 1;

        Galeri::create([
            'id_profil' => $idProfil,
            'judul' => $validated['judul'],
            'kategori' => $validated['kategori'] ?? null,
            'link_foto' => trim($validated['link_foto']),
            'deskripsi' => $validated['deskripsi'] ?? null,
        ]);

        return redirect()->route('admin.galeri')->with('success', 'Foto galeri berhasil ditambahkan!');
    }

    public function update(Request $request, int $id)
    {
        $galeri = Galeri::findOrFail($id);

        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'kategori' => 'required|in:Fasilitas,Kegiatan,Prestasi Siswa',
            'link_foto' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
        ]);

        $galeri->update([
            'judul' => $validated['judul'],
            'kategori' => $validated['kategori'] ?? null,
            'link_foto' => trim($validated['link_foto']),
            'deskripsi' => $validated['deskripsi'] ?? null,
        ]);

        return redirect()->route('admin.galeri')->with('success', 'Foto galeri berhasil diperbarui!');
    }

    public function destroy(int $id)
    {
        $galeri = Galeri::findOrFail($id);
        $galeri->delete();

        return redirect()->route('admin.galeri')->with('success', 'Foto galeri berhasil dihapus!');
    }
}

