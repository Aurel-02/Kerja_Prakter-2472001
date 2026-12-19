@extends('layouts.public')

@section('title', 'TK Harapan Bunda - Beranda')

@section('top_container')
  <div class="top_container home_wallpaper_hero">
    <!-- header section starts -->
    <header class="header_section">
      <div class="container">
        <nav class="navbar navbar-expand-lg custom_nav-container">
          <!-- Nama Sekolah / Brand -->
          <a class="navbar-brand font-weight-bold d-inline-flex align-items-center" href="{{ route('home') }}" style="gap: 10px;">
            <img src="{{ asset('adward/images/logo-tk.png') }}" alt="Logo TK Harapan Bunda" style="width: 38px; height: 38px; object-fit: contain; flex-shrink: 0;">
            <span>TK Harapan Bunda</span>
          </a>

          <!-- Tombol Toggler Hamburger (Mobile) -->
          <button class="navbar-toggler ml-auto" type="button" data-toggle="collapse" data-target="#navbarSupportedContent"
            aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
          </button>

          <!-- Menu Navbar Horizontal -->
          <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav mx-auto align-items-lg-center">
              <li class="nav-item {{ request()->routeIs('home') ? 'active' : '' }}">
                <a class="nav-link font-weight-bold" href="{{ route('home') }}">Beranda</a>
              </li>
              <li class="nav-item dropdown {{ request()->routeIs('about', 'kurikulum', 'teacher', 'vehicle') ? 'active' : '' }}">
                <a class="nav-link dropdown-toggle font-weight-bold" href="#" id="profilDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                  Profil Kami
                </a>
                <div class="dropdown-menu" aria-labelledby="profilDropdown">
                  <a class="dropdown-item {{ request()->routeIs('about') ? 'active' : '' }}" href="{{ route('about') }}">Profil Sekolah</a>
                  <a class="dropdown-item {{ request()->routeIs('kurikulum') ? 'active' : '' }}" href="{{ route('kurikulum') }}">Kurikulum</a>
                  <a class="dropdown-item {{ request()->routeIs('teacher') ? 'active' : '' }}" href="{{ route('teacher') }}">Struktur</a>
                  <a class="dropdown-item {{ request()->routeIs('vehicle') ? 'active' : '' }}" href="{{ route('vehicle') }}">Fasilitas</a>
                </div>
              </li>
              <li class="nav-item {{ request()->routeIs('kalender') ? 'active' : '' }}">
                <a class="nav-link font-weight-bold" href="{{ route('kalender') }}">Kalender Akademik</a>
              </li>
              <li class="nav-item {{ request()->routeIs('galeri') ? 'active' : '' }}">
                <a class="nav-link font-weight-bold" href="{{ route('galeri') }}">Galeri</a>
              </li>
              <li class="nav-item {{ request()->routeIs('contact') ? 'active' : '' }}">
                <a class="nav-link font-weight-bold" href="{{ route('contact') }}">Contact</a>
              </li>
            </ul>

            <!-- Tombol Login -->
            <div class="mt-2 mt-lg-0">
              <a href="{{ route('login') }}" class="btn btn-success btn-sm font-weight-bold rounded-pill px-3 py-1 text-white shadow-sm" style="background: #16a34a; border-color: #16a34a;">
                <i class="fa fa-sign-in mr-1"></i> Portal Staf
              </a>
            </div>
          </div>
        </nav>
      </div>
    </header>
    <!-- end header section -->

    <!-- Background Slideshow Foto Kegiatan Otomatis -->
    @if(isset($kegiatanList) && $kegiatanList->isNotEmpty())
      <div class="hero-bg-slideshow" id="heroBgSlideshow" aria-hidden="true">
        @foreach($kegiatanList as $sIdx => $kegBg)
          <img src="{{ $kegBg->foto_url }}" alt="" referrerpolicy="no-referrer" class="hero-bg-slide {{ $sIdx === 0 ? 'is-active' : '' }}">
        @endforeach
      </div>
      <div class="hero-bg-overlay" aria-hidden="true"></div>
    @endif

    <!-- hero section -->
    <section class="hero_section" style="position: relative; z-index: 4;">
      <div class="container py-4">
        <div class="row justify-content-center align-items-center">
          <div class="col-lg-10 text-center">
            <div class="hero_detail-box text-white">
              <h1 class="font-weight-bold text-white mb-0 hero-main-title" style="font-size: clamp(2.6rem, 6vw, 4.5rem); line-height: 1.1; letter-spacing: 1px; text-shadow: 0 4px 16px rgba(0,0,0,0.38);">
                TK Harapan Bunda
              </h1>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Gelombang Putih Bawah -->
    <svg class="hero-wave-bottom" viewBox="0 0 1440 80" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
      <path d="M0,45 C240,80 480,15 720,42 C960,68 1200,12 1440,42 L1440,80 L0,80 Z" fill="#ffffff"/>
    </svg>
  </div>
  <!-- end header section -->
@endsection

@section('content')

  <!-- tentang kami -->
  <section class="about_home_section layout_padding">
    <div class="container">
      <h2 class="main-heading">
        Tentang Kami
      </h2>
      @php
        $deskripsiSekolah = !empty($sekolah?->deskripsi_profil)
          ? $sekolah->deskripsi_profil
          : (!empty($sekolah?->deskripsi_beranda)
            ? $sekolah->deskripsi_beranda
            : 'TK Harapan Bunda merupakan taman kanak-kanak di bawah naungan Yayasan Pendidikan Cahaya Pelita yang berlokasi di Babakan Ciparay, Kota Bandung, untuk anak usia 4–6 tahun (Kelompok A dan B). Kami berkomitmen menciptakan lingkungan belajar yang aman, inklusif, dan penuh keceriaan bagi semua anak.');
      @endphp
      <div class="text-center mx-auto mb-0" style="max-width: 820px; line-height: 1.8; color: #475569; font-size: 1rem;">
        {!! nl2br(e($deskripsiSekolah)) !!}
      </div>
    </div>
  </section>

  <!-- fasilitas section -->
  @if($fasilitas->isNotEmpty())
  <section class="fasilitas_section layout_padding">
    <div class="container">
      <h2 class="main-heading">
        Fasilitas Sekolah
      </h2>
      <p class="text-center mb-4">
        Berbagai fasilitas lengkap untuk mendukung tumbuh kembang dan kenyamanan belajar anak.
      </p>
      @include('partials.fasilitas-grid', ['fasilitas' => $fasilitas])
    </div>
  </section>
  @endif

@endsection

@section('scripts')
<script>
  document.addEventListener('DOMContentLoaded', function () {
    var slides = Array.from(document.querySelectorAll('#heroBgSlideshow .hero-bg-slide'));
    if (slides.length <= 1) return;

    var current = 0;
    setInterval(function () {
      slides[current].classList.remove('is-active');
      current = (current + 1) % slides.length;
      slides[current].classList.add('is-active');
    }, 4000);
  });
</script>
@endsection
