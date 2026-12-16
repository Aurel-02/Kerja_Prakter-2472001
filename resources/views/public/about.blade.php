@extends('layouts.public')

@section('title', 'TK Harapan Bunda - Profil Sekolah')

@section('top_container')
  @include('public.navbar.navbar')
@endsection

@section('content')

  <!-- 1. Profil Singkat TK Harapan Bunda -->
  <section class="about_section layout_padding bg-white">
    <div class="container">
      <h2 class="main-heading text-center mb-4">
        Profil Sekolah
      </h2>

      <div class="about-content text-dark mx-auto" style="font-size: 1.05rem; line-height: 1.8; max-width: 900px;">
        @if(isset($sekolah->deskripsi_profil) && !empty($sekolah->deskripsi_profil))
          {!! nl2br(e($sekolah->deskripsi_profil)) !!}
        @else
          <p>
            Berlokasi di Babakan Ciparay, Kota Bandung, TK Harapan Bunda merupakan sekolah taman kanak-kanak di bawah naungan Yayasan Pendidikan Cahaya Pelita yang melayani pendidikan anak usia 4–6 tahun (Kelompok A dan B).
          </p>
          <p class="mb-0">
            Kami menghadirkan lingkungan belajar yang aman, inklusif, dan menyenangkan bagi anak-anak dari berbagai latar belakang. Melalui metode belajar berbasis bermain dan eksplorasi aktif, kami menumbuhkan rasa ingin tahu alami anak sekaligus mengasah 6 aspek fondasi perkembangannya mulai dari budi pekerti, motorik, kognitif, literasi dasar, kemandirian sosial serta emosional, hingga kreativitas seni. Didukung kemitraan erat dengan orang tua, TK Harapan Bunda siap menjadi rumah kedua terbaik untuk langkah awal pendidikan buah hati Anda.
          </p>
        @endif
      </div>
    </div>
  </section>
  <!-- end profil section -->

  <!-- 2. Visi & Misi Section -->
  <section class="visi_misi_section layout_padding bg-light">
    <div class="container">
      <h2 class="main-heading text-center mb-3">
        Visi &amp; Misi
      </h2>
      <p class="text-center mb-5">
        TK Harapan Bunda bertekad memberikan pendidikan anak usia dini yang berkualitas dan berkarakter.
      </p>
      <div class="row">
        <!-- Visi -->
        <div class="col-md-6 mb-4 mb-md-0">
          <div class="vm-card">
            <h3 class="vm-card-title">Visi</h3>
            <p class="vm-visi-text">
              {{ $sekolah->visi ?? 'Terwujudnya murid yang membentuk anak yang berahlak mulia, cerdas, kreatif, mandiri, sehat dan kuat.' }}
            </p>
          </div>
        </div>
        <!-- Misi -->
        <div class="col-md-6">
          <div class="vm-card">
            <h3 class="vm-card-title">Misi</h3>
            <ul class="vm-misi-list">
              @php
                $misiText = $sekolah->misi ?? "1. Menanamkan nilai-nilai keimanan dan ketaqwaan sejak dini.\n2. Mengembangkan kreatifitas dalam setiap kegiatan pembelajaran dan mengembangkan bakat dan minat anak.\n3. Membiasakan sikap mandiri pada anak.\n4. Membiasakan hidup sehat.";
                $misiLines = array_values(array_filter(
                  preg_split('/\r\n|\r|\n/', trim($misiText)),
                  fn ($line) => trim($line) !== ''
                ));
              @endphp
              @foreach($misiLines as $index => $line)
                @php
                  $trimmedLine = trim($line);
                  $cleanText = preg_replace('/^\d+\.?\s*/', '', $trimmedLine);
                @endphp
                <li class="vm-misi-item">
                  <span class="vm-misi-num">{{ $index + 1 }}.</span>
                  <p class="vm-misi-text">{{ $cleanText }}</p>
                </li>
              @endforeach
            </ul>
          </div>
        </div>
      </div>
    </div>
  </section>
  <!-- end visi misi section -->

  <!-- CTA ke Halaman Kurikulum -->
  <section class="layout_padding text-center bg-white" style="border-top: 1px solid #eef2f6;">
    <div class="container">
      <h3 style="font-weight: 700; color: #1e293b; margin-bottom: 12px;">Ingin Mengenal Lebih Dekat Kurikulum Kami?</h3>
      <p class="text-muted mx-auto mb-4" style="max-width: 600px; font-size: 1rem;">
        Pelajari bagaimana struktur kurikulum, kegiatan intrakurikuler, dan capaian pembelajaran di TK Harapan Bunda dirancang secara integratif untuk menumbuhkan potensi setiap anak.
      </p>
      <a href="{{ route('kurikulum') }}" class="call_to-btn">
        <span>Lihat Kurikulum &amp; Pembelajaran</span>
        <img src="{{ asset('adward/images/right-arrow.png') }}" alt="Panah">
      </a>
    </div>
  </section>

@endsection
