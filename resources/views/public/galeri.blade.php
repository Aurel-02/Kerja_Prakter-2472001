@extends('layouts.public')

@section('title', 'TK Harapan Bunda - Galeri Foto Kegiatan')

@section('top_container')
  @include('public.navbar.navbar')
@endsection

@section('content')

  {{-- Galeri Section --}}
  <section class="galeri_section layout_padding">
    <div class="container">

      <h2 class="main-heading text-center mb-2">
        Foto Kegiatan Sekolah
      </h2>
      <p class="text-center mb-4">
        Momen-momen berharga dan kenangan indah bersama anak-anak TK Harapan Bunda.
      </p>

      @php
        $hasKegiatan = $galeriList->contains(function ($item) {
          $cat = strtolower($item->kategori ?? 'kegiatan');
          return !str_contains($cat, 'prestasi') && !str_contains($cat, 'lomba');
        });
        $hasPrestasi = $galeriList->contains(function ($item) {
          $cat = strtolower($item->kategori ?? '');
          return str_contains($cat, 'prestasi') || str_contains($cat, 'lomba');
        });
      @endphp

      @if($galeriList->isNotEmpty())
        {{-- Filter Tabs --}}
        <div class="galeri-filter-tabs d-flex justify-content-center flex-wrap mb-5">
          <button class="galeri-filter-btn active" data-filter="all" id="filter-all">Semua</button>
          @if($hasKegiatan)
            <button class="galeri-filter-btn" data-filter="kegiatan" id="filter-kegiatan">Kegiatan</button>
          @endif
          @if($hasPrestasi)
            <button class="galeri-filter-btn" data-filter="prestasi" id="filter-prestasi">Prestasi Siswa</button>
          @endif
        </div>

        {{-- Gallery Grid --}}
        <div class="galeri-masonry-grid" id="galeriGrid">
          @foreach($galeriList as $item)
            @php
              $cat = strtolower($item->kategori ?? 'kegiatan');
              $filterCat = (str_contains($cat, 'prestasi') || str_contains($cat, 'lomba')) ? 'prestasi' : 'kegiatan';
            @endphp
            <div class="galeri-item" data-category="{{ $filterCat }}" data-deskripsi="{{ $item->deskripsi ?: 'Tidak ada deskripsi tambahan.' }}">
              <div class="galeri-img-wrap">
                <img src="{{ $item->foto_url }}" alt="{{ $item->judul }}" referrerpolicy="no-referrer" class="galeri-img">
                <div class="galeri-caption-bar">
                  <h5 class="galeri-img-title">{{ $item->judul }}</h5>
                </div>
              </div>
            </div>
          @endforeach
        </div>

        {{-- Empty State --}}
        <div class="galeri-empty-state d-none text-center py-5" id="emptyState">
          <p class="text-muted" style="font-size: 1.1rem;">Belum ada foto untuk kategori ini.</p>
        </div>
      @else
        <div class="text-center text-muted py-5">Belum ada foto galeri tersedia.</div>
      @endif

    </div>
  </section>

  {{-- Lightbox Modal --}}
  <div class="galeri-lightbox-overlay" id="lightboxOverlay">
    <div class="galeri-lightbox-container">
      <button class="galeri-lightbox-close" id="lightboxClose">
        <i class="fa fa-times"></i>
      </button>
      <button class="galeri-lightbox-nav galeri-lightbox-prev" id="lightboxPrev">
        <i class="fa fa-chevron-left"></i>
      </button>
      <div class="galeri-lightbox-img-wrap">
        <img src="" alt="" class="galeri-lightbox-img" id="lightboxImg">
        <div class="galeri-lightbox-caption" id="lightboxCaption"></div>
      </div>
      <button class="galeri-lightbox-nav galeri-lightbox-next" id="lightboxNext">
        <i class="fa fa-chevron-right"></i>
      </button>
    </div>
  </div>

@endsection

@section('scripts')
<script>
  document.addEventListener('DOMContentLoaded', function () {

    // === Filter Logic ===
    var filterBtns = document.querySelectorAll('.galeri-filter-btn');
    var galeriItems = document.querySelectorAll('.galeri-item');
    var emptyState = document.getElementById('emptyState');

    filterBtns.forEach(function (btn) {
      btn.addEventListener('click', function () {
        filterBtns.forEach(function (b) { b.classList.remove('active'); });
        btn.classList.add('active');
        var filter = btn.getAttribute('data-filter');
        var count = 0;
        galeriItems.forEach(function (item) {
          if (filter === 'all' || item.getAttribute('data-category') === filter) {
            item.style.display = '';
            count++;
          } else {
            item.style.display = 'none';
          }
        });
        if (emptyState) {
          emptyState.classList.toggle('d-none', count > 0);
        }
      });
    });

    // === Lightbox Logic ===
    var overlay    = document.getElementById('lightboxOverlay');
    var lbImg      = document.getElementById('lightboxImg');
    var lbCaption  = document.getElementById('lightboxCaption');
    var closeBtn   = document.getElementById('lightboxClose');
    var prevBtn    = document.getElementById('lightboxPrev');
    var nextBtn    = document.getElementById('lightboxNext');
    var currentIdx = 0;
    var visible    = [];

    function refreshVisible() {
      visible = Array.from(galeriItems).filter(function (i) { return i.style.display !== 'none'; });
    }

    function escapeHtml(text) {
      var div = document.createElement('div');
      div.textContent = text == null ? '' : String(text);
      return div.innerHTML;
    }

    function showLightbox(idx) {
      refreshVisible();
      currentIdx = (idx + visible.length) % visible.length;
      var item   = visible[currentIdx];
      var img    = item.querySelector('.galeri-img');
      var title  = item.querySelector('.galeri-img-title').textContent;
      var deskripsi = item.getAttribute('data-deskripsi') || '-';
      lbImg.src  = img.src;
      lbImg.alt  = img.alt;
      lbCaption.innerHTML = '<div style="font-size: 16px; font-weight: 700; margin-bottom: 4px;">' + escapeHtml(title) + '</div>' +
        '<div style="font-size: 13.5px; color: #e2e8f0; max-width: 680px; margin: 0 auto; line-height: 1.5;">' + escapeHtml(deskripsi) + '</div>';
      overlay.classList.add('active');
      document.body.style.overflow = 'hidden';
    }

    function hideLightbox() {
      overlay.classList.remove('active');
      document.body.style.overflow = '';
    }

    galeriItems.forEach(function (item, i) {
      item.addEventListener('click', function () {
        refreshVisible();
        var vi = visible.indexOf(item);
        if (vi !== -1) { showLightbox(vi); }
      });
    });

    closeBtn.addEventListener('click', hideLightbox);
    overlay.addEventListener('click', function (e) { if (e.target === overlay) { hideLightbox(); } });
    prevBtn.addEventListener('click', function () { showLightbox(currentIdx - 1); });
    nextBtn.addEventListener('click', function () { showLightbox(currentIdx + 1); });
    document.addEventListener('keydown', function (e) {
      if (!overlay.classList.contains('active')) { return; }
      if (e.key === 'Escape')      { hideLightbox(); }
      if (e.key === 'ArrowLeft')   { showLightbox(currentIdx - 1); }
      if (e.key === 'ArrowRight')  { showLightbox(currentIdx + 1); }
    });

  });
</script>
@endsection
