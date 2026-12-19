@extends('layouts.public')

@section('title', 'TK Harapan Bunda - Beranda')

@section('top_container')
  <div class="top_container home_wallpaper_hero">
    @include('public.navbar.navbar', ['withoutWrapper' => true])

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
              <h3 class="font-weight-bold mb-0 hero-sub-title" style="font-size: 1.4rem; color: #fef08a; letter-spacing: 0.4px; line-height: 1.2; text-shadow: 0 2px 8px rgba(0,0,0,0.35);">
                Selamat Datang
              </h3>
              <h1 class="font-weight-bold text-white mb-1 hero-main-title" style="font-size: clamp(2.6rem, 6vw, 4.5rem); line-height: 1.08; letter-spacing: 1px; text-shadow: 0 4px 16px rgba(0,0,0,0.38);">
                TK Harapan Bunda
              </h1>
              <p class="lead text-white mx-auto mb-0 hero-desc-p" style="font-size: 1.05rem; line-height: 1.6; max-width: 720px; margin-top: 8px !important; text-shadow: 0 2px 8px rgba(0,0,0,0.4);">
                Menghadirkan kemudahan akses informasi yang cepat dan tepat demi pendidikan Indonesia yang lebih baik
              </p>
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
      <div class="text-center mx-auto mb-4" style="max-width: 820px; line-height: 1.8; color: #475569; font-size: 1rem;">
        {!! nl2br(e($deskripsiSekolah)) !!}
      </div>
      <div class="text-center">
        <a href="{{ route('about') }}" class="btn btn-outline-success font-weight-bold rounded-pill px-4 py-2" style="font-size: 13.5px; border-width: 1.5px;">
          Lihat Profil Lengkap &rarr;
        </a>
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

      <div class="beranda-kegiatan-card" style="margin-top: 24px;">
        <div id="carouselFasilitasBeranda" class="carousel slide" data-ride="carousel" data-interval="4000" data-pause="hover">
          <div class="carousel-inner">
            @foreach($fasilitas as $idx => $item)
            <div class="carousel-item {{ $idx === 0 ? 'active' : '' }}">
              <img src="{{ $item->foto_url }}" alt="{{ $item->judul }}" referrerpolicy="no-referrer">
              <div class="beranda-kegiatan-caption">
                <h5 class="mb-1" style="font-size: 16.5px; font-weight: 700; color: #1e293b;">{{ $item->judul }}</h5>
                @if(!empty($item->deskripsi))
                  <p class="mb-0" style="font-size: 13.5px; color: #64748b; max-width: 680px; margin: 0 auto;">{{ $item->deskripsi }}</p>
                @endif
              </div>
            </div>
            @endforeach
          </div>

          @if($fasilitas->count() > 1)
          <a class="carousel-control-prev" href="#carouselFasilitasBeranda" role="button" data-slide="prev" aria-label="Fasilitas sebelumnya">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
          </a>
          <a class="carousel-control-next" href="#carouselFasilitasBeranda" role="button" data-slide="next" aria-label="Fasilitas berikutnya">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
          </a>
          @endif
        </div>
      </div>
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
