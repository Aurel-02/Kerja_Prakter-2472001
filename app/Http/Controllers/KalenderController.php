<?php

namespace App\Http\Controllers;

use App\Models\KalenderAkademik;
use App\Models\Sekolah;
use Illuminate\Http\Request;

class KalenderController extends Controller
{
    public function index()
    {
        if (request()->routeIs('guru.*')) {
            $kalenderList = KalenderAkademik::orderBy('tanggal', 'asc')->get();

            return view('guru.kalender', compact('kalenderList'));
        }

        return redirect()->route('admin.sekolah', ['tab' => 'kalender']);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul_kegiatan' => 'required|string|max:255',
            'tahun_ajaran'   => 'required|string|max:50',
            'semester'       => 'required|in:1,2',
            'tanggal'        => 'required|date',
            'keterangan'     => 'nullable|string',
        ]);

        $sekolah = Sekolah::first();
        $idProfil = $sekolah ? $sekolah->id_profil : 1;

        KalenderAkademik::create(array_merge($validated, ['id_profil' => $idProfil]));

        return redirect()->route('admin.sekolah', ['tab' => 'kalender'])->with('success', 'Agenda kalender berhasil ditambahkan!');
    }

    public function update(Request $request, int $id)
    {
        $kalender = KalenderAkademik::findOrFail($id);

        $validated = $request->validate([
            'judul_kegiatan' => 'required|string|max:255',
            'tahun_ajaran'   => 'required|string|max:50',
            'semester'       => 'required|in:1,2',
            'tanggal'        => 'required|date',
            'keterangan'     => 'nullable|string',
        ]);

        $kalender->update($validated);

        return redirect()->route('admin.sekolah', ['tab' => 'kalender'])->with('success', 'Agenda kalender berhasil diperbarui!');
    }

    public function destroy(int $id)
    {
        $kalender = KalenderAkademik::findOrFail($id);
        $kalender->delete();

        return redirect()->route('admin.sekolah', ['tab' => 'kalender'])->with('success', 'Agenda kalender berhasil dihapus!');
    }
}
