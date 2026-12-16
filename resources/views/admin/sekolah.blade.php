@extends('layouts.admin')

@section('title', 'Profil Sekolah - Admin TK Harapan Bunda')

@section('styles')
<style>
  .sekolah-nav-tabs {
    border-bottom: none;
    margin-bottom: 0;
    gap: 24px;
  }

  .sekolah-nav-tabs .nav-link {
    border: none !important;
    background: transparent !important;
    color: #64748b;
    font-size: 13.5px;
    font-weight: 600;
    padding: 0 2px 12px;
    border-bottom: 2px solid transparent !important;
    border-radius: 0 !important;
  }

  .sekolah-nav-tabs .nav-link:hover {
    color: #16a34a;
  }

  .sekolah-nav-tabs .nav-link.active {
    color: #16a34a;
    font-weight: 700;
    border-bottom-color: #16a34a !important;
  }

  .kuri-filter-wrap {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-size: inherit;
    color: inherit;
  }

  .dt-search label {
    margin-bottom: 0;
  }
</style>
@endsection

@section('content')
@php
  $activeTab = request('tab', 'profil');
  if (! in_array($activeTab, ['profil', 'struktur', 'kurikulum', 'kalender'])) {
      $activeTab = 'profil';
  }
@endphp

  <!-- Header Halaman -->
  <div style="margin-bottom: 18px;">
    <h1 class="page-header-title">Profil Sekolah</h1>
    <p class="page-header-sub mb-0">Halaman pengelolaan data sekolah.</p>
  </div>

  <!-- Tab Navigasi & Konten dalam Satu Card (Selaras dengan Galeri) -->
  <div class="admin-card">
    <div class="d-flex justify-content-between align-items-center flex-wrap" style="border-bottom: 1px solid #e2e8f0; margin-bottom: 20px; gap: 12px;">
      <ul class="nav nav-tabs sekolah-nav-tabs" id="sekolahTab" role="tablist">
        <li class="nav-item">
          <a class="nav-link {{ $activeTab === 'profil' ? 'active' : '' }}" id="tab-profil-link" data-toggle="tab" href="#tab-profil" role="tab" aria-controls="tab-profil" aria-selected="{{ $activeTab === 'profil' ? 'true' : 'false' }}">
            Profil &amp; Visi Misi
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link {{ $activeTab === 'struktur' ? 'active' : '' }}" id="tab-struktur-link" data-toggle="tab" href="#tab-struktur" role="tab" aria-controls="tab-struktur" aria-selected="{{ $activeTab === 'struktur' ? 'true' : 'false' }}">
            Struktur Sekolah
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link {{ $activeTab === 'kurikulum' ? 'active' : '' }}" id="tab-kurikulum-link" data-toggle="tab" href="#tab-kurikulum" role="tab" aria-controls="tab-kurikulum" aria-selected="{{ $activeTab === 'kurikulum' ? 'true' : 'false' }}">
            Kurikulum
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link {{ $activeTab === 'kalender' ? 'active' : '' }}" id="tab-kalender-link" data-toggle="tab" href="#tab-kalender" role="tab" aria-controls="tab-kalender" aria-selected="{{ $activeTab === 'kalender' ? 'true' : 'false' }}">
            Kalender Akademik
          </a>
        </li>
      </ul>

      <div style="padding-bottom: 10px;">
        <button type="button" id="btnAddGuru" class="btn-brand-primary tab-add-btn {{ $activeTab === 'struktur' ? '' : 'd-none' }}" data-tab="struktur" data-toggle="modal" data-target="#modalTambahGuru">
          Tambah Tenaga Pengajar
        </button>
        <button type="button" id="btnAddKurikulum" class="btn-brand-primary tab-add-btn {{ $activeTab === 'kurikulum' ? '' : 'd-none' }}" data-tab="kurikulum" data-toggle="modal" data-target="#modalTambahKurikulum">
          Tambah Kurikulum
        </button>
        <button type="button" id="btnAddKalender" class="btn-brand-primary tab-add-btn {{ $activeTab === 'kalender' ? '' : 'd-none' }}" data-tab="kalender" data-toggle="modal" data-target="#modalTambahKalender">
          Tambah Agenda
        </button>
      </div>
    </div>

    <div class="tab-content" id="sekolahTabContent">

    <!-- ================= TAB 1: PROFIL & VISI MISI ================= -->
    <div class="tab-pane fade {{ $activeTab === 'profil' ? 'show active' : '' }}" id="tab-profil" role="tabpanel" aria-labelledby="tab-profil-link">
      <form action="{{ route('admin.sekolah.update') }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group mb-4">
          <label style="font-weight: 700; color: #1e293b; font-size: 13.5px; margin-bottom: 6px;">
            Ringkasan Profil Beranda <span class="text-muted font-weight-normal">(Tampil di Halaman Utama Website)</span>
          </label>
          <textarea name="deskripsi_beranda" class="form-control" rows="3" placeholder="Masukkan ringkasan singkat untuk banner halaman utama..." style="border-radius: 10px; line-height: 1.6;">{{ old('deskripsi_beranda', $sekolah->deskripsi_beranda ?? '') }}</textarea>
          <small class="text-muted">Ditampilkan pada banner halaman pertama saat website dibuka.</small>
        </div>

        <div class="form-group mb-4">
          <label style="font-weight: 700; color: #1e293b; font-size: 13.5px; margin-bottom: 6px;">
            Profil Lengkap Sekolah <span class="text-muted font-weight-normal">(Tampil di Halaman Profil Sekolah)</span>
          </label>
          <textarea name="deskripsi_profil" class="form-control" rows="5" placeholder="Masukkan deskripsi profil lengkap sekolah..." style="border-radius: 10px; line-height: 1.6;">{{ old('deskripsi_profil', $sekolah->deskripsi_profil ?? '') }}</textarea>
          <small class="text-muted">Ditampilkan secara lengkap pada halaman Profil Sekolah.</small>
        </div>

        <div class="row">
          <div class="col-md-6 form-group mb-4">
            <label style="font-weight: 700; color: #1e293b; font-size: 13.5px; margin-bottom: 6px;">
              Visi Sekolah <span class="text-danger">*</span>
            </label>
            <textarea name="visi" class="form-control" rows="5" required placeholder="Masukkan visi sekolah..." style="border-radius: 10px; line-height: 1.6;">{{ old('visi', $sekolah->visi ?? '') }}</textarea>
          </div>

          <div class="col-md-6 form-group mb-4">
            <label style="font-weight: 700; color: #1e293b; font-size: 13.5px; margin-bottom: 6px;">
              Misi Sekolah <span class="text-danger">*</span>
            </label>
            <textarea name="misi" class="form-control" rows="5" required placeholder="Masukkan poin-poin misi sekolah..." style="border-radius: 10px; line-height: 1.6;">{{ old('misi', $sekolah->misi ?? '') }}</textarea>
            <small class="text-muted">Gunakan baris baru atau penomoran (1, 2, 3...) untuk memisahkan setiap poin misi.</small>
          </div>
        </div>

        <div class="row">
          <div class="col-md-4 form-group mb-4">
            <label style="font-weight: 700; color: #1e293b; font-size: 13.5px; margin-bottom: 6px;">
              Email Sekolah
            </label>
            <input type="email" name="kontak" class="form-control" value="{{ old('kontak', $sekolah->kontak ?? '') }}" placeholder="Contoh: tkharapanbunda@gmail.com" style="border-radius: 10px;">
            <small class="text-muted">Ditampilkan pada informasi kontak umum di website.</small>
          </div>

          <div class="col-md-4 form-group mb-4">
            <label style="font-weight: 700; color: #1e293b; font-size: 13.5px; margin-bottom: 6px;">
              Nomor Telepon (WhatsApp)
            </label>
            <input type="text" name="no_wa" class="form-control" value="{{ old('no_wa', $sekolah->no_wa ?? '') }}" placeholder="Contoh: 081234567890" style="border-radius: 10px;">
            <small class="text-muted">Tujuan pesan WhatsApp dari halaman Hubungi Kami.</small>
          </div>

          <div class="col-md-4 form-group mb-4">
            <label style="font-weight: 700; color: #1e293b; font-size: 13.5px; margin-bottom: 6px;">
              Link Google Maps (Embed URL)
            </label>
            <input type="text" name="link_maps" class="form-control" value="{{ old('link_maps', $sekolah->link_maps ?? '') }}" placeholder="https://maps.google.com/maps?q=...&output=embed" style="border-radius: 10px;">
          </div>
        </div>

        <div class="d-flex justify-content-end pt-3" style="border-top: 1px solid #f1f5f9;">
          <button type="submit" class="btn-brand-primary" style="padding: 10px 24px; font-size: 13.5px;">
            Simpan Perubahan
          </button>
        </div>
      </form>
    </div>

    <!-- ================= TAB 2: STRUKTUR SEKOLAH ================= -->
    <div class="tab-pane fade {{ $activeTab === 'struktur' ? 'show active' : '' }}" id="tab-struktur" role="tabpanel" aria-labelledby="tab-struktur-link">
        <div class="table-responsive" style="margin: 0 -8px;">
          <table id="tableGuru" class="custom-table" style="width:100%">
            <thead>
              <tr>
                <th style="width: 50px; text-align: center;">No</th>
                <th style="width: 180px;">NIP</th>
                <th>Nama Lengkap</th>
                <th>Jabatan</th>
                <th>Pendidikan</th>
                <th style="width: 140px; text-align: center;">Aksi</th>
              </tr>
            </thead>
            <tbody>
              @foreach($guruList as $index => $guru)
              <tr>
                <td class="text-muted" style="text-align: center;">{{ $index + 1 }}</td>
                <td style="color: #334155; font-size: 13px;">{{ $guru->nip }}</td>
                <td style="color: #334155; font-size: 13px;">{{ $guru->nama }}</td>
                <td style="color: #334155; font-size: 13px;">{{ $guru->jabatan }}</td>
                <td style="color: #334155; font-size: 13px;">{{ $guru->pendidikan ?? '-' }}</td>
                <td style="text-align: center;">
                  <div class="d-flex justify-content-center" style="gap: 6px;">
                    <button type="button" class="btn btn-sm btn-outline-primary btn-edit-guru"
                      title="Ubah Data"
                      style="border-radius: 8px; padding: 4px 10px; font-size: 12px; font-weight: 600;"
                      data-nip="{{ $guru->nip }}"
                      data-nama="{{ $guru->nama }}"
                      data-jabatan="{{ $guru->jabatan }}"
                      data-pendidikan="{{ $guru->pendidikan }}"
                      data-foto="{{ $guru->foto ? asset($guru->foto) : '' }}"
                      data-toggle="modal"
                      data-target="#modalEditGuru">
                      Edit
                    </button>

                    <form action="{{ route('admin.guru.destroy', $guru->nip) }}" method="POST" data-confirm="Apakah Anda yakin ingin menghapus data pengajar {{ $guru->nama }}?" style="display: inline;">
                      @csrf
                      @method('DELETE')
                      <button type="submit" class="btn btn-sm btn-outline-danger"
                        title="Hapus Data"
                        style="border-radius: 8px; padding: 4px 10px; font-size: 12px; font-weight: 600;">
                        Hapus
                      </button>
                    </form>
                  </div>
                </td>
              </tr>
              @endforeach
            </tbody>
          </table>
        </div>
    </div>

    <!-- ================= TAB 3: KURIKULUM ================= -->
    <div class="tab-pane fade {{ $activeTab === 'kurikulum' ? 'show active' : '' }}" id="tab-kurikulum" role="tabpanel" aria-labelledby="tab-kurikulum-link">
        <div id="kurikulumCategoryFilterWrap" class="kuri-filter-wrap">
          <span>Kategori:</span>
          <select id="filterKurikulumKategori" class="dt-input">
            <option value="all">Semua</option>
            <option value="Nilai CERDAS">Nilai CERDAS</option>
            <option value="Aspek Perkembangan">Aspek Perkembangan</option>
            <option value="Kegiatan Intrakurikuler">Kegiatan Intrakurikuler</option>
            <option value="Kegiatan Ekstrakurikuler">Kegiatan Ekstrakurikuler</option>
          </select>
        </div>

        <div class="table-responsive" style="margin: 0 -8px;">
          <table id="tableKurikulum" class="custom-table" style="width:100%">
            <thead>
              <tr>
                <th style="width: 50px; text-align: center;">No</th>
                <th style="width: 220px;">Judul / Poin</th>
                <th>Deskripsi Pembelajaran</th>
                <th style="width: 120px; text-align: center;">Aksi</th>
              </tr>
            </thead>
            <tbody>
              @foreach($kurikulumList as $index => $item)
              <tr data-kategori="{{ $item->kategori }}">
                <td class="text-muted" style="text-align: center;">{{ $index + 1 }}</td>
                <td style="color: #334155; font-size: 13px;">{{ $item->judul }}</td>
                <td style="color: #334155; font-size: 13px; line-height: 1.5;">{{ $item->deskripsi }}</td>
                <td style="text-align: center;">
                  <div class="d-flex justify-content-center" style="gap: 6px;">
                    <button type="button" class="btn btn-sm btn-outline-primary btn-edit-kurikulum"
                      title="Ubah Kurikulum"
                      style="border-radius: 8px; padding: 4px 10px; font-size: 12px; font-weight: 600;"
                      data-id="{{ $item->id_kurikulum }}"
                      data-kategori="{{ $item->kategori }}"
                      data-judul="{{ $item->judul }}"
                      data-deskripsi="{{ $item->deskripsi }}"
                      data-toggle="modal"
                      data-target="#modalEditKurikulum">
                      Edit
                    </button>

                    <form action="{{ route('admin.kurikulum.destroy', $item->id_kurikulum) }}" method="POST" data-confirm="Apakah Anda yakin ingin menghapus kurikulum {{ $item->judul }}?" style="display: inline;">
                      @csrf
                      @method('DELETE')
                      <button type="submit" class="btn btn-sm btn-outline-danger"
                        title="Hapus Kurikulum"
                        style="border-radius: 8px; padding: 4px 10px; font-size: 12px; font-weight: 600;">
                        Hapus
                      </button>
                    </form>
                  </div>
                </td>
              </tr>
              @endforeach
            </tbody>
          </table>
        </div>
    </div>

    <!-- ================= TAB 4: KALENDER AKADEMIK ================= -->
    <div class="tab-pane fade {{ $activeTab === 'kalender' ? 'show active' : '' }}" id="tab-kalender" role="tabpanel" aria-labelledby="tab-kalender-link">
        <div id="kalenderSemesterFilterWrap" class="kuri-filter-wrap">
          <span>Semester:</span>
          <select id="filterKalenderSemester" class="dt-input">
            <option value="all">Semua</option>
            <option value="1">Semester 1</option>
            <option value="2">Semester 2</option>
          </select>
        </div>

        <div class="table-responsive" style="margin: 0 -8px;">
          <table id="tableKalender" class="custom-table" style="width:100%">
            <thead>
              <tr>
                <th style="width: 50px; text-align: center;">No</th>
                <th style="width: 170px;">Tanggal</th>
                <th>Nama Kegiatan</th>
                <th style="width: 120px;">Tahun Ajaran</th>
                <th>Semester</th>
                <th>Keterangan</th>
                <th style="width: 120px; text-align: center;">Aksi</th>
              </tr>
            </thead>
            <tbody>
              @foreach($kalenderList as $index => $item)
              <tr data-semester="{{ $item->semester ?? '' }}">
                <td class="text-muted" style="text-align: center;">{{ $index + 1 }}</td>
                <td style="color: #334155; font-size: 13px;">
                  {{ $item->tanggal ? \Carbon\Carbon::parse($item->tanggal)->locale('id')->translatedFormat('d F Y') : '-' }}
                </td>
                <td style="color: #334155; font-size: 13px;">{{ $item->judul_kegiatan }}</td>
                <td style="color: #334155; font-size: 13px;">{{ $item->tahun_ajaran }}</td>
                <td style="color: #334155; font-size: 13px;">{{ $item->semester ?? '-' }}</td>
                <td style="color: #334155; font-size: 13px;">{{ $item->keterangan ?? '-' }}</td>
                <td style="text-align: center;">
                  <div class="d-flex justify-content-center" style="gap: 6px;">
                    <button type="button" class="btn btn-sm btn-outline-primary btn-edit-kalender"
                      title="Ubah Agenda"
                      style="border-radius: 8px; padding: 4px 10px; font-size: 12px; font-weight: 600;"
                      data-id="{{ $item->id_kalender }}"
                      data-judul="{{ $item->judul_kegiatan }}"
                      data-tahun="{{ $item->tahun_ajaran }}"
                      data-semester="{{ $item->semester }}"
                      data-tanggal="{{ $item->tanggal ? \Carbon\Carbon::parse($item->tanggal)->format('Y-m-d') : '' }}"
                      data-keterangan="{{ $item->keterangan }}"
                      data-toggle="modal"
                      data-target="#modalEditKalender">
                      Edit
                    </button>

                    <form action="{{ route('admin.kalender.destroy', $item->id_kalender) }}" method="POST" data-confirm="Apakah Anda yakin ingin menghapus agenda {{ $item->judul_kegiatan }}?" style="display: inline;">
                      @csrf
                      @method('DELETE')
                      <button type="submit" class="btn btn-sm btn-outline-danger"
                        title="Hapus Agenda"
                        style="border-radius: 8px; padding: 4px 10px; font-size: 12px; font-weight: 600;">
                        Hapus
                      </button>
                    </form>
                  </div>
                </td>
              </tr>
              @endforeach
            </tbody>
          </table>
        </div>
    </div>

    </div>
  </div>

  <!-- ================= MODALS: GURU / STRUKTUR ================= -->
  <div class="modal" id="modalPreviewFotoGuru" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
      <div class="modal-content" style="background: transparent; border: none; box-shadow: none;">
        <div class="modal-body text-center p-0" data-dismiss="modal">
          <img id="previewFotoGuruImg" src="" alt="" style="max-width: 100%; max-height: 80vh; border-radius: 10px; object-fit: contain; box-shadow: 0 12px 32px rgba(0,0,0,0.35);">
        </div>
      </div>
    </div>
  </div>

  <div class="modal fade" id="modalTambahGuru" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
      <div class="modal-content" style="border-radius: 16px; border: none; box-shadow: 0 10px 30px rgba(0,0,0,0.1);">
        <form action="{{ route('admin.guru.store') }}" method="POST" enctype="multipart/form-data">
          @csrf
          <div class="modal-header" style="border-bottom: 1px solid #f1f5f9; padding: 18px 24px;">
            <h5 class="modal-title" style="font-weight: 700; color: #1e293b;">
              Tambah Tenaga Pengajar
            </h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="background: none; border: none; font-size: 20px;">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body" style="padding: 20px 24px;">
            <div class="text-center mb-3">
              <img id="edit_guru_foto_img" src="" alt="Foto Guru"
                class="rounded-circle"
                style="width: 88px; height: 88px; object-fit: cover; object-position: top; border: 2px solid #e2e8f0; cursor: pointer; display: none;">
              <div id="edit_guru_foto_empty" class="mx-auto rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 88px; height: 88px; background: #f1f5f9; color: #94a3b8; border: 2px solid #e2e8f0;">
                <i class="fas fa-user" style="font-size: 32px;"></i>
              </div>
            </div>

            <div class="form-group mb-3">
              <label style="font-weight: 600; color: #475569; font-size: 13px;">NIP / Nomor Identitas <span class="text-danger">*</span></label>
              <input type="text" name="nip" class="form-control" placeholder="Contoh: 19780512 200501 2 003" required style="border-radius: 8px;">
            </div>
            <div class="form-group mb-3">
              <label style="font-weight: 600; color: #475569; font-size: 13px;">Nama Lengkap &amp; Gelar <span class="text-danger">*</span></label>
              <input type="text" name="nama" class="form-control" placeholder="Contoh: Neneng Nurmayanti, S.Pd" required style="border-radius: 8px;">
            </div>
            <div class="row">
              <div class="col-md-6 form-group mb-3">
                <label style="font-weight: 600; color: #475569; font-size: 13px;">Jabatan <span class="text-danger">*</span></label>
                <input type="text" name="jabatan" class="form-control" placeholder="Kepala Sekolah / Guru Kelas" required style="border-radius: 8px;">
              </div>
              <div class="col-md-6 form-group mb-3">
                <label style="font-weight: 600; color: #475569; font-size: 13px;">Pendidikan Terakhir</label>
                <input type="text" name="pendidikan" class="form-control" placeholder="Contoh: S1 PGPAUD" style="border-radius: 8px;">
              </div>
            </div>
            <div class="form-group mb-0">
              <label style="font-weight: 600; color: #475569; font-size: 13px;">Foto Profil Guru</label>
              <input type="file" name="foto" class="form-control-file" accept="image/*" style="font-size: 13px;">
              <small class="text-muted">Format: JPG, PNG, WEBP (Maksimal 2MB)</small>
            </div>
          </div>
          <div class="modal-footer" style="border-top: 1px solid #f1f5f9; padding: 14px 24px;">
            <button type="button" class="btn btn-secondary" data-dismiss="modal" style="border-radius: 8px; font-weight: 600;">Batal</button>
            <button type="submit" class="btn btn-success" style="border-radius: 8px; font-weight: 600; background: var(--primary);">Simpan Data</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <div class="modal fade" id="modalEditGuru" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
      <div class="modal-content" style="border-radius: 16px; border: none; box-shadow: 0 10px 30px rgba(0,0,0,0.1);">
        <form id="formEditGuru" action="" method="POST" enctype="multipart/form-data">
          @csrf
          @method('PUT')
          <div class="modal-header" style="border-bottom: 1px solid #f1f5f9; padding: 18px 24px;">
            <h5 class="modal-title" style="font-weight: 700; color: #1e293b;">
              Ubah Data Tenaga Pengajar
            </h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="background: none; border: none; font-size: 20px;">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body" style="padding: 20px 24px;">
            <div class="text-center mb-3">
              <img id="edit_guru_foto_img" src="" alt="Foto Guru"
                class="rounded-circle"
                style="width: 88px; height: 88px; object-fit: cover; object-position: top; border: 2px solid #e2e8f0; cursor: pointer; display: none;">
              <div id="edit_guru_foto_empty" class="mx-auto rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 88px; height: 88px; background: #f1f5f9; color: #94a3b8; border: 2px solid #e2e8f0;">
                <i class="fas fa-user" style="font-size: 32px;"></i>
              </div>
            </div>

            <div class="form-group mb-3">
              <label style="font-weight: 600; color: #475569; font-size: 13px;">NIP / Nomor Identitas <span class="text-danger">*</span></label>
              <input type="text" id="edit_nip" name="nip" class="form-control" required style="border-radius: 8px;">
            </div>
            <div class="form-group mb-3">
              <label style="font-weight: 600; color: #475569; font-size: 13px;">Nama Lengkap &amp; Gelar <span class="text-danger">*</span></label>
              <input type="text" id="edit_nama" name="nama" class="form-control" required style="border-radius: 8px;">
            </div>
            <div class="row">
              <div class="col-md-6 form-group mb-3">
                <label style="font-weight: 600; color: #475569; font-size: 13px;">Jabatan <span class="text-danger">*</span></label>
                <input type="text" id="edit_jabatan" name="jabatan" class="form-control" required style="border-radius: 8px;">
              </div>
              <div class="col-md-6 form-group mb-3">
                <label style="font-weight: 600; color: #475569; font-size: 13px;">Pendidikan Terakhir</label>
                <input type="text" id="edit_pendidikan" name="pendidikan" class="form-control" style="border-radius: 8px;">
              </div>
            </div>
            <div class="form-group mb-0">
              <label style="font-weight: 600; color: #475569; font-size: 13px;">Ubah Foto Profil (Opsional)</label>
              <input type="file" name="foto" class="form-control-file" accept="image/*" style="font-size: 13px;">
              <small class="text-muted">Biarkan kosong jika tidak ingin mengubah foto</small>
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

  <!-- ================= MODALS: KURIKULUM ================= -->
  <div class="modal fade" id="modalTambahKurikulum" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
      <div class="modal-content" style="border-radius: 16px; border: none; box-shadow: 0 10px 30px rgba(0,0,0,0.1);">
        <form action="{{ route('admin.kurikulum.store') }}" method="POST">
          @csrf
          <div class="modal-header" style="border-bottom: 1px solid #f1f5f9; padding: 18px 24px;">
            <h5 class="modal-title" style="font-weight: 700; color: #1e293b;">
              Tambah Pilar Kurikulum
            </h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="background: none; border: none; font-size: 20px;">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body" style="padding: 20px 24px;">
            <div class="text-center mb-3">
              <img id="edit_guru_foto_img" src="" alt="Foto Guru"
                class="rounded-circle"
                style="width: 88px; height: 88px; object-fit: cover; object-position: top; border: 2px solid #e2e8f0; cursor: pointer; display: none;">
              <div id="edit_guru_foto_empty" class="mx-auto rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 88px; height: 88px; background: #f1f5f9; color: #94a3b8; border: 2px solid #e2e8f0;">
                <i class="fas fa-user" style="font-size: 32px;"></i>
              </div>
            </div>

            <div class="form-group mb-3">
              <label style="font-weight: 600; color: #475569; font-size: 13px;">Kategori <span class="text-danger">*</span></label>
              <select name="kategori" class="form-control" required style="border-radius: 8px;">
                <option value="" disabled selected>-- Pilih Bagian Kurikulum --</option>
                <option value="Nilai CERDAS">Nilai CERDAS</option>
                <option value="Aspek Perkembangan">Aspek Perkembangan</option>
                <option value="Kegiatan Intrakurikuler">Kegiatan Intrakurikuler</option>
                <option value="Kegiatan Ekstrakurikuler">Kegiatan Ekstrakurikuler</option>
              </select>
            </div>
            <div class="form-group mb-3">
              <label style="font-weight: 600; color: #475569; font-size: 13px;">Judul / Poin <span class="text-danger">*</span></label>
              <input type="text" name="judul" class="form-control" placeholder="Contoh: Kognitif / Tari Tradisional / Cinta" required style="border-radius: 8px;">
            </div>
            <div class="form-group mb-0">
              <label style="font-weight: 600; color: #475569; font-size: 13px;">Deskripsi Pembelajaran <span class="text-danger">*</span></label>
              <textarea name="deskripsi" class="form-control" rows="3" placeholder="Jelaskan tujuan dan penerapan nilai ini" required style="border-radius: 8px;"></textarea>
            </div>
          </div>
          <div class="modal-footer" style="border-top: 1px solid #f1f5f9; padding: 14px 24px;">
            <button type="button" class="btn btn-secondary" data-dismiss="modal" style="border-radius: 8px; font-weight: 600;">Batal</button>
            <button type="submit" class="btn btn-success" style="border-radius: 8px; font-weight: 600; background: var(--primary);">Simpan Kurikulum</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <div class="modal fade" id="modalEditKurikulum" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
      <div class="modal-content" style="border-radius: 16px; border: none; box-shadow: 0 10px 30px rgba(0,0,0,0.1);">
        <form id="formEditKurikulum" action="" method="POST">
          @csrf
          @method('PUT')
          <div class="modal-header" style="border-bottom: 1px solid #f1f5f9; padding: 18px 24px;">
            <h5 class="modal-title" style="font-weight: 700; color: #1e293b;">
              Ubah Pilar Kurikulum
            </h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="background: none; border: none; font-size: 20px;">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body" style="padding: 20px 24px;">
            <div class="text-center mb-3">
              <img id="edit_guru_foto_img" src="" alt="Foto Guru"
                class="rounded-circle"
                style="width: 88px; height: 88px; object-fit: cover; object-position: top; border: 2px solid #e2e8f0; cursor: pointer; display: none;">
              <div id="edit_guru_foto_empty" class="mx-auto rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 88px; height: 88px; background: #f1f5f9; color: #94a3b8; border: 2px solid #e2e8f0;">
                <i class="fas fa-user" style="font-size: 32px;"></i>
              </div>
            </div>

            <div class="form-group mb-3">
              <label style="font-weight: 600; color: #475569; font-size: 13px;">Kategori <span class="text-danger">*</span></label>
              <select id="edit_kuri_kategori" name="kategori" class="form-control" required style="border-radius: 8px;">
                <option value="Nilai CERDAS">Nilai CERDAS</option>
                <option value="Aspek Perkembangan">Aspek Perkembangan</option>
                <option value="Kegiatan Intrakurikuler">Kegiatan Intrakurikuler</option>
                <option value="Kegiatan Ekstrakurikuler">Kegiatan Ekstrakurikuler</option>
              </select>
            </div>
            <div class="form-group mb-3">
              <label style="font-weight: 600; color: #475569; font-size: 13px;">Judul / Poin <span class="text-danger">*</span></label>
              <input type="text" id="edit_kuri_judul" name="judul" class="form-control" required style="border-radius: 8px;">
            </div>
            <div class="form-group mb-0">
              <label style="font-weight: 600; color: #475569; font-size: 13px;">Deskripsi Pembelajaran <span class="text-danger">*</span></label>
              <textarea id="edit_kuri_deskripsi" name="deskripsi" class="form-control" rows="3" required style="border-radius: 8px;"></textarea>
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

  <!-- ================= MODALS: KALENDER AKADEMIK ================= -->
  <div class="modal fade" id="modalTambahKalender" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
      <div class="modal-content" style="border-radius: 16px; border: none; box-shadow: 0 10px 30px rgba(0,0,0,0.1);">
        <form action="{{ route('admin.kalender.store') }}" method="POST">
          @csrf
          <div class="modal-header" style="border-bottom: 1px solid #f1f5f9; padding: 18px 24px;">
            <h5 class="modal-title" style="font-weight: 700; color: #1e293b;">
              Tambah Agenda Kalender
            </h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="background: none; border: none; font-size: 20px;">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body" style="padding: 20px 24px;">
            <div class="text-center mb-3">
              <img id="edit_guru_foto_img" src="" alt="Foto Guru"
                class="rounded-circle"
                style="width: 88px; height: 88px; object-fit: cover; object-position: top; border: 2px solid #e2e8f0; cursor: pointer; display: none;">
              <div id="edit_guru_foto_empty" class="mx-auto rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 88px; height: 88px; background: #f1f5f9; color: #94a3b8; border: 2px solid #e2e8f0;">
                <i class="fas fa-user" style="font-size: 32px;"></i>
              </div>
            </div>

            <div class="form-group mb-3">
              <label style="font-weight: 600; color: #475569; font-size: 13px;">Nama Kegiatan / Agenda <span class="text-danger">*</span></label>
              <input type="text" name="judul_kegiatan" class="form-control" placeholder="Contoh: Hari Sumpah Pemuda / MPLS" required style="border-radius: 8px;">
            </div>
            <div class="row">
              <div class="col-md-6 form-group mb-3">
                <label style="font-weight: 600; color: #475569; font-size: 13px;">Tahun Ajaran <span class="text-danger">*</span></label>
                <input type="text" name="tahun_ajaran" class="form-control" value="2026/2027" required style="border-radius: 8px;">
              </div>
              <div class="col-md-6 form-group mb-3">
                <label style="font-weight: 600; color: #475569; font-size: 13px;">Semester <span class="text-danger">*</span></label>
                <select name="semester" class="form-control" required style="border-radius: 8px;">
                  <option value="" disabled selected>-- Pilih Semester --</option>
                  <option value="1">Semester 1</option>
                  <option value="2">Semester 2</option>
                </select>
              </div>
            </div>
            <div class="form-group mb-3">
              <label style="font-weight: 600; color: #475569; font-size: 13px;">Tanggal <span class="text-danger">*</span></label>
              <input type="date" name="tanggal" class="form-control" required style="border-radius: 8px;">
            </div>
            <div class="form-group mb-0">
              <label style="font-weight: 600; color: #475569; font-size: 13px;">Keterangan Tambahan</label>
              <textarea name="keterangan" class="form-control" rows="3" placeholder="Contoh: Seluruh KBM ditiadakan" style="border-radius: 8px;"></textarea>
            </div>
          </div>
          <div class="modal-footer" style="border-top: 1px solid #f1f5f9; padding: 14px 24px;">
            <button type="button" class="btn btn-secondary" data-dismiss="modal" style="border-radius: 8px; font-weight: 600;">Batal</button>
            <button type="submit" class="btn btn-success" style="border-radius: 8px; font-weight: 600; background: var(--primary);">Simpan Agenda</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <div class="modal fade" id="modalEditKalender" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
      <div class="modal-content" style="border-radius: 16px; border: none; box-shadow: 0 10px 30px rgba(0,0,0,0.1);">
        <form id="formEditKalender" action="" method="POST">
          @csrf
          @method('PUT')
          <div class="modal-header" style="border-bottom: 1px solid #f1f5f9; padding: 18px 24px;">
            <h5 class="modal-title" style="font-weight: 700; color: #1e293b;">
              Ubah Agenda Kalender
            </h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="background: none; border: none; font-size: 20px;">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body" style="padding: 20px 24px;">
            <div class="text-center mb-3">
              <img id="edit_guru_foto_img" src="" alt="Foto Guru"
                class="rounded-circle"
                style="width: 88px; height: 88px; object-fit: cover; object-position: top; border: 2px solid #e2e8f0; cursor: pointer; display: none;">
              <div id="edit_guru_foto_empty" class="mx-auto rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 88px; height: 88px; background: #f1f5f9; color: #94a3b8; border: 2px solid #e2e8f0;">
                <i class="fas fa-user" style="font-size: 32px;"></i>
              </div>
            </div>

            <div class="form-group mb-3">
              <label style="font-weight: 600; color: #475569; font-size: 13px;">Nama Kegiatan / Agenda <span class="text-danger">*</span></label>
              <input type="text" id="edit_kalender_judul" name="judul_kegiatan" class="form-control" required style="border-radius: 8px;">
            </div>
            <div class="row">
              <div class="col-md-6 form-group mb-3">
                <label style="font-weight: 600; color: #475569; font-size: 13px;">Tahun Ajaran <span class="text-danger">*</span></label>
                <input type="text" id="edit_kalender_tahun" name="tahun_ajaran" class="form-control" required style="border-radius: 8px;">
              </div>
              <div class="col-md-6 form-group mb-3">
                <label style="font-weight: 600; color: #475569; font-size: 13px;">Semester <span class="text-danger">*</span></label>
                <select id="edit_kalender_semester" name="semester" class="form-control" required style="border-radius: 8px;">
                  <option value="1">Semester 1</option>
                  <option value="2">Semester 2</option>
                </select>
              </div>
            </div>
            <div class="form-group mb-3">
              <label style="font-weight: 600; color: #475569; font-size: 13px;">Tanggal <span class="text-danger">*</span></label>
              <input type="date" id="edit_kalender_tanggal" name="tanggal" class="form-control" required style="border-radius: 8px;">
            </div>
            <div class="form-group mb-0">
              <label style="font-weight: 600; color: #475569; font-size: 13px;">Keterangan Tambahan</label>
              <textarea id="edit_kalender_keterangan" name="keterangan" class="form-control" rows="3" style="border-radius: 8px;"></textarea>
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
    function syncTabAddButton(tabKey) {
      $('.tab-add-btn').addClass('d-none');
      $('.tab-add-btn[data-tab="' + tabKey + '"]').removeClass('d-none');
    }

    $('#sekolahTab a[data-toggle="tab"]').on('click shown.bs.tab', function(e) {
      const targetHref = $(this).attr('href') || $(e.target).attr('href') || '';
      const tabKey = targetHref.replace('#tab-', '');
      syncTabAddButton(tabKey);
      if (e.type === 'shown') {
        try {
          $.fn.dataTable.tables({ visible: true, api: true }).columns.adjust();
        } catch (err) {}
      }
    });

    function populateEditGuru($btn) {
      if (!$btn || !$btn.length) return;
      const nip = $btn.attr('data-nip') || '';
      const nama = $btn.attr('data-nama') || '';
      const foto = $btn.attr('data-foto') || '';

      if (foto) {
        $('#edit_guru_foto_img').attr('src', foto).attr('alt', nama).show();
        $('#edit_guru_foto_empty').hide().removeClass('d-inline-flex');
      } else {
        $('#edit_guru_foto_img').hide().attr('src', '');
        $('#edit_guru_foto_empty').show().addClass('d-inline-flex');
      }

      $('#edit_nip').val(nip);
      $('#edit_nama').val(nama);
      $('#edit_jabatan').val($btn.attr('data-jabatan') || '');
      $('#edit_pendidikan').val($btn.attr('data-pendidikan') || '');
      $('#formEditGuru').attr('action', "{{ url('/admin/guru') }}/" + encodeURIComponent(nip));
    }

    $('#modalEditGuru').on('show.bs.modal', function(e) {
      if (e.relatedTarget) {
        populateEditGuru($(e.relatedTarget));
      }
    });

    $(document).on('click', '.btn-edit-guru', function() {
      populateEditGuru($(this));
    });

    $(document).on('click', '#edit_guru_foto_img', function() {
      const src = $(this).attr('src');
      if (!src) return;
      $('#previewFotoGuruImg').attr('src', src).attr('alt', $('#edit_nama').val() || '');
      $('#modalPreviewFotoGuru').modal('show');
    });

    $('#modalPreviewFotoGuru').on('hidden.bs.modal', function() {
      if ($('#modalEditGuru').hasClass('show')) {
        $('body').addClass('modal-open');
      }
    });

    $(document).on('click', '.btn-edit-kurikulum', function() {
      const id = $(this).attr('data-id');
      const rawKat = String($(this).attr('data-kategori') || '');
      const validKat = ['Nilai CERDAS', 'Aspek Perkembangan', 'Kegiatan Intrakurikuler', 'Kegiatan Ekstrakurikuler'];
      $('#edit_kuri_kategori').val(validKat.includes(rawKat) ? rawKat : 'Nilai CERDAS');
      $('#edit_kuri_judul').val($(this).attr('data-judul') || '');
      $('#edit_kuri_deskripsi').val($(this).attr('data-deskripsi') || '');
      $('#formEditKurikulum').attr('action', "{{ url('/admin/kurikulum') }}/" + id);
    });

    $(document).on('click', '.btn-edit-kalender', function() {
      const id = $(this).attr('data-id');
      $('#edit_kalender_judul').val($(this).attr('data-judul') || '');
      $('#edit_kalender_tahun').val($(this).attr('data-tahun') || '');
      $('#edit_kalender_semester').val(String($(this).attr('data-semester') || '1'));
      $('#edit_kalender_tanggal').val($(this).attr('data-tanggal') || '');
      $('#edit_kalender_keterangan').val($(this).attr('data-keterangan') || '');
      $('#formEditKalender').attr('action', "{{ url('/admin/kalender') }}/" + id);
    });

    $('#tableGuru').DataTable({
      language: {
        search: 'Cari:',
        lengthMenu: 'Tampilkan _MENU_ data',
        info: 'Menampilkan _START_ sampai _END_ dari _TOTAL_ data',
        infoEmpty: 'Tidak ada data yang tersedia',
        infoFiltered: '(difilter dari _MAX_ total data)',
        paginate: { first: 'Pertama', last: 'Terakhir', next: 'Berikutnya', previous: 'Sebelumnya' },
        zeroRecords: 'Tidak ada data yang cocok dengan pencarian',
        emptyTable: 'Belum ada data guru atau tenaga pengajar.'
      },
      columnDefs: [{ orderable: false, targets: [0, 5] }],
      pageLength: 10,
      order: [[2, 'asc']]
    });

    let activeKurikulumKategori = 'all';
    $.fn.dataTable.ext.search.push(function(settings, data, dataIndex) {
      if (!settings || !settings.nTable || settings.nTable.id !== 'tableKurikulum') return true;
      if (activeKurikulumKategori === 'all') return true;
      const tr = new $.fn.dataTable.Api(settings).row(dataIndex).node();
      return tr && tr.getAttribute('data-kategori') === activeKurikulumKategori;
    });

    const tableKurikulum = $('#tableKurikulum').DataTable({
      language: {
        search: 'Cari:',
        lengthMenu: 'Tampilkan _MENU_ data',
        info: 'Menampilkan _START_–_END_ dari _TOTAL_ data',
        infoEmpty: 'Tidak ada data',
        infoFiltered: '(difilter dari _MAX_ total data)',
        paginate: { first: '«', last: '»', next: '›', previous: '‹' },
        zeroRecords: 'Tidak ada kurikulum yang cocok',
        emptyTable: 'Belum ada data kurikulum.'
      },
      columnDefs: [{ orderable: false, targets: [0, 3] }],
      pageLength: 10,
      order: [[1, 'asc']],
      initComplete: function() {
        const $searchWrap = $('#tableKurikulum_wrapper').find('.dt-search, .dataTables_filter').first();
        if ($searchWrap.length) {
          $searchWrap.css({ display: 'inline-flex', alignItems: 'center', flexWrap: 'wrap', gap: '12px' });
          $('#kurikulumCategoryFilterWrap').prependTo($searchWrap);
        }
      }
    });

    $('#filterKurikulumKategori').on('change', function() {
      activeKurikulumKategori = $(this).val() || 'all';
      tableKurikulum.draw();
    });

    $('#modalTambahKurikulum').on('show.bs.modal', function() {
      if (activeKurikulumKategori && activeKurikulumKategori !== 'all') {
        $(this).find('select[name="kategori"]').val(activeKurikulumKategori);
      }
    });

    let activeKalenderSemester = 'all';
    $.fn.dataTable.ext.search.push(function(settings, data, dataIndex) {
      if (!settings || !settings.nTable || settings.nTable.id !== 'tableKalender') return true;
      if (activeKalenderSemester === 'all') return true;
      const tr = new $.fn.dataTable.Api(settings).row(dataIndex).node();
      return tr && String(tr.getAttribute('data-semester') || '') === activeKalenderSemester;
    });

    const tableKalender = $('#tableKalender').DataTable({
      language: {
        search: 'Cari:',
        lengthMenu: 'Tampilkan _MENU_ data',
        info: 'Menampilkan _START_–_END_ dari _TOTAL_ data',
        infoEmpty: 'Tidak ada data',
        infoFiltered: '(difilter dari _MAX_ total data)',
        paginate: { first: '«', last: '»', next: '›', previous: '‹' },
        zeroRecords: 'Tidak ada agenda yang cocok',
        emptyTable: 'Belum ada agenda kalender.'
      },
      columnDefs: [{ orderable: false, targets: [0, 6] }],
      pageLength: 10,
      order: [[1, 'asc']],
      initComplete: function() {
        const $searchWrap = $('#tableKalender_wrapper').find('.dt-search, .dataTables_filter').first();
        if ($searchWrap.length) {
          $searchWrap.css({ display: 'inline-flex', alignItems: 'center', flexWrap: 'wrap', gap: '12px' });
          $('#kalenderSemesterFilterWrap').prependTo($searchWrap);
        }
      }
    });

    $('#filterKalenderSemester').on('change', function() {
      activeKalenderSemester = $(this).val() || 'all';
      tableKalender.draw();
    });

    $('#modalTambahKalender').on('show.bs.modal', function() {
      if (activeKalenderSemester && activeKalenderSemester !== 'all') {
        $(this).find('select[name="semester"]').val(activeKalenderSemester);
      }
    });
  });
</script>
@endsection
