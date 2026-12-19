@extends('layouts.public')

@section('title', 'TK Harapan Bunda - Galeri Foto Kegiatan')

@section('top_container')
  @include('public.navbar.navbar')
@endsection

@section('content')

  <style>
    .gal-tabs {
      display: flex;
      justify-content: center;
      flex-wrap: wrap;
      gap: 28px;
      border-bottom: 1px solid #e5e7eb;
      margin-bottom: 30px;
    }

    .gal-tab {
      background: transparent;
      border: none;
      border-bottom: 2px solid transparent;
      padding: 8px 4px 10px;
      font-size: 15px;
      font-weight: 600;
      color: #64748b;
      cursor: pointer;
      outline: none !important;
      transition: color 0.15s ease, border-color 0.15s ease;
    }

    .gal-tab:hover {
      color: #1e293b;
    }

    .gal-tab.active {
      color: #16a34a;
      border-bottom-color: #16a34a;
    }

    .gal-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 24px;
    }

    .gal-card {
      background: #ffffff;
      border: 1px solid #e2e8f0;
      border-radius: 10px;
      overflow: hidden;
      cursor: pointer;
      display: flex;
      flex-direction: column;
    }

    .gal-card:hover .gal-card-title {
      color: #16a34a;
    }

    .gal-card-photo {
      width: 100%;
      aspect-ratio: 4 / 3;
      object-fit: cover;
      display: block;
      background: #f1f5f9;
    }

    .gal-card-body {
      padding: 14px 16px 16px;
      flex: 1;
    }

    .gal-card-title {
      font-size: 15.5px;
      font-weight: 700;
      color: #1e293b;
      margin: 0 0 6px;
      line-height: 1.35;
      transition: color 0.15s ease;
    }

    .gal-card-desc {
      font-size: 13.5px;
      color: #475569;
      line-height: 1.55;
      margin: 0;
    }

    @media (max-width: 991px) {
      .gal-grid {
        grid-template-columns: repeat(2, 1fr);
      }
    }

    @media (max-width: 575px) {
      .gal-grid {
        grid-template-columns: 1fr;
      }
    }
  </style>

  {{-- Galeri Section --}}
  <section class="galeri_section layout_padding">
    <div class="container">

      <h2 class="main-heading text-center mb-2">
        Galeri Sekolah
      </h2>
      <p class="text-center mb-4">
        Dokumentasi kegiatan dan prestasi anak-anak TK Harapan Bunda.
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
        <div class="gal-tabs">
          <button type="button" class="gal-tab active" data-filter="all">Semua</button>
          @if($hasKegiatan)
            <button type="button" class="gal-tab" data-filter="kegiatan">Kegiatan</button>
          @endif
          @if($hasPrestasi)
            <button type="button" class="gal-tab" data-filter="prestasi">Prestasi Siswa</button>
          @endif
        </div>

        {{-- Gallery Grid --}}
        <div class="gal-grid" id="galeriGrid">
          @foreach($galeriList as $item)
            @php
              $cat = strtolower($item->kategori ?? 'kegiatan');
              $filterCat = (str_contains($cat, 'prestasi') || str_contains($cat, 'lomba')) ? 'prestasi' : 'kegiatan';
            @endphp
            <div class="gal-card galeri-item" data-category="{{ $filterCat }}" data-deskripsi="{{ $item->deskripsi ?: '' }}">
              <img src="{{ $item->foto_url }}" alt="{{ $item->judul }}" referrerpolicy="no-referrer" class="gal-card-photo galeri-img" loading="lazy">
              <div class="gal-card-body">
                <h5 class="gal-card-title galeri-img-title">{{ $item->judul }}</h5>
                @if(!empty($item->deskripsi))
                  <p class="gal-card-desc">{{ $item->deskripsi }}</p>
                @endif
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
    var filterBtns = document.querySelectorAll('.gal-tab');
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
      var deskripsi = item.getAttribute('data-deskripsi') || '';
      lbImg.src  = img.src;
      lbImg.alt  = img.alt;
      lbCaption.innerHTML = '<div style="font-size: 16px; font-weight: 700; margin-bottom: 4px;">' + escapeHtml(title) + '</div>' +
        (deskripsi ? '<div style="font-size: 13.5px; color: #e2e8f0; max-width: 680px; margin: 0 auto; line-height: 1.5;">' + escapeHtml(deskripsi) + '</div>' : '');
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
