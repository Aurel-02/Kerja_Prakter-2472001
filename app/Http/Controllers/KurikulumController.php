<?php

namespace App\Http\Controllers;

use App\Models\Kurikulum;
use App\Models\Sekolah;
use Illuminate\Http\Request;

class KurikulumController extends Controller
{
    public function index()
    {
        if (request()->routeIs('guru.*')) {
            $kurikulumList = Kurikulum::orderBy('id_kurikulum', 'asc')->get();

            return view('guru.kurikulum', compact('kurikulumList'));
        }

        return redirect()->route('admin.sekolah', ['tab' => 'kurikulum']);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kategori'  => 'required|in:Nilai CERDAS,Aspek Perkembangan,Kegiatan Intrakurikuler,Kegiatan Ekstrakurikuler',
            'judul'     => 'required|string|max:255',
            'deskripsi' => 'required|string',
        ]);

        $sekolah = Sekolah::first();
        $idProfil = $sekolah ? $sekolah->id_profil : 1;

        Kurikulum::create(array_merge($validated, ['id_profil' => $idProfil]));

        return redirect()->route('admin.sekolah', ['tab' => 'kurikulum'])->with('success', 'Data kurikulum berhasil ditambahkan!');
    }

    public function update(Request $request, int $id)
    {
        $kurikulum = Kurikulum::findOrFail($id);

        $validated = $request->validate([
            'kategori'  => 'required|in:Nilai CERDAS,Aspek Perkembangan,Kegiatan Intrakurikuler,Kegiatan Ekstrakurikuler',
            'judul'     => 'required|string|max:255',
            'deskripsi' => 'required|string',
        ]);

        $kurikulum->update($validated);

        return redirect()->route('admin.sekolah', ['tab' => 'kurikulum'])->with('success', 'Data kurikulum berhasil diperbarui!');
    }

    public function destroy(int $id)
    {
        $kurikulum = Kurikulum::findOrFail($id);
        $kurikulum->delete();

        return redirect()->route('admin.sekolah', ['tab' => 'kurikulum'])->with('success', 'Data kurikulum berhasil dihapus!');
    }
}
