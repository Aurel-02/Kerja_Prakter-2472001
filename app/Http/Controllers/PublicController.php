<?php

namespace App\Http\Controllers;

use App\Models\Galeri;
use App\Models\KalenderAkademik;
use App\Models\Kurikulum;
use App\Models\Sekolah;
use App\Models\StrukturSekolah;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    public function home()
    {
        try {
            $sekolah = Sekolah::first();
            $fasilitas = Galeri::where('kategori', 'like', '%Fasilitas%')->take(6)->get();
            $kegiatanList = Galeri::where(function ($q) {
                $q->where('kategori', 'like', '%Kegiatan%')
                    ->orWhere(function ($sub) {
                        $sub->whereNotNull('kategori')
                            ->where('kategori', 'not like', '%Fasilitas%')
                            ->where('kategori', 'not like', '%Prestasi%')
                            ->where('kategori', 'not like', '%Lomba%');
                    });
            })->inRandomOrder()->take(10)->get();
        } catch (\Throwable $e) {
            $sekolah = null;
            $fasilitas = collect();
            $kegiatanList = collect();
        }

        return view('public.home', compact('sekolah', 'fasilitas', 'kegiatanList'));
    }

    public function about()
    {
        try {
            $sekolah = Sekolah::first();
        } catch (\Throwable $e) {
            $sekolah = null;
        }

        return view('public.about', compact('sekolah'));
    }

    public function kurikulum()
    {
        try {
            $kurikulum = Kurikulum::orderBy('id_kurikulum', 'asc')->get();
        } catch (\Throwable $e) {
            $kurikulum = collect();
        }

        return view('public.kurikulum', compact('kurikulum'));
    }

    public function teacher()
    {
        try {
            $kepalaSekolah = StrukturSekolah::where('jabatan', 'like', '%Kepala Sekolah%')->first();
            $guruList = StrukturSekolah::where('jabatan', 'not like', '%Kepala Sekolah%')->get();

            if (! $kepalaSekolah && $guruList->isEmpty()) {
                $guruList = StrukturSekolah::all();
            }
        } catch (\Throwable $e) {
            $kepalaSekolah = null;
            $guruList = collect();
        }

        return view('public.teacher', compact('kepalaSekolah', 'guruList'));
    }

    public function vehicle()
    {
        try {
            $fasilitas = Galeri::where('kategori', 'like', '%Fasilitas%')->get();
        } catch (\Throwable $e) {
            $fasilitas = collect();
        }

        return view('public.vehicle', compact('fasilitas'));
    }

    public function contact()
    {
        try {
            $sekolah = Sekolah::first();
        } catch (\Throwable $e) {
            $sekolah = null;
        }

        return view('public.contact', compact('sekolah'));
    }

    public function sendContact(Request $request)
    {
        $validated = $request->validate([
            'name'    => 'required|string|max:120',
            'phone'   => 'required|string|max:30',
            'subject' => 'required|string|max:150',
            'message' => 'required|string|max:2000',
        ], [
            'name.required'    => 'Nama lengkap wajib diisi.',
            'phone.required'   => 'Nomor telepon wajib diisi.',
            'subject.required' => 'Topik / subjek pesan wajib diisi.',
            'message.required' => 'Isi pesan wajib ditulis.',
        ]);

        $sekolah = Sekolah::first();
        $rawWa = trim((string) ($sekolah?->no_wa ?? ''));

        $waNumber = preg_replace('/[^0-9]/', '', $rawWa);
        if (str_starts_with($waNumber, '0')) {
            $waNumber = '62'.substr($waNumber, 1);
        }

        if ($waNumber === '') {
            return back()->withInput()->with('error', 'Nomor telepon (WhatsApp) tujuan sekolah belum diatur oleh admin di menu Profil Sekolah.');
        }

        $lines = [
            'Halo TK Harapan Bunda,',
            'Nama: '.trim($validated['name']),
            'No. Telepon: '.trim($validated['phone']),
            'Topik: '.trim($validated['subject']),
            'Pesan: '.trim($validated['message']),
        ];

        $waUrl = 'https://wa.me/'.$waNumber.'?text='.rawurlencode(implode("\n", $lines));

        return redirect()->away($waUrl);
    }

    public function kalender()
    {
        try {
            $kalenderList = KalenderAkademik::orderBy('tanggal', 'asc')->get();

            $kalenderSem1 = $kalenderList->filter(fn ($item) => (int) $item->semester === 1);
            $kalenderSem2 = $kalenderList->filter(fn ($item) => (int) $item->semester === 2);
        } catch (\Throwable $e) {
            $kalenderList = collect();
            $kalenderSem1 = collect();
            $kalenderSem2 = collect();
        }

        return view('public.kalender', compact('kalenderList', 'kalenderSem1', 'kalenderSem2'));
    }

    public function galeri()
    {
        try {
            $galeriList = Galeri::where(function ($q) {
                $q->whereNull('kategori')
                    ->orWhere('kategori', 'not like', '%Fasilitas%');
            })->latest()->get();
        } catch (\Throwable $e) {
            $galeriList = collect();
        }

        return view('public.galeri', compact('galeriList'));
    }
}
