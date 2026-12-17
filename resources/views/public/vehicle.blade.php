@extends('layouts.public')

@section('title', 'TK Harapan Bunda - Fasilitas Sekolah')

@section('top_container')
  @include('public.navbar.navbar')
@endsection

@section('content')

  <!-- fasilitas section -->
  <section class="fasilitas_section layout_padding">
    <div class="container">
      <h2 class="main-heading text-center mb-2">
        Fasilitas Sekolah
      </h2>
      <p class="text-center mb-4">
        Berbagai fasilitas lengkap untuk mendukung tumbuh kembang dan kenyamanan belajar anak.
      </p>
      @include('partials.fasilitas-grid', ['fasilitas' => $fasilitas])
    </div>
  </section>

@endsection
