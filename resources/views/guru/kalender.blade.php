@extends('layouts.guru')

@section('title', 'Kalender Akademik - Portal Guru')

@section('content')

  <!-- Judul Halaman -->
  <div style="margin-bottom: 22px;">
    <h1 class="page-header-title">Kalender Akademik</h1>
    <p class="page-header-sub mb-0">Daftar agenda kegiatan belajar mengajar, peringatan hari besar, dan jadwal evaluasi semester di TK Harapan Bunda.</p>
  </div>

  @include('partials.fullcalendar-akademik', ['kalenderList' => $kalenderList])

@endsection

@section('scripts')
  @include('partials.fullcalendar-akademik-scripts')
@endsection
