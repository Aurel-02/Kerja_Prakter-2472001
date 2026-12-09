@extends('layouts.admin')

@section('title', 'Profil Sekolah - Admin TK Harapan Bunda')

@section('styles')
<style>
  .sekolah-tabs {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
    margin-bottom: 20px;
  }

  .sekolah-tabs .nav-link {
    border-radius: 10px;
    padding: 9px 18px;
    font-size: 13.5px;
    font-weight: 600;
    color: #475569;
    background: #ffffff;
    border: 1px solid #e2e8f0;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    transition: all 0.2s ease;
  }

  .sekolah-tabs .nav-link:hover {
    background: #f0fdf4;
    color: #16a34a;
    border-color: #bbf7d0;
  }

  .sekolah-tabs .nav-link.active {
    background: #16a34a;
    color: #ffffff;
    border-color: #16a34a;
    box-shadow: 0 4px 12px rgba(22, 163, 74, 0.22);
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

  <!-- Tab Navigasi -->
  <ul class="nav nav-pills sekolah-tabs" id="sekolahTab" role="tablist">
    <li class="nav-item">
      <a class="nav-link {{ $activeTab === 'profil' ? 'active' : '' }}" id="tab-profil-link" data-toggle="pill" href="#tab-profil" role="tab" aria-controls="tab-profil" aria-selected="{{ $activeTab === 'profil' ? 'true' : 'false' }}">
        <i class="fas fa-school"></i> Profil &amp; Visi Misi
      </a>
    </li>
    <li class="nav-item">
      <a class="nav-link {{ $activeTab === 'struktur' ? 'active' : '' }}" id="tab-struktur-link" data-toggle="pill" href="#tab-struktur" role="tab" aria-controls="tab-struktur" aria-selected="{{ $activeTab === 'struktur' ? 'true' : 'false' }}">
        <i class="fas fa-chalkboard-teacher"></i> Struktur Sekolah
      </a>
    </li>
    <li class="nav-item">
      <a class="nav-link {{ $activeTab === 'kurikulum' ? 'active' : '' }}" id="tab-kurikulum-link" data-toggle="pill" href="#tab-kurikulum" role="tab" aria-controls="tab-kurikulum" aria-selected="{{ $activeTab === 'kurikulum' ? 'true' : 'false' }}">
        <i class="fas fa-book-open"></i> Kurikulum
      </a>
    </li>
    <li class="nav-item">
      <a class="nav-link {{ $activeTab === 'kalender' ? 'active' : '' }}" id="tab-kalender-link" data-toggle="pill" href="#tab-kalender" role="tab" aria-controls="tab-kalender" aria-selected="{{ $activeTab === 'kalender' ? 'true' : 'false' }}">
        <i class="fas fa-calendar-alt"></i> Kalender Akademik
      </a>
    </li>
  </ul>

  <div class="tab-content" id="sekolahTabContent">

    <!-- ================= TAB 1: PROFIL & VISI MISI ================= -->
    <div class="tab-pane fade {{ $activeTab === 'profil' ? 'show active' : '' }}" id="tab-profil" role="tabpanel" aria-labelledby="tab-profil-link">
      <div class="admin-card">
        <form action="{{ route('admin.sekolah.update') }}" method="POST">
          @csrf
          @method('PUT')

          <div class="form-group mb-4">
            <label style="font-weight: 700; color: #1e293b; font-size: 13.5px; margin-bottom: 6px;">
              Deskripsi Profil Sekolah <span class="text-muted font-weight-normal">(Tampil di Beranda &amp; Halaman Profil Sekolah)</span>
            </label>
            <textarea name="deskripsi_profil" class="form-control" rows="5" placeholder="Masukkan deskripsi singkat dan profil lengkap sekolah..." style="border-radius: 10px; font-size: 13.5px; line-height: 1.6;">{{ old('deskripsi_profil', $sekolah->deskripsi_profil ?? '') }}</textarea>
            <small class="text-muted">Paragraf pertama akan otomatis ditampilkan sebagai rangkuman pada banner Beranda website utama.</small>
          </div>

          <div class="row">
            <div class="col-md-6 form-group mb-4">
              <label style="font-weight: 700; color: #1e293b; font-size: 13.5px; margin-bottom: 6px;">
                Visi Sekolah <span class="text-danger">*</span>
              </label>
              <textarea name="visi" class="form-control" rows="5" required placeholder="Masukkan visi sekolah..." style="border-radius: 10px; font-size: 13.5px; line-height: 1.6;">{{ old('visi', $sekolah->visi ?? '') }}</textarea>
            </div>

            <div class="col-md-6 form-group mb-4">
              <label style="font-weight: 700; color: #1e293b; font-size: 13.5px; margin-bottom: 6px;">
                Misi Sekolah <span class="text-danger">*</span>
              </label>
              <textarea name="misi" class="form-control" rows="5" required placeholder="Masukkan poin-poin misi sekolah..." style="border-radius: 10px; font-size: 13.5px; line-height: 1.6;">{{ old('misi', $sekolah->misi ?? '') }}</textarea>
              <small class="text-muted">Gunakan baris baru atau penomoran (1, 2, 3...) untuk memisahkan setiap poin misi.</small>
            </div>
          </div>

          <div class="row">
            <div class="col-md-6 form-group mb-4">
              <label style="font-weight: 700; color: #1e293b; font-size: 13.5px; margin-bottom: 6px;">
                Kontak Telepon / Email
              </label>
              <input type="text" name="kontak" class="form-control" value="{{ old('kontak', $sekolah->kontak ?? '') }}" placeholder="Contoh: (022) 1234567 / tkharapanbunda@gmail.com" style="border-radius: 10px; font-size: 13.5px;">
            </div>

            <div class="col-md-6 form-group mb-4">
              <label style="font-weight: 700; color: #1e293b; font-size: 13.5px; margin-bottom: 6px;">
                Link Google Maps (Embed URL)
              </label>
              <input type="text" name="link_maps" class="form-control" value="{{ old('link_maps', $sekolah->link_maps ?? '') }}" placeholder="https://maps.google.com/maps?q=...&output=embed" style="border-radius: 10px; font-size: 13.5px;">
            </div>
          </div>

          <div class="d-flex justify-content-end pt-2" style="border-top: 1px solid #f1f5f9;">
            <button type="submit" class="btn-brand-primary" style="padding: 10px 24px; font-size: 13.5px;">
              <i class="fa-solid fa-save mr-1"></i> Simpan Perubahan
            </button>
          </div>
        </form>
      </div>
    </div>

    <!-- ================= TAB 2: STRUKTUR SEKOLAH ================= -->
    <div class="tab-pane fade {{ $activeTab === 'struktur' ? 'show active' : '' }}" id="tab-struktur" role="tabpanel" aria-labelledby="tab-struktur-link">
      <div class="admin-card">
        <div class="d-flex justify-content-between align-items-center flex-wrap mb-3" style="gap: 12px;">
          <div>
            <h2 class="card-title-main mb-1">Data Struktur Sekolah</h2>
            <p class="card-subtitle-small mb-0">Daftar dewan guru, kepala sekolah, dan staf pengajar di TK Harapan Bunda.</p>
          </div>
          <button type="button" class="btn-brand-primary" data-toggle="modal" data-target="#modalTambahGuru">
            <i class="fa-solid fa-plus"></i> Tambah Tenaga Pengajar
          </button>
        </div>

        <div class="table-responsive" style="margin: 0 -8px;">
          <table id="tableGuru" class="custom-table" style="width:100%">
            <thead>
              <tr>
                <th style="width: 50px; text-align: center;">No</th>
                <th style="width: 80px; text-align: center;">Foto</th>
                <th style="width: 180px;">NIP</th>
                <th>Nama Lengkap</th>
                <th>Jabatan</th>
                <th>Pendidikan</th>
                <th style="width: 130px; text-align: center;">Aksi</th>
              </tr>
            </thead>
            <tbody>
              @foreach($guruList as $index => $guru)
              <tr>
                <td class="text-muted" style="text-align: center;">{{ $index + 1 }}</td>
                <td style="text-align: center;">
                  @if($guru->foto)
                    <img src="{{ asset($guru->foto) }}" alt="{{ $guru->nama }}" style="width: 42px; height: 42px; border-radius: 50%; object-fit: cover; border: 2px solid #e2e8f0;">
                  @else
                    <div style="width: 42px; height: 42px; border-radius: 50%; background: #e2e8f0; display: inline-flex; align-items: center; justify-content: center; color: #64748b;">
                      <i class="fa-solid fa-user"></i>
                    </div>
                  @endif
                </td>
                <td>
                  <span style="font-weight: 600; color: #334155; font-size: 13px;">{{ $guru->nip }}</span>
                </td>
                <td>
                  <div style="font-weight: 700; color: #1e293b; font-size: 13.5px;">{{ $guru->nama }}</div>
                </td>
                <td style="font-weight: 600; color: #334155;">{{ $guru->jabatan }}</td>
                <td class="text-muted">{{ $guru->pendidikan ?? '-' }}</td>
                <td style="text-align: center;">
                  <div class="d-flex justify-content-center" style="gap: 6px;">
                    <button type="button" class="btn btn-sm btn-outline-primary btn-edit-guru"
                      title="Ubah Data"
                      style="border-radius: 8px; padding: 4px 10px; font-size: 12px; font-weight: 600;"
                      data-nip="{{ $guru->nip }}"
                      data-nama="{{ $guru->nama }}"
                      data-jabatan="{{ $guru->jabatan }}"
                      data-pendidikan="{{ $guru->pendidikan }}"
                      data-toggle="modal"
                      data-target="#modalEditGuru">
                      Edit
                    </button>

                    <form action="{{ route('admin.guru.destroy', $guru->nip) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data pengajar {{ $guru->nama }}?');" style="display: inline;">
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
    </div>

    <!-- ================= TAB 3: KURIKULUM ================= -->
    <div class="tab-pane fade {{ $activeTab === 'kurikulum' ? 'show active' : '' }}" id="tab-kurikulum" role="tabpanel" aria-labelledby="tab-kurikulum-link">
      <div class="admin-card">
        <div class="d-flex justify-content-between align-items-center flex-wrap mb-3" style="gap: 12px;">
          <div>
            <h2 class="card-title-main mb-1">Kurikulum Pembelajaran</h2>
            <p class="card-subtitle-small mb-0">Kelola pilar nilai pembelajaran, karakter unggulan, dan kurikulum merdeka PAUD.</p>
          </div>
          <button type="button" class="btn-brand-primary" data-toggle="modal" data-target="#modalTambahKurikulum">
            <i class="fa-solid fa-plus"></i> Tambah Kurikulum
          </button>
        </div>

        <div class="table-responsive" style="margin: 0 -8px;">
          <table id="tableKurikulum" class="custom-table" style="width:100%">
            <thead>
              <tr>
                <th style="width: 50px; text-align: center;">No</th>
                <th style="width: 195px;">Kategori</th>
                <th style="width: 210px;">Judul / Poin</th>
                <th>Deskripsi Pembelajaran</th>
                <th style="width: 120px; text-align: center;">Aksi</th>
              </tr>
            </thead>
            <tbody>
              @foreach($kurikulumList as $index => $item)
              @php
                $katBadgeClass = 'badge-green';
                if ($item->kategori === 'Aspek Perkembangan') $katBadgeClass = 'badge-blue';
                elseif ($item->kategori === 'Kegiatan Intrakurikuler') $katBadgeClass = 'badge-yellow';
              @endphp
              <tr>
                <td class="text-muted" style="text-align: center;">{{ $index + 1 }}</td>
                <td><span class="badge-pill {{ $katBadgeClass }}">{{ $item->kategori }}</span></td>
                <td>
                  <div style="font-weight: 700; color: #1e293b; font-size: 13.5px;">{{ $item->judul }}</div>
                </td>
                <td class="text-muted" style="line-height: 1.5;">{{ $item->deskripsi }}</td>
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

                    <form action="{{ route('admin.kurikulum.destroy', $item->id_kurikulum) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus kurikulum {{ $item->judul }}?');" style="display: inline;">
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
    </div>

    <!-- ================= TAB 4: KALENDER AKADEMIK ================= -->
    <div class="tab-pane fade {{ $activeTab === 'kalender' ? 'show active' : '' }}" id="tab-kalender" role="tabpanel" aria-labelledby="tab-kalender-link">
      <div class="admin-card">
        <div class="d-flex justify-content-between align-items-center flex-wrap mb-3" style="gap: 12px;">
          <div>
            <h2 class="card-title-main mb-1">Kalender Akademik</h2>
            <p class="card-subtitle-small mb-0">Agenda kegiatan belajar mengajar, peringatan hari besar, dan jadwal evaluasi semester.</p>
          </div>
          <button type="button" class="btn-brand-primary" data-toggle="modal" data-target="#modalTambahKalender">
            <i class="fa-solid fa-plus"></i> Tambah Agenda
          </button>
        </div>

        <div class="table-responsive" style="margin: 0 -8px;">
          <table id="tableKalender" class="custom-table" style="width:100%">
            <thead>
              <tr>
                <th style="width: 50px; text-align: center;">No</th>
                <th style="width: 170px;">Tanggal / Periode</th>
                <th>Nama Kegiatan</th>
                <th style="width: 120px;">Tahun Ajaran</th>
                <th>Semester</th>
                <th>Keterangan</th>
                <th style="width: 120px; text-align: center;">Aksi</th>
              </tr>
            </thead>
            <tbody>
              @foreach($kalenderList as $index => $item)
              <tr>
                <td class="text-muted" style="text-align: center;">{{ $index + 1 }}</td>
                <td style="font-weight: 600; color: #1e293b;">
                  @if($item->tanggal_mulai == $item->tanggal_selesai)
                    {{ \Carbon\Carbon::parse($item->tanggal_mulai)->translatedFormat('d F Y') }}
                  @else
                    {{ \Carbon\Carbon::parse($item->tanggal_mulai)->translatedFormat('d M') }} – {{ \Carbon\Carbon::parse($item->tanggal_selesai)->translatedFormat('d M Y') }}
                  @endif
                </td>
                <td style="font-weight: 700; color: #1e293b;">{{ $item->judul_kegiatan }}</td>
                <td><span class="badge-pill badge-blue">{{ $item->tahun_ajaran }}</span></td>
                <td style="text-align: center;"><span class="badge-pill badge-green">{{ $item->semester ?? '-' }}</span></td>
                <td class="text-muted">{{ $item->keterangan ?? '-' }}</td>
                <td style="text-align: center;">
                  <div class="d-flex justify-content-center" style="gap: 6px;">
                    <button type="button" class="btn btn-sm btn-outline-primary btn-edit-kalender"
                      title="Ubah Agenda"
                      style="border-radius: 8px; padding: 4px 10px; font-size: 12px; font-weight: 600;"
                      data-id="{{ $item->id_kalender }}"
                      data-judul="{{ $item->judul_kegiatan }}"
                      data-tahun="{{ $item->tahun_ajaran }}"
                      data-semester="{{ $item->semester }}"
                      data-mulai="{{ \Carbon\Carbon::parse($item->tanggal_mulai)->format('Y-m-d') }}"
                      data-selesai="{{ \Carbon\Carbon::parse($item->tanggal_selesai)->format('Y-m-d') }}"
                      data-keterangan="{{ $item->keterangan }}"
                      data-toggle="modal"
                      data-target="#modalEditKalender">
                      Edit
                    </button>

                    <form action="{{ route('admin.kalender.destroy', $item->id_kalender) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus agenda {{ $item->judul_kegiatan }}?');" style="display: inline;">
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
  <div class="modal fade" id="modalTambahGuru" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
      <div class="modal-content" style="border-radius: 16px; border: none; box-shadow: 0 10px 30px rgba(0,0,0,0.1);">
        <form action="{{ route('admin.guru.store') }}" method="POST" enctype="multipart/form-data">
          @csrf
          <div class="modal-header" style="border-bottom: 1px solid #f1f5f9; padding: 18px 24px;">
            <h5 class="modal-title" style="font-weight: 700; color: #1e293b;">
              <i class="fa-solid fa-user-plus text-success mr-2"></i> Tambah Tenaga Pengajar
            </h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="background: none; border: none; font-size: 20px;">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body" style="padding: 20px 24px;">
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
              <i class="fa-solid fa-pencil text-primary mr-2"></i> Ubah Data Tenaga Pengajar
            </h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="background: none; border: none; font-size: 20px;">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body" style="padding: 20px 24px;">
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
              <i class="fa-solid fa-book text-success mr-2"></i> Tambah Pilar Kurikulum
            </h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="background: none; border: none; font-size: 20px;">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body" style="padding: 20px 24px;">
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
              <i class="fa-solid fa-pencil text-primary mr-2"></i> Ubah Pilar Kurikulum
            </h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="background: none; border: none; font-size: 20px;">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body" style="padding: 20px 24px;">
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
              <i class="fa-solid fa-calendar-plus text-success mr-2"></i> Tambah Agenda Kalender
            </h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="background: none; border: none; font-size: 20px;">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body" style="padding: 20px 24px;">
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
            <div class="row">
              <div class="col-md-6 form-group mb-3">
                <label style="font-weight: 600; color: #475569; font-size: 13px;">Tanggal Mulai <span class="text-danger">*</span></label>
                <input type="date" name="tanggal_mulai" class="form-control" required style="border-radius: 8px;">
              </div>
              <div class="col-md-6 form-group mb-3">
                <label style="font-weight: 600; color: #475569; font-size: 13px;">Tanggal Selesai <span class="text-danger">*</span></label>
                <input type="date" name="tanggal_selesai" class="form-control" required style="border-radius: 8px;">
              </div>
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
              <i class="fa-solid fa-pencil text-primary mr-2"></i> Ubah Agenda Kalender
            </h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="background: none; border: none; font-size: 20px;">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body" style="padding: 20px 24px;">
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
            <div class="row">
              <div class="col-md-6 form-group mb-3">
                <label style="font-weight: 600; color: #475569; font-size: 13px;">Tanggal Mulai <span class="text-danger">*</span></label>
                <input type="date" id="edit_kalender_mulai" name="tanggal_mulai" class="form-control" required style="border-radius: 8px;">
              </div>
              <div class="col-md-6 form-group mb-3">
                <label style="font-weight: 600; color: #475569; font-size: 13px;">Tanggal Selesai <span class="text-danger">*</span></label>
                <input type="date" id="edit_kalender_selesai" name="tanggal_selesai" class="form-control" required style="border-radius: 8px;">
              </div>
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
      columnDefs: [{ orderable: false, targets: [1, 6] }],
      pageLength: 10,
      order: [[0, 'asc']]
    });

    $('#tableKurikulum').DataTable({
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
      columnDefs: [{ orderable: false, targets: [0, 4] }],
      pageLength: 10,
      order: [[1, 'asc']]
    });

    $('#tableKalender').DataTable({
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
      order: [[1, 'asc']]
    });

    $('a[data-toggle="pill"]').on('shown.bs.tab', function() {
      $.fn.dataTable.tables({ visible: true, api: true }).columns.adjust();
    });

    $(document).on('click', '.btn-edit-guru', function() {
      const nip = $(this).data('nip');
      $('#edit_nip').val(nip);
      $('#edit_nama').val($(this).data('nama'));
      $('#edit_jabatan').val($(this).data('jabatan'));
      $('#edit_pendidikan').val($(this).data('pendidikan'));
      $('#formEditGuru').attr('action', "{{ url('/admin/guru') }}/" + encodeURIComponent(nip));
    });

    $(document).on('click', '.btn-edit-kurikulum', function() {
      const id = $(this).data('id');
      const rawKat = String($(this).data('kategori') || '');
      const validKat = ['Nilai CERDAS', 'Aspek Perkembangan', 'Kegiatan Intrakurikuler', 'Kegiatan Ekstrakurikuler'];
      $('#edit_kuri_kategori').val(validKat.includes(rawKat) ? rawKat : 'Nilai CERDAS');
      $('#edit_kuri_judul').val($(this).data('judul'));
      $('#edit_kuri_deskripsi').val($(this).data('deskripsi'));
      $('#formEditKurikulum').attr('action', "{{ url('/admin/kurikulum') }}/" + id);
    });

    $(document).on('click', '.btn-edit-kalender', function() {
      const id = $(this).data('id');
      $('#edit_kalender_judul').val($(this).data('judul'));
      $('#edit_kalender_tahun').val($(this).data('tahun'));
      $('#edit_kalender_semester').val(String($(this).data('semester') || '1'));
      $('#edit_kalender_mulai').val($(this).data('mulai'));
      $('#edit_kalender_selesai').val($(this).data('selesai'));
      $('#edit_kalender_keterangan').val($(this).data('keterangan'));
      $('#formEditKalender').attr('action', "{{ url('/admin/kalender') }}/" + id);
    });
  });
</script>
@endsection
