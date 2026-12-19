
@extends('layouts.admin')

@section('title', 'Galeri - Admin TK Harapan Bunda')

@section('styles')
<style>
  .galeri-nav-tabs {
    border-bottom: 1px solid #e2e8f0;
    margin-bottom: 20px;
    gap: 24px;
  }

  .galeri-nav-tabs .nav-link {
    border: none !important;
    background: transparent !important;
    color: #64748b;
    font-size: 13.5px;
    font-weight: 600;
    padding: 0 2px 12px;
    border-bottom: 2px solid transparent !important;
    border-radius: 0 !important;
  }

  .galeri-nav-tabs .nav-link:hover {
    color: #16a34a;
  }

  .galeri-nav-tabs .nav-link.active {
    color: #16a34a;
    font-weight: 700;
    border-bottom-color: #16a34a !important;
  }
</style>
@endsection

@section('content')

  <div class="d-flex justify-content-between align-items-center flex-wrap" style="margin-bottom: 22px; gap: 12px;">
    <div>
      <h1 class="page-header-title">Galeri Sekolah</h1>
      <p class="page-header-sub mb-0">Kelola foto fasilitas, kegiatan, dan prestasi siswa TK Harapan Bunda.</p>
    </div>
    <button type="button" class="btn-brand-primary" data-toggle="modal" data-target="#modalTambahGaleri">
      Tambah Foto
    </button>
  </div>

  @php
    $fasilitasList = $galeriList->filter(fn ($item) => str_contains(strtolower($item->kategori ?? ''), 'fasilitas'))->values();
    $prestasiList = $galeriList->filter(function ($item) {
      $cat = strtolower($item->kategori ?? '');
      return !str_contains($cat, 'fasilitas') && (str_contains($cat, 'prestasi') || str_contains($cat, 'lomba'));
    })->values();
    $kegiatanList = $galeriList->filter(function ($item) {
      $cat = strtolower($item->kategori ?? '');
      return !str_contains($cat, 'fasilitas') && !str_contains($cat, 'prestasi') && !str_contains($cat, 'lomba');
    })->values();

    $galeriGroups = [
      'fasilitas' => ['label' => 'Fasilitas', 'items' => $fasilitasList],
      'kegiatan' => ['label' => 'Kegiatan', 'items' => $kegiatanList],
      'prestasi' => ['label' => 'Prestasi Siswa', 'items' => $prestasiList],
    ];
  @endphp

  <div class="admin-card">
    <div class="d-flex justify-content-between align-items-center flex-wrap" style="border-bottom: 1px solid #e2e8f0; margin-bottom: 20px; gap: 12px;">
      <ul class="nav nav-tabs galeri-nav-tabs mb-0" id="galeriTab" role="tablist" style="border-bottom: none;">
        @foreach($galeriGroups as $slug => $group)
        <li class="nav-item">
          <a class="nav-link {{ $loop->first ? 'active' : '' }}"
            id="tab-{{ $slug }}-link"
            data-toggle="tab"
            href="#tab-{{ $slug }}"
            data-kategori="{{ $group['label'] }}"
            role="tab"
            aria-controls="tab-{{ $slug }}"
            aria-selected="{{ $loop->first ? 'true' : 'false' }}">
            {{ $group['label'] }}
          </a>
        </li>
        @endforeach
      </ul>

      <div style="padding-bottom: 10px;">
        <input type="text" id="searchGaleri" class="form-control" placeholder="Cari foto..." autocomplete="off" style="width: 220px; border-radius: 8px; height: 34px;">
      </div>
    </div>

    <div class="tab-content" id="galeriTabContent">
      @foreach($galeriGroups as $slug => $group)
      <div class="tab-pane fade {{ $loop->first ? 'show active' : '' }}" id="tab-{{ $slug }}" role="tabpanel" aria-labelledby="tab-{{ $slug }}-link">
        @if($group['items']->isEmpty())
          <div class="text-center py-4 text-muted" style="font-size: 13px;">
            Belum ada foto untuk kategori {{ $group['label'] }}.
          </div>
        @else
          <div class="galeri-grid-wrap" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); gap: 16px;">
            @foreach($group['items'] as $item)
            <div class="galeri-photo-card"
              data-search="{{ strtolower($item->judul . ' ' . ($item->deskripsi ?? '')) }}"
              style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 10px; overflow: hidden; display: flex; flex-direction: column;">
              <img src="{{ $item->foto_url }}" alt="{{ $item->judul }}"
                referrerpolicy="no-referrer"
                class="btn-preview-foto"
                data-judul="{{ $item->judul }}"
                data-src="{{ $item->foto_url }}"
                data-toggle="modal"
                data-target="#modalPreviewFoto"
                title="Klik untuk memperbesar"
                style="width: 100%; height: 145px; object-fit: cover; display: block; cursor: pointer;">

              <div style="padding: 12px 14px; flex-grow: 1; display: flex; flex-direction: column; justify-content: space-between;">
                <div>
                  <div style="font-size: 13.5px; font-weight: 600; color: #1e293b; margin-bottom: 4px;">{{ $item->judul }}</div>
                  <p style="font-size: 12.5px; color: #64748b; line-height: 1.5; margin-bottom: 12px;">
                    {{ $item->deskripsi ?: '-' }}
                  </p>
                </div>

                <div class="d-flex justify-content-end" style="gap: 6px; border-top: 1px solid #f1f5f9; padding-top: 10px;">
                  <button type="button" class="btn btn-sm btn-outline-primary btn-edit-galeri"
                    title="Ubah Foto"
                    style="border-radius: 8px; padding: 4px 10px; font-size: 12px; font-weight: 600;"
                    data-id="{{ $item->id_galeri }}"
                    data-judul="{{ $item->judul }}"
                    data-kategori="{{ $item->kategori }}"
                    data-link="{{ $item->link_foto }}"
                    data-deskripsi="{{ $item->deskripsi }}"
                    data-toggle="modal"
                    data-target="#modalEditGaleri">
                    Edit
                  </button>

                  <form action="{{ route('admin.galeri.destroy', $item->id_galeri) }}" method="POST" data-confirm="Apakah Anda yakin ingin menghapus foto {{ $item->judul }}?" style="display: inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-outline-danger"
                      title="Hapus Foto"
                      style="border-radius: 8px; padding: 4px 10px; font-size: 12px; font-weight: 600;">
                      Hapus
                    </button>
                  </form>
                </div>
              </div>
            </div>
            @endforeach
          </div>
          <div class="galeri-search-empty text-center py-4 text-muted" style="display: none; font-size: 13px;">
            Foto yang dicari tidak ditemukan di kategori {{ $group['label'] }}.
          </div>
        @endif
      </div>
      @endforeach
    </div>
  </div>

  <!-- Modal Preview Foto -->
  <div class="modal fade" id="modalPreviewFoto" tabindex="-1" role="dialog" aria-labelledby="modalPreviewFotoLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
      <div class="modal-content" style="border-radius: 16px; border: none; box-shadow: 0 10px 30px rgba(0,0,0,0.15);">
        <div class="modal-header" style="border-bottom: 1px solid #f1f5f9; padding: 16px 22px;">
          <h5 class="modal-title" id="modalPreviewFotoLabel" style="font-weight: 700; color: #1e293b;">Preview Foto</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="background: none; border: none; font-size: 20px;">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body text-center" style="padding: 20px;">
          <img id="previewFotoImg" src="" alt="" style="max-width: 100%; max-height: 400px; border-radius: 10px; object-fit: contain;">
        </div>
      </div>
    </div>
  </div>

  <!-- Modal Tambah Galeri -->
  <div class="modal fade" id="modalTambahGaleri" tabindex="-1" role="dialog" aria-labelledby="modalTambahGaleriLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
      <div class="modal-content" style="border-radius: 16px; border: none; box-shadow: 0 10px 30px rgba(0,0,0,0.1);">
        <form action="{{ route('admin.galeri.store') }}" method="POST">
          @csrf
          <div class="modal-header" style="border-bottom: 1px solid #f1f5f9; padding: 18px 24px;">
            <h5 class="modal-title" id="modalTambahGaleriLabel" style="font-weight: 700; color: #1e293b;">
              Tambah Foto Galeri
            </h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="background: none; border: none; font-size: 20px;">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body" style="padding: 20px 24px;">
            <div class="form-group mb-3">
              <label style="font-weight: 600; color: #475569; font-size: 13px;">Judul Foto / Dokumentasi <span class="text-danger">*</span></label>
              <input type="text" name="judul" class="form-control" placeholder="Contoh: Area Bermain Luar" required style="border-radius: 8px;">
            </div>

            <div class="form-group mb-3">
              <label style="font-weight: 600; color: #475569; font-size: 13px;">Kategori <span class="text-danger">*</span></label>
              <select name="kategori" class="form-control" required style="border-radius: 8px;">
                <option value="" disabled selected>-- Pilih Kategori --</option>
                <option value="Fasilitas">Fasilitas</option>
                <option value="Kegiatan">Kegiatan</option>
                <option value="Prestasi Siswa">Prestasi Siswa</option>
              </select>
            </div>

            <div class="form-group mb-3">
              <label style="font-weight: 600; color: #475569; font-size: 13px;">Link Foto (Google Drive / URL) <span class="text-danger">*</span></label>
              <input type="text" name="link_foto" class="form-control" placeholder="https://drive.google.com/file/d/..." required style="border-radius: 8px;">
              <small class="text-muted">Tempelkan link Google Drive atau URL gambar.</small>
            </div>

            <div class="form-group mb-0">
              <label style="font-weight: 600; color: #475569; font-size: 13px;">Deskripsi Singkat</label>
              <textarea name="deskripsi" class="form-control" rows="2" placeholder="Keterangan singkat mengenai fasilitas atau kegiatan" style="border-radius: 8px;"></textarea>
            </div>
          </div>
          <div class="modal-footer" style="border-top: 1px solid #f1f5f9; padding: 14px 24px;">
            <button type="button" class="btn btn-secondary" data-dismiss="modal" style="border-radius: 8px; font-weight: 600;">Batal</button>
            <button type="submit" class="btn btn-success" style="border-radius: 8px; font-weight: 600; background: var(--primary);">Simpan Foto</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <!-- Modal Edit Galeri -->
  <div class="modal fade" id="modalEditGaleri" tabindex="-1" role="dialog" aria-labelledby="modalEditGaleriLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
      <div class="modal-content" style="border-radius: 16px; border: none; box-shadow: 0 10px 30px rgba(0,0,0,0.1);">
        <form id="formEditGaleri" action="" method="POST">
          @csrf
          @method('PUT')
          <div class="modal-header" style="border-bottom: 1px solid #f1f5f9; padding: 18px 24px;">
            <h5 class="modal-title" id="modalEditGaleriLabel" style="font-weight: 700; color: #1e293b;">
              Ubah Foto Galeri
            </h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="background: none; border: none; font-size: 20px;">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body" style="padding: 20px 24px;">
            <div class="form-group mb-3">
              <label style="font-weight: 600; color: #475569; font-size: 13px;">Judul Foto / Dokumentasi <span class="text-danger">*</span></label>
              <input type="text" id="edit_galeri_judul" name="judul" class="form-control" required style="border-radius: 8px;">
            </div>

            <div class="form-group mb-3">
              <label style="font-weight: 600; color: #475569; font-size: 13px;">Kategori <span class="text-danger">*</span></label>
              <select id="edit_galeri_kategori" name="kategori" class="form-control" required style="border-radius: 8px;">
                <option value="Fasilitas">Fasilitas</option>
                <option value="Kegiatan">Kegiatan</option>
                <option value="Prestasi Siswa">Prestasi Siswa</option>
              </select>
            </div>

            <div class="form-group mb-3">
              <label style="font-weight: 600; color: #475569; font-size: 13px;">Link Foto (Google Drive / URL) <span class="text-danger">*</span></label>
              <input type="text" id="edit_galeri_link" name="link_foto" class="form-control" placeholder="https://drive.google.com/file/d/..." required style="border-radius: 8px;">
              <small class="text-muted">Tempelkan link Google Drive atau URL gambar.</small>
            </div>

            <div class="form-group mb-0">
              <label style="font-weight: 600; color: #475569; font-size: 13px;">Deskripsi Singkat</label>
              <textarea id="edit_galeri_deskripsi" name="deskripsi" class="form-control" rows="2" style="border-radius: 8px;"></textarea>
            </div>
          </div>
          <div class="modal-footer" style="border-top: 1px solid #f1f5f9; padding: 14px 24px;">
            <button type="button" class="btn btn-secondary" data-dismiss="modal" style="border-radius: 8px; font-weight: 600;">Batal</button>
            <button type="submit" class="btn btn-primary" style="border-radius: 8px; font-weight: 600;">Simpan Perubahan</button>
          </div>
        </form>
      </div>
    </div>
  </div>

@endsection

@section('scripts')
<script>
  $(document).ready(function() {
    function filterGaleriPhotos() {
      const keyword = ($('#searchGaleri').val() || '').toLowerCase().trim();
      $('#galeriTabContent .tab-pane').each(function() {
        const $pane = $(this);
        const $cards = $pane.find('.galeri-photo-card');
        if ($cards.length === 0) return;

        let visibleCount = 0;
        $cards.each(function() {
          const text = String($(this).data('search') || '');
          const match = !keyword || text.includes(keyword);
          this.style.display = match ? 'flex' : 'none';
          if (match) visibleCount++;
        });

        $pane.find('.galeri-search-empty').toggle(visibleCount === 0);
      });
    }

    $('#searchGaleri').on('input', filterGaleriPhotos);

    $('#modalTambahGaleri').on('show.bs.modal', function() {
      const activeKategori = $('#galeriTab .nav-link.active').data('kategori');
      if (activeKategori) {
        $(this).find('select[name="kategori"]').val(activeKategori);
      }
    });

    $(document).on('click', '.btn-preview-foto', function() {
      $('#modalPreviewFotoLabel').text($(this).data('judul') || 'Preview Foto');
      $('#previewFotoImg').attr('src', $(this).data('src')).attr('alt', $(this).data('judul') || '');
    });

    $(document).on('click', '.btn-edit-galeri', function() {
      const id = $(this).data('id');
      const judul = $(this).data('judul');
      const kategori = $(this).data('kategori');
      const link = $(this).data('link');
      const deskripsi = $(this).data('deskripsi');

      $('#edit_galeri_judul').val(judul);
      const validKategori = ['Fasilitas', 'Kegiatan', 'Prestasi Siswa'];
      if (validKategori.includes(kategori)) {
        $('#edit_galeri_kategori').val(kategori);
      } else if (String(kategori || '').toLowerCase().includes('fasilitas')) {
        $('#edit_galeri_kategori').val('Fasilitas');
      } else if (String(kategori || '').toLowerCase().includes('prestasi') || String(kategori || '').toLowerCase().includes('lomba')) {
        $('#edit_galeri_kategori').val('Prestasi Siswa');
      } else {
        $('#edit_galeri_kategori').val('Kegiatan');
      }
      $('#edit_galeri_link').val(link);
      $('#edit_galeri_deskripsi').val(deskripsi);

      const updateUrl = "{{ url('/admin/galeri') }}/" + id;
      $('#formEditGaleri').attr('action', updateUrl);
    });
  });
</script>
@endsection
