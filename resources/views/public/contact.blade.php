@extends('layouts.public')

@section('title', 'TK Harapan Bunda - Hubungi Kami')

@section('top_container')
  @include('public.navbar.navbar')
@endsection

@section('styles')
<style>
  .public-contact-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 16px;
    padding: 30px;
    box-shadow: 0 10px 25px rgba(15, 23, 42, 0.05);
  }

  .public-contact-card .form-control {
    background-color: #f8fafc;
    border: 1px solid #cbd5e1;
    border-radius: 10px;
    padding: 10px 14px;
    font-size: 0.94rem;
    line-height: 1.5;
    height: auto;
    color: #1e293b;
    margin: 0;
  }

  .public-contact-card select.form-control {
    height: auto !important;
    min-height: 44px;
    padding-top: 9px;
    padding-bottom: 9px;
  }

  .public-contact-card .form-control::placeholder {
    color: #94a3b8;
  }

  .public-contact-card .form-control:focus {
    background-color: #ffffff;
    border-color: #25d366;
    box-shadow: none;
  }

  .contact-info-box {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 14px;
    padding: 18px 20px;
    display: flex;
    align-items: flex-start;
    gap: 15px;
    box-shadow: 0 4px 12px rgba(15, 23, 42, 0.04);
  }

  .contact-info-icon {
    width: 44px;
    height: 44px;
    border-radius: 50%;
    background: #25d366;
    color: #ffffff;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 18px;
    flex-shrink: 0;
  }
</style>
@endsection

@section('content')

  @php
    $waDigits = preg_replace('/[^0-9]/', '', (string) ($sekolah?->no_wa ?? ''));
    if (str_starts_with($waDigits, '0')) {
      $waDigits = '62' . substr($waDigits, 1);
    }
  @endphp

  <!-- contact section -->
  <section class="contact_section layout_padding">
    <div class="container">
      <div class="text-center mb-5">
        <h2 class="main-heading mb-3">
          Kami Siap Membantu Anda
        </h2>
        <p class="mx-auto text-muted mb-0" style="max-width: 680px; font-size: 0.98rem; line-height: 1.7;">
          Silakan hubungi kami melalui telepon, WhatsApp, email, atau datang langsung ke TK Harapan Bunda. Layanan kantor sekolah buka setiap hari Senin – Jumat pukul 07.30 – 15.00 WIB, dan kami berusaha membalas setiap pesan dengan cepat.
        </p>
      </div>

      <div class="row align-items-start">
        <!-- Kolom Kiri: Info Kontak -->
        <div class="col-lg-5 mb-4 mb-lg-0">
          <div style="display: flex; flex-direction: column; gap: 14px;">
            <div class="contact-info-box">
              <span class="contact-info-icon">
                <i class="fa fa-map-marker"></i>
              </span>
              <div>
                <div style="font-weight: 700; color: #1e293b; font-size: 0.98rem; margin-bottom: 3px;">Kunjungi Kami</div>
                <div style="color: #475569; font-size: 0.88rem; line-height: 1.55;">
                  Jl. Babakan Ciparay No. 251, Sukahaji, Kec. Babakan Ciparay, Kota Bandung, Jawa Barat 40242
                </div>
              </div>
            </div>

            <div class="contact-info-box">
              <span class="contact-info-icon">
                <i class="fa fa-phone"></i>
              </span>
              <div>
                <div style="font-weight: 700; color: #1e293b; font-size: 0.98rem; margin-bottom: 3px;">Telepon / WhatsApp</div>
                @if(!empty($sekolah?->no_wa))
                  <a href="{{ $waDigits ? 'https://wa.me/' . $waDigits : 'tel:' . $sekolah->no_wa }}" target="_blank" rel="noopener" style="color: #475569; font-size: 0.88rem; line-height: 1.55; display: inline-block; margin-bottom: 2px;">
                    {{ $sekolah->no_wa }}
                  </a>
                @else
                  <div style="color: #475569; font-size: 0.88rem; line-height: 1.55;">Belum diatur</div>
                @endif
                <div style="color: #64748b; font-size: 0.85rem;">Senin – Jumat, 07.30 – 15.00 WIB</div>
              </div>
            </div>

            <div class="contact-info-box">
              <span class="contact-info-icon">
                <i class="fa fa-envelope"></i>
              </span>
              <div>
                <div style="font-weight: 700; color: #1e293b; font-size: 0.98rem; margin-bottom: 3px;">Email Sekolah</div>
                @if(!empty($sekolah?->kontak))
                  <a href="mailto:{{ $sekolah->kontak }}" style="color: #475569; font-size: 0.88rem; line-height: 1.55; word-break: break-word;">
                    {{ $sekolah->kontak }}
                  </a>
                @else
                  <div style="color: #475569; font-size: 0.88rem; line-height: 1.55;">-</div>
                @endif
              </div>
            </div>

            <p class="mb-0 mt-1" style="font-size: 0.86rem; color: #64748b; line-height: 1.6; padding: 0 4px;">
              Terlambat menjemput anak? Silakan langsung hubungi nomor telepon atau WhatsApp sekolah agar guru dapat mendampingi anak dengan baik.
            </p>
          </div>
        </div>

        <!-- Kolom Kanan: Form Kirim Pesan -->
        <div class="col-lg-7">
          <div class="public-contact-card">
            @if(session('success'))
              <div class="alert alert-success" role="alert" style="border-radius: 10px; font-size: 0.92rem;">
                {{ session('success') }}
              </div>
            @endif

            @if(session('error'))
              <div class="alert alert-danger" role="alert" style="border-radius: 10px; font-size: 0.92rem;">
                {{ session('error') }}
              </div>
            @endif

            @if($errors->any())
              <div class="alert alert-danger" role="alert" style="border-radius: 10px; font-size: 0.92rem;">
                {{ $errors->first() }}
              </div>
            @endif

            @php
              $topikPresets = [
                'Informasi Pendaftaran Siswa Baru (PPDB)',
                'Jadwal Kunjungan / Observasi Sekolah',
                'Pertanyaan Kegiatan & Kurikulum',
                'Informasi Kehadiran & Penjemputan Anak',
              ];
              $oldSubject = old('subject', '');
              $isCustomSubject = $oldSubject !== '' && !in_array($oldSubject, $topikPresets, true);
            @endphp

            <form id="formContactWa" action="{{ route('contact.send') }}" method="POST">
              @csrf
              <input type="hidden" id="inputSubjectFinal" name="subject" value="{{ $oldSubject }}">

              <div class="row">
                <div class="col-md-6 form-group mb-3">
                  <label style="font-weight: 600; color: #334155; font-size: 0.9rem;">Nama Lengkap</label>
                  <input type="text" class="form-control" name="name" value="{{ old('name') }}" placeholder="Masukkan nama lengkap" required>
                </div>
                <div class="col-md-6 form-group mb-3">
                  <label style="font-weight: 600; color: #334155; font-size: 0.9rem;">Nomor Telepon / WhatsApp</label>
                  <input type="text" class="form-control" name="phone" value="{{ old('phone') }}" placeholder="Contoh: 081234567890" required>
                </div>
              </div>

              <div class="form-group mb-3">
                <label style="font-weight: 600; color: #334155; font-size: 0.9rem;">Topik / Subjek Pesan</label>
                <select id="selectTopikPesan" class="form-control" required>
                  <option value="" disabled {{ $oldSubject === '' ? 'selected' : '' }}>-- Pilih Topik Pesan atau Tulis Sendiri --</option>
                  @foreach($topikPresets as $preset)
                    <option value="{{ $preset }}" {{ $oldSubject === $preset ? 'selected' : '' }}>{{ $preset }}</option>
                  @endforeach
                  <option value="__custom__" {{ $isCustomSubject ? 'selected' : '' }}>Lainnya (Tulis Topik Sendiri)</option>
                </select>
                <input type="text" id="inputTopikCustom" class="form-control mt-2 {{ $isCustomSubject ? '' : 'd-none' }}" value="{{ $isCustomSubject ? $oldSubject : '' }}" placeholder="Tulis topik pesan Anda..." maxlength="150" {{ $isCustomSubject ? 'required' : '' }}>
              </div>

              <div class="form-group mb-4">
                <label style="font-weight: 600; color: #334155; font-size: 0.9rem;">Pesan</label>
                <textarea class="form-control" name="message" rows="5" placeholder="Tulis pesan atau pertanyaan Anda di sini..." required>{{ old('message') }}</textarea>
              </div>
              <div>
                <button type="submit" class="btn btn-success px-5 py-2 font-weight-bold" style="border-radius: 25px; background-color: #25d366; border: none;">
                  Kirim Pesan
                </button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </section>
  <!-- end contact section -->

  <!-- map section -->
  <section class="map_section layout_padding-top">
    <div class="container text-center mb-4">
      <h2 class="main-heading">
        Lokasi TK Harapan Bunda
      </h2>
      <p class="text-center mb-1">
        Jl. Babakan Ciparay No.251, Sukahaji, Kec. Babakan Ciparay, Kota Bandung, Jawa Barat 40242
      </p>
      @if(!empty($sekolah?->kontak))
        <p class="text-center text-muted mb-0">
          Email: {{ $sekolah->kontak }}
        </p>
      @endif
    </div>
    <div class="container-fluid p-0">
      <iframe
        src="{{ (!empty($sekolah?->link_maps) && str_contains($sekolah->link_maps, 'output=embed')) ? $sekolah->link_maps : 'https://maps.google.com/maps?q=Jl.+Babakan+Ciparay+No.251,+Sukahaji,+Kec.+Babakan+Ciparay,+Kota+Bandung,+Jawa+Barat+40242&output=embed' }}"
        width="100%"
        height="450"
        style="border:0;"
        allowfullscreen=""
        loading="lazy"
        referrerpolicy="no-referrer-when-downgrade">
      </iframe>
    </div>
  </section>
  <!-- end map section -->

@endsection

@section('scripts')
<script>
  (function () {
    const selectTopik = document.getElementById('selectTopikPesan');
    const customInput = document.getElementById('inputTopikCustom');
    const finalInput = document.getElementById('inputSubjectFinal');
    const form = document.getElementById('formContactWa');

    if (!selectTopik || !customInput || !finalInput || !form) return;

    function syncSubject() {
      if (selectTopik.value === '__custom__') {
        customInput.classList.remove('d-none');
        customInput.required = true;
        finalInput.value = customInput.value.trim();
      } else {
        customInput.classList.add('d-none');
        customInput.required = false;
        finalInput.value = selectTopik.value;
      }
    }

    selectTopik.addEventListener('change', function () {
      syncSubject();
      if (selectTopik.value === '__custom__') {
        customInput.focus();
      }
    });

    customInput.addEventListener('input', syncSubject);
    form.addEventListener('submit', syncSubject);
    syncSubject();
  })();
</script>
@endsection
