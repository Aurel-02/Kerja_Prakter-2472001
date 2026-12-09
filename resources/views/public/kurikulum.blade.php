@extends('layouts.public')

@section('title', 'TK Harapan Bunda - Kurikulum')

@section('top_container')
  @include('public.navbar.navbar')
@endsection

@section('content')

  @php
    $nilaiCerdas = ($kurikulum ?? collect())->filter(fn ($k) => str_contains($k->kategori ?? '', 'Nilai CERDAS'))->values();
    $aspekList   = ($kurikulum ?? collect())->where('kategori', 'Aspek Perkembangan')->values();
    $intraList   = ($kurikulum ?? collect())->where('kategori', 'Kegiatan Intrakurikuler')->values();
    $ekskulList  = ($kurikulum ?? collect())->where('kategori', 'Kegiatan Ekstrakurikuler')->values();

    $cerdasPalette = [
      ['bg' => '#fef2f2', 'color' => '#dc2626'],
      ['bg' => '#eff6ff', 'color' => '#2563eb'],
      ['bg' => '#f0fdf4', 'color' => '#16a34a'],
      ['bg' => '#fffbeb', 'color' => '#d97706'],
      ['bg' => '#faf5ff', 'color' => '#7c3aed'],
      ['bg' => '#f0fdfa', 'color' => '#0d9488'],
    ];
    $intraDotColors = ['#25d366', '#f59e0b', '#8b5cf6', '#3b82f6', '#ef4444'];
  @endphp

  <!-- Kurikulum Intro -->
  <section class="kuri-intro" style="padding: 70px 0 50px; background: #fff;">
    <div class="container">
      <div class="text-center">
        <h2 style="font-weight: 800; font-size: 2.2rem; color: #1e293b; line-height: 1.35; margin-bottom: 18px;">
          Kurikulum Merdeka<br>
          <span style="color: #25d366;">TK Harapan Bunda</span>
        </h2>
        <p style="color: #555; font-size: 1.02rem; line-height: 1.9; max-width: 680px; margin: 0 auto 14px;">
          Kami mengimplementasikan <strong>Kurikulum Merdeka (PAUD)</strong> yang diselaraskan dengan visi dan nilai keagamaan sekolah. Kurikulum ini memberikan ruang keleluasaan bagi anak didik untuk mengeksplorasi potensinya secara optimal melalui prinsip <strong>Belajar Melalui Bermain</strong> dan <strong>Berpusat pada Anak</strong>.
        </p>
        <p style="color: #666; font-size: 0.95rem; line-height: 1.85; max-width: 600px; margin: 0 auto;">
          Guru berperan sebagai fasilitator yang mendampingi anak dengan penuh kasih sayang, menumbuhkan rasa percaya diri, kemandirian, serta kecintaan terhadap ilmu dan budi pekerti yang luhur sejak usia dini.
        </p>
      </div>
    </div>
  </section>

  <!-- Nilai CERDAS -->
  <section style="padding: 55px 0 60px; background: #f8faf9;">
    <div class="container">
      <div class="text-center" style="margin-bottom: 35px;">
        <h3 style="font-weight: 800; color: #1e293b; font-size: 1.65rem; margin-bottom: 8px;">
          Nilai Pembelajaran <span style="color: #25d366;">CERDAS</span>
        </h3>
        <p style="color: #777; max-width: 550px; margin: 0 auto; font-size: 0.93rem;">
          Karakter unggulan yang menjadi jiwa dalam setiap kegiatan belajar dan bermain anak.
        </p>
      </div>

      <div class="kuri-cerdas-wrap">
        @forelse($nilaiCerdas as $idx => $item)
          @php
            $pal = $cerdasPalette[$idx % count($cerdasPalette)];
            $letter = mb_strtoupper(mb_substr(trim($item->judul), 0, 1));
          @endphp
          <div class="kuri-val-item">
            <div class="kuri-val-letter" style="background: {{ $pal['bg'] }}; color: {{ $pal['color'] }};">{{ $letter }}</div>
            <h6 class="kuri-val-title" style="color: {{ $pal['color'] }};">{{ $item->judul }}</h6>
            <p class="kuri-val-desc">{{ $item->deskripsi }}</p>
          </div>
        @empty
          <div class="text-center text-muted w-100 py-3">Belum ada data Nilai Pembelajaran CERDAS.</div>
        @endforelse
      </div>
    </div>
  </section>

  <!-- Aspek Perkembangan Anak -->
  <section style="padding: 60px 0; background: #fff;">
    <div class="container">
      <div style="margin-bottom: 38px;">
        <h3 style="font-weight: 800; color: #1e293b; font-size: 1.6rem;">
          Aspek Perkembangan Anak
        </h3>
        <p style="color: #777; max-width: 580px; font-size: 0.93rem; margin-top: 6px;">
          Kemampuan yang distimulasi menyeluruh dalam setiap kegiatan bermain dan belajar anak.
        </p>
      </div>

      <div class="row">
        @forelse($aspekList as $item)
          <div class="col-md-6 col-lg-4 mb-4">
            <div class="kuri-aspek-card">
              <h6 style="font-weight: 700; color: #1e293b; margin-bottom: 6px;">{{ $item->judul }}</h6>
              <p style="color: #666; font-size: 0.88rem; line-height: 1.65; margin: 0;">
                {{ $item->deskripsi }}
              </p>
            </div>
          </div>
        @empty
          <div class="col-12 text-muted py-3">Belum ada data Aspek Perkembangan Anak.</div>
        @endforelse
      </div>
    </div>
  </section>

  <!-- Kegiatan Intrakurikuler -->
  <section style="padding: 55px 0 60px; background: #f8faf9;">
    <div class="container">
      <div class="row align-items-start">
        <div class="col-lg-5 mb-4 mb-lg-0">
          <h3 style="font-weight: 800; color: #1e293b; font-size: 1.55rem; margin-bottom: 14px;">
            Kegiatan Intrakurikuler
          </h3>
          <p style="color: #666; font-size: 0.93rem; line-height: 1.8;">
            Pembelajaran dilaksanakan melalui kegiatan yang mengembangkan enam aspek perkembangan anak yang terintegrasi dalam <strong>Agama dan Budi Pekerti</strong>, <strong>Jatidiri</strong>, serta <strong>Dasar-dasar Literasi, Matematika, Sains, Teknologi, Rekayasa dan Seni</strong>.
          </p>
        </div>
        <div class="col-lg-7">
          <div class="kuri-timeline">
            @forelse($intraList as $idx => $item)
              <div class="kuri-tl-item">
                <div class="kuri-tl-dot" style="background: {{ $intraDotColors[$idx % count($intraDotColors)] }};"></div>
                <div class="kuri-tl-content">
                  <h6 style="font-weight: 700; color: #1e293b; margin-bottom: 3px; font-size: 0.95rem;">{{ $item->judul }}</h6>
                  <p style="color: #777; font-size: 0.87rem; margin: 0;">{{ $item->deskripsi }}</p>
                </div>
              </div>
            @empty
              <div class="text-muted py-2">Belum ada data Kegiatan Intrakurikuler.</div>
            @endforelse
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Kegiatan Ekstrakurikuler -->
  <section style="padding: 60px 0; background: #fff;">
    <div class="container">
      <div class="text-center" style="margin-bottom: 35px;">
        <h3 style="font-weight: 800; color: #1e293b; font-size: 1.55rem; margin-bottom: 8px;">
          Kegiatan Ekstrakurikuler
        </h3>
        <p style="color: #777; max-width: 620px; margin: 0 auto; font-size: 0.93rem;">
          Kegiatan di luar jam belajar untuk mengembangkan potensi, bakat, dan minat anak. Dilaksanakan setiap <strong>Senin, Selasa, dan Kamis</strong> dengan durasi sekitar <strong>60 menit</strong>.
        </p>
      </div>

      <div class="kuri-ekskul-list">
        @forelse($ekskulList as $idx => $item)
          <div class="kuri-ekskul-row">
            <div class="kuri-ekskul-no">{{ str_pad($idx + 1, 2, '0', STR_PAD_LEFT) }}</div>
            <div class="kuri-ekskul-info">
              <h6 style="font-weight: 700; color: #1e293b; margin-bottom: 2px;">{{ $item->judul }}</h6>
              <p style="color: #777; font-size: 0.87rem; margin: 0;">{{ $item->deskripsi }}</p>
            </div>
          </div>
        @empty
          <div class="text-center text-muted py-3">Belum ada data Kegiatan Ekstrakurikuler.</div>
        @endforelse
      </div>
    </div>
  </section>

  <!-- Slogan -->
  <section style="padding: 50px 0 60px; background: #f8faf9;">
    <div class="container">
      <div style="text-align: center;">
        <p style="font-size: 1.15rem; font-style: italic; color: #4a5568; line-height: 1.7; margin-bottom: 10px;">
          "Belajar dengan cinta, bermain dengan gembira,<br class="d-none d-md-block"> tumbuh bersama menjadi generasi terbaik!"
        </p>
      </div>
    </div>
  </section>

@endsection
