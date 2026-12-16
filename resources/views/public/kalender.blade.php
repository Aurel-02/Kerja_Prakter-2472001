@extends('layouts.public')

@section('title', 'TK Harapan Bunda - Kalender Akademik')

@section('top_container')
  @include('public.navbar.navbar')
@endsection

@section('content')

  <section class="kalender_section layout_padding">
    <div class="container" style="max-width: 1340px;">

      <h2 class="main-heading text-center mb-2">Kalender Akademik</h2>
      <p class="text-center mb-5">
        Jadwal kegiatan belajar dan agenda tahunan TK Harapan Bunda.
      </p>

      @include('partials.fullcalendar-akademik', ['kalenderList' => $kalenderList])

    </div>
  </section>

@endsection

@section('scripts')
  @include('partials.fullcalendar-akademik-scripts')
@endsection
