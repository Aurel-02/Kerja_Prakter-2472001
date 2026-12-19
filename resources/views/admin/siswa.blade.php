@extends('layouts.admin')

@section('title', 'Data Siswa - Admin TK Harapan Bunda')

@section('styles')
<style>
  .siswa-filter-wrap {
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

  <div class="d-flex justify-content-between align-items-center flex-wrap" style="margin-bottom: 22px; gap: 12px;">
    <div>
      <h1 class="page-header-title">Data Siswa-Siswi</h1>
      <p class="page-header-sub mb-0">Daftar seluruh peserta didik aktif di TK Harapan Bunda.</p>
    </div>
    <button type="button" class="btn-brand-primary" data-toggle="modal" data-target="#modalTambahSiswa">
      <i class="fa-solid fa-plus"></i> Tambah Siswa
    </button>
  </div>

  <div class="admin-card">
    <div id="siswaTahunAjaranFilterWrap" class="siswa-filter-wrap">
      <span>Tahun Ajaran:</span>
      <select id="filterSiswaTahunAjaran" class="dt-input">
        <option value="all">Semua</option>
        @foreach($tahunAjaranOptions ?? [] as $ta)
          <option value="{{ $ta }}">{{ $ta }}</option>
        @endforeach
      </select>
    </div>

    <div class="table-responsive" style="margin: 0 -8px;">
      <table id="tableSiswa" class="custom-table" style="width:100%">
        <thead>
          <tr>
            <th style="width: 50px; text-align: center;">No</th>
            <th>Nama Siswa</th>
            <th style="width: 110px;">NIS</th>
            <th style="width: 120px;">Tahun Ajaran</th>
            <th>Kode QR Siswa</th>
            <th>Jenis Kelamin</th>
            <th>Orang Tua / Wali</th>
            <th>Status</th>
            <th style="width: 110px; text-align: center;">Aksi</th>
          </tr>
        </thead>
        <tbody>
          @forelse($siswaList as $index => $s)
          <tr data-tahun-ajaran="{{ trim((string) ($s->tahun_ajaran ?: '2026/2027')) }}">
            <td class="text-muted" style="text-align: center;">{{ $index + 1 }}</td>
            <td>
              <div style="color: #334155; font-size: 13px;">{{ $s->nama }}</div>
            </td>
            <td>
              <span style="color: #334155; font-size: 13px;">
                {{ $s->nis }}
              </span>
            </td>
            <td>
              <span style="font-size: 13px; color: #334155;">
                {{ $s->tahun_ajaran ?? '2026/2027' }}
              </span>
            </td>
            <td>
              @if($s->qr_code_siswa)
                <button type="button" class="btn btn-sm btn-link p-0 btn-view-qr"
                  onclick="openQrModalSiswa('{{ addslashes($s->nama) }}', '{{ addslashes($s->nis) }}', '{{ addslashes($s->qr_code_siswa) }}', '{{ addslashes($s->orangTua ? $s->orangTua->nama : '-') }}')"
                  data-nama="{{ $s->nama }}"
                  data-nis="{{ $s->nis }}"
                  data-qr="{{ $s->qr_code_siswa }}"
                  data-ortu="{{ $s->orangTua ? $s->orangTua->nama : '-' }}"
                  style="font-size: 12.5px; color: #16a34a; font-weight: 700; text-decoration: none; display: inline-flex; align-items: center; gap: 5px; cursor: pointer;">
                  <i class="fa-solid fa-qrcode"></i> Lihat Kode QR
                </button>
              @else
                <span class="text-muted" style="font-size: 12px;">-</span>
              @endif
            </td>
            <td>
              <span style="font-size: 13px; color: #334155;">{{ $s->jenis_kelamin ?? '-' }}</span>
            </td>
            <td>
              @if($s->orangTua)
                <div style="color: #334155; font-size: 13px;">{{ $s->orangTua->nama }}</div>
              @else
                <span class="text-muted" style="font-size: 12px;">Belum dihubungkan</span>
              @endif
            </td>
            <td>
              <span class="badge-pill badge-green">{{ ucfirst($s->status ?? 'Aktif') }}</span>
            </td>
            <td style="text-align: center;">
              <div class="d-flex justify-content-center" style="gap: 6px;">
                <!-- Tombol Edit -->
                <button type="button" class="btn btn-sm btn-outline-primary btn-edit-siswa"
                  title="Ubah Data"
                  style="border-radius: 8px; padding: 4px 10px; font-size: 12px; font-weight: 600;"
                  data-id="{{ $s->id_siswa }}"
                  data-nama="{{ $s->nama }}"
                  data-nis="{{ $s->nis }}"
                  data-jk="{{ $s->jenis_kelamin }}"
                  data-ta="{{ $s->tahun_ajaran }}"
                  data-qr="{{ $s->qr_code_siswa }}"
                  data-nama-ortu="{{ $s->orangTua ? $s->orangTua->nama : '' }}"
                  data-telp-ortu="{{ $s->orangTua ? $s->orangTua->no_telp : '' }}"
                  data-qr-ortu="{{ $s->orangTua ? $s->orangTua->qr_code_penjemput : '' }}"
                  data-toggle="modal"
                  data-target="#modalEditSiswa">
                  Edit
                </button>

                <!-- Tombol Hapus -->
                <form action="{{ route('admin.siswa.destroy', $s->id_siswa) }}" method="POST"
                  data-confirm="Apakah Anda yakin ingin menghapus data siswa {{ $s->nama }}?"
                  style="display: inline;">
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
          @empty
          <tr>
            <td colspan="9" class="text-center py-4 text-muted">
              Belum ada data siswa terdaftar. Silakan klik tombol "Tambah Siswa".
            </td>
          </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    <div class="d-flex justify-content-end mt-3 pt-3" style="border-top: 1px solid #f1f5f9;">
      <div class="dropup">
        <button class="btn btn-success dropdown-toggle font-weight-bold" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="border-radius: 10px; font-size: 13px; padding: 8px 16px;">
          Export
        </button>
        <div class="dropdown-menu dropdown-menu-right shadow-sm" style="border-radius: 10px;">
          <a class="dropdown-item btn-export-excel" href="#">Export Excel (.xlsx)</a>
          <a class="dropdown-item btn-export-pdf" href="#">Export PDF (.pdf)</a>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal Tambah Siswa & Data Orang Tua Langsung -->
  <div class="modal fade" id="modalTambahSiswa" tabindex="-1" role="dialog" aria-labelledby="modalTambahSiswaLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
      <div class="modal-content" style="border-radius: 16px; border: none; box-shadow: 0 10px 30px rgba(0,0,0,0.1);">
        <form id="formTambahSiswa" action="{{ route('admin.siswa.store') }}" method="POST">
          @csrf
          <div class="modal-header" style="border-bottom: 1px solid #f1f5f9; padding: 18px 24px;">
            <h5 class="modal-title" id="modalTambahSiswaLabel" style="font-weight: 700; color: #1e293b;">
              Tambah Siswa &amp; Data Orang Tua
            </h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="background: none; border: none; font-size: 20px;">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body" style="padding: 20px 24px;">

            <!-- Bagian 1: Data Siswa -->
            <div>
              <div style="font-size: 13.5px; font-weight: 700; color: #1e293b; margin-bottom: 12px;">
                Data Siswa
              </div>

              <div class="form-group mb-3">
                <label style="font-weight: 600; color: #475569; font-size: 13px;">Nama Lengkap Siswa <span class="text-danger">*</span></label>
                <input type="text" name="nama" class="form-control" placeholder="Contoh: Aisyah Putri Ramadhani" required style="border-radius: 8px;">
              </div>

              <div class="row">
                <div class="col-md-6 form-group mb-2">
                  <label style="font-weight: 600; color: #475569; font-size: 13px;">Jenis Kelamin <span class="text-danger">*</span></label>
                  <select name="jenis_kelamin" class="form-control" required style="border-radius: 8px;">
                    <option value="Laki-laki">Laki-laki</option>
                    <option value="Perempuan">Perempuan</option>
                  </select>
                </div>
                <div class="col-md-6 form-group mb-2">
                  <label style="font-weight: 600; color: #475569; font-size: 13px;">Tahun Ajaran</label>
                  <input type="text" name="tahun_ajaran" class="form-control" value="2026/2027" style="border-radius: 8px;">
                </div>
              </div>

              <small class="form-text text-muted" style="font-size: 12.5px;">
                NIS dan QR Code siswa akan dibuat otomatis oleh sistem.
              </small>
            </div>

            <hr style="border: 0; border-top: 1px solid #f1f5f9; margin: 18px 0;">

            <!-- Bagian 2: Data Orang Tua / Wali -->
            <div>
              <div style="font-size: 13.5px; font-weight: 700; color: #1e293b; margin-bottom: 12px;">
                Data Orang Tua / Wali
              </div>

              @if(isset($orangTuaList) && $orangTuaList->count() > 0)
                <div class="d-flex flex-wrap mb-3" style="gap: 16px;">
                  <div class="custom-control custom-radio">
                    <input type="radio" id="ortuModeBaru" name="ortu_mode" value="baru" class="custom-control-input" checked>
                    <label class="custom-control-label" for="ortuModeBaru" style="font-size: 13px; font-weight: 600; color: #334155; cursor: pointer;">
                      Orang Tua / Wali Baru
                    </label>
                  </div>
                  <div class="custom-control custom-radio">
                    <input type="radio" id="ortuModeExisting" name="ortu_mode" value="existing" class="custom-control-input">
                    <label class="custom-control-label" for="ortuModeExisting" style="font-size: 13px; font-weight: 600; color: #334155; cursor: pointer;">
                      Pilih Orang Tua Terdaftar
                    </label>
                  </div>
                </div>
              @else
                <input type="hidden" name="ortu_mode" value="baru">
              @endif

              <!-- Form Orang Tua Baru -->
              <div id="sectionOrtuBaru">
                <div class="row">
                  <div class="col-md-6 form-group mb-2">
                    <label style="font-weight: 600; color: #475569; font-size: 13px;">Nama Orang Tua / Wali <span class="text-danger">*</span></label>
                    <input type="text" id="inputNamaOrtuBaru" name="nama_ortu" class="form-control" placeholder="Contoh: Hendra Kusuma" required style="border-radius: 8px;">
                  </div>
                  <div class="col-md-6 form-group mb-2">
                    <label style="font-weight: 600; color: #475569; font-size: 13px;">Nomor Telepon / WhatsApp <span class="text-danger">*</span></label>
                    <input type="text" id="inputTelpOrtuBaru" name="no_telp_ortu" class="form-control" placeholder="Contoh: 081234567890" required style="border-radius: 8px;">
                  </div>
                </div>
                <small class="form-text text-muted" style="font-size: 12.5px;">
                  QR Code orang tua akan dibuat otomatis oleh sistem.
                </small>
              </div>

              <!-- Pilih Orang Tua Sudah Terdaftar (1 QR untuk 2+ Anak) -->
              @if(isset($orangTuaList) && $orangTuaList->count() > 0)
                <div id="sectionOrtuExisting" style="display: none;">
                  <div class="form-group mb-0">
                    <label style="font-weight: 600; color: #475569; font-size: 13px;">Pilih Orang Tua / Wali Terdaftar <span class="text-danger">*</span></label>
                    <input type="hidden" id="selectOrtuExisting" name="id_ortu_wali" value="">
                    <div class="position-relative" id="ortuSearchWrapper">
                      <input type="text" id="searchOrtuExisting" class="form-control" autocomplete="off"
                        placeholder="Cari nama atau nomor telepon orang tua..."
                        style="border-radius: 8px;">
                      <div id="ortuSearchDropdown" class="shadow-sm"
                        style="display: none; position: absolute; left: 0; right: 0; top: 100%; z-index: 1060; background: #ffffff; border: 1px solid #cbd5e1; border-radius: 8px; margin-top: 4px; max-height: 190px; overflow-y: auto;">
                        @foreach($orangTuaList as $ortuOpt)
                          <button type="button" class="dropdown-item ortu-search-option d-flex justify-content-between align-items-center py-2 px-3"
                            data-id="{{ $ortuOpt->id_ortu_wali }}"
                            data-label="{{ $ortuOpt->nama }} ({{ $ortuOpt->no_telp }})"
                            data-search="{{ strtolower($ortuOpt->nama . ' ' . $ortuOpt->no_telp) }}"
                            style="font-size: 13px; border-bottom: 1px solid #f8fafc; white-space: normal; text-align: left;">
                            <span style="color: #1e293b;">{{ $ortuOpt->nama }}</span>
                            <span style="color: #64748b; font-size: 12px;">{{ $ortuOpt->no_telp }}</span>
                          </button>
                        @endforeach
                        <div id="ortuSearchEmpty" class="px-3 py-2 text-muted text-center" style="display: none; font-size: 12.5px;">
                          Nama orang tua tidak ditemukan.
                        </div>
                      </div>
                    </div>
                    <small id="ortuExistingError" class="text-danger mt-1" style="display: none;">Silakan pilih orang tua / wali terlebih dahulu.</small>
                    <small class="form-text text-muted mt-2" style="font-size: 12.5px;">
                      Siswa akan menggunakan 1 QR Code penjemput yang sama dengan siswa lainnya.
                    </small>
                  </div>
                </div>
              @endif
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

  <!-- Modal Edit Siswa & Data Orang Tua -->
  <div class="modal fade" id="modalEditSiswa" tabindex="-1" role="dialog" aria-labelledby="modalEditSiswaLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
      <div class="modal-content" style="border-radius: 16px; border: none; box-shadow: 0 10px 30px rgba(0,0,0,0.1);">
        <form id="formEditSiswa" action="" method="POST">
          @csrf
          @method('PUT')
          <div class="modal-header" style="border-bottom: 1px solid #f1f5f9; padding: 18px 24px;">
            <h5 class="modal-title" id="modalEditSiswaLabel" style="font-weight: 700; color: #1e293b;">
              Ubah Data Siswa &amp; Orang Tua
            </h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="background: none; border: none; font-size: 20px;">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body" style="padding: 20px 24px;">

            <!-- Bagian 1: Data Siswa -->
            <div style="margin-bottom: 6px;">
              <div style="font-size: 13.5px; font-weight: 700; color: #1e293b; margin-bottom: 12px;">
                Data Siswa
              </div>

              <div class="form-group mb-3">
                <label style="font-weight: 600; color: #475569; font-size: 13px;">Nama Lengkap Siswa <span class="text-danger">*</span></label>
                <input type="text" id="edit_siswa_nama" name="nama" class="form-control" required style="border-radius: 8px;">
              </div>

              <div class="row">
                <div class="col-md-4 form-group mb-3">
                  <label style="font-weight: 600; color: #475569; font-size: 13px;">NIS <span class="text-danger">*</span></label>
                  <input type="text" id="edit_siswa_nis" name="nis" class="form-control" required style="border-radius: 8px;">
                </div>
                <div class="col-md-4 form-group mb-3">
                  <label style="font-weight: 600; color: #475569; font-size: 13px;">Jenis Kelamin <span class="text-danger">*</span></label>
                  <select id="edit_siswa_jk" name="jenis_kelamin" class="form-control" required style="border-radius: 8px;">
                    <option value="Laki-laki">Laki-laki</option>
                    <option value="Perempuan">Perempuan</option>
                  </select>
                </div>
                <div class="col-md-4 form-group mb-3">
                  <label style="font-weight: 600; color: #475569; font-size: 13px;">Tahun Ajaran</label>
                  <input type="text" id="edit_siswa_ta" name="tahun_ajaran" class="form-control" style="border-radius: 8px;">
                </div>
              </div>

              <div class="form-group mb-0">
                <label style="font-weight: 600; color: #475569; font-size: 13px;">Kode QR Siswa <span class="text-danger">*</span></label>
                <input type="text" id="edit_siswa_qr" name="qr_code_siswa" class="form-control" required style="border-radius: 8px; font-family: monospace;">
              </div>
            </div>

            <hr style="border: 0; border-top: 1px solid #f1f5f9; margin: 18px 0;">

            <!-- Bagian 2: Data Orang Tua / Wali Langsung -->
            <div>
              <div style="font-size: 13.5px; font-weight: 700; color: #1e293b; margin-bottom: 12px;">
                Data Orang Tua / Wali (Penjemput)
              </div>

              <div class="row">
                <div class="col-md-6 form-group mb-3">
                  <label style="font-weight: 600; color: #475569; font-size: 13px;">Nama Orang Tua / Wali <span class="text-danger">*</span></label>
                  <input type="text" id="edit_siswa_nama_ortu" name="nama_ortu" class="form-control" required style="border-radius: 8px;">
                </div>
                <div class="col-md-6 form-group mb-3">
                  <label style="font-weight: 600; color: #475569; font-size: 13px;">Nomor Telepon / WhatsApp <span class="text-danger">*</span></label>
                  <input type="text" id="edit_siswa_telp_ortu" name="no_telp_ortu" class="form-control" required style="border-radius: 8px;">
                </div>
              </div>

              <div class="form-group mb-0">
                <label style="font-weight: 600; color: #475569; font-size: 13px;">Kode QR Orang Tua / Penjemput <span class="text-danger">*</span></label>
                <input type="text" id="edit_siswa_qr_penjemput" name="qr_code_penjemput" class="form-control" required style="border-radius: 8px; font-family: monospace;">
              </div>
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

  <!-- ============ Modal Lihat & Cetak QR Code Siswa ============ -->
  <div class="modal fade" id="modalQrCode" tabindex="-1" role="dialog" aria-labelledby="modalQrCodeLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document" style="max-width: 400px;">
      <div class="modal-content" style="border-radius: 16px; border: none; box-shadow: 0 15px 35px rgba(0,0,0,0.2); overflow: hidden;">
        
        <div class="modal-header" style="background: #16a34a; color: #ffffff; padding: 16px 20px; border: none;">
          <h5 class="modal-title" id="modalQrCodeLabel" style="font-weight: 800; font-size: 15.5px; margin: 0; color: #ffffff;">
            Kartu Identitas Siswa
          </h5>
          <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close" style="opacity: 0.9; outline: none; background: none; border: none; font-size: 20px;">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>

        <div class="modal-body text-center" style="padding: 22px 20px;">
          <!-- Printable Card Container -->
          <div id="printableQrCard" style="background: #ffffff; border: 2px dashed #86efac; border-radius: 12px; padding: 18px 14px;">
            <div id="modalQrNamaHeader" style="font-size: 16px; font-weight: 800; color: #0f172a; margin-bottom: 12px;">
              Murid
            </div>

            <!-- Gambar Target untuk QR Code -->
            <div style="display: flex; justify-content: center; align-items: center; margin: 0 auto 12px auto; min-height: 200px;">
              <img id="modalQrImage" src="" alt="QR Code Siswa" style="width: 200px; height: 200px; object-fit: contain; border-radius: 8px; border: 1px solid #e2e8f0; padding: 6px; background: #ffffff; box-shadow: 0 2px 6px rgba(0,0,0,0.06); display: block;">
            </div>

            <!-- String QR Code -->
            <div id="modalQrCodeText" style="font-family: monospace; font-size: 13.5px; font-weight: 800; color: #0f172a; background: #f1f5f9; padding: 4px 12px; border-radius: 6px; display: inline-block; letter-spacing: 0.5px;"></div>
          </div>
        </div>

        <div class="modal-footer" style="background: #f8fafc; border-top: 1px solid #f1f5f9; padding: 12px 18px; display: flex; gap: 8px; justify-content: flex-end;">
          <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal" style="border-radius: 8px; font-weight: 600; font-size: 12px;">Tutup</button>
          <a id="btnDownloadQr" href="#" download="QR_Siswa.png" class="btn btn-success btn-sm font-weight-bold" style="border-radius: 8px; font-size: 12px; background: #16a34a; display: inline-flex; align-items: center; gap: 6px;">
            <i class="fa-solid fa-download"></i> Unduh Gambar
          </a>
        </div>

      </div>
    </div>
  </div>

@endsection

@section('scripts')
<!-- Library QR Code Generator (Lokal) -->
<script src="{{ asset('assets/js/qrcode.min.js') }}"></script>
<script src="{{ asset('js/qr-card.js') }}?v=4"></script>

<script>
  // Fungsi Buka Modal & Generate Gambar QR Siswa
  function openQrModalSiswa(nama, nis, qr, ortu) {
    $('#modalQrNamaHeader').text(nama || 'Murid');
    $('#modalQrCodeText').text(qr || '-');

    let imgUrl = '';

    // 1. Prioritas Utama: Generate gambar Base64 via qrcode.min.js (Offline)
    if (typeof qrcode !== 'undefined' && qr) {
      try {
        const qrObj = qrcode(0, 'H');
        qrObj.addData(String(qr));
        qrObj.make();
        imgUrl = qrObj.createDataURL(8, 2);
      } catch (err) {
        console.warn('QR generator lokal error:', err);
      }
    }

    // 2. Fallback jika library belum siap (Online Generator API)
    if (!imgUrl && qr) {
      imgUrl = 'https://api.qrserver.com/v1/create-qr-code/?size=250x250&data=' + encodeURIComponent(qr);
    }

    // Pasang ke tag <img>
    const qrImg = document.getElementById('modalQrImage');
    if (qrImg) {
      qrImg.onerror = function() {
        this.src = 'https://api.qrserver.com/v1/create-qr-code/?size=250x250&data=' + encodeURIComponent(qr);
      };
      qrImg.src = imgUrl;
    }

    // Atur tombol download dengan label identitas siswa
    const downloadBtn = document.getElementById('btnDownloadQr');
    if (downloadBtn) {
      downloadBtn.href = imgUrl;
      downloadBtn.download = 'QR-Siswa-' + String(nama || 'Siswa').replace(/[^a-zA-Z0-9]/g, '_') + '.png';
      if (typeof window.buildQrCardDataUrl === 'function') {
        window.buildQrCardDataUrl({
          qrImgSrc: imgUrl,
          ownerName: nama || 'Siswa',
          subText: '',
          qrCodeText: qr || '-'
        }).then(function(cardUrl) {
          if (cardUrl) downloadBtn.href = cardUrl;
        });
      }
    }

    // Buka modal secara langsung
    $('#modalQrCode').modal('show');
  }

  $(document).ready(function() {
    let activeTahunAjaran = 'all';
    $.fn.dataTable.ext.search.push(function(settings, data, dataIndex) {
      if (!settings || !settings.nTable || settings.nTable.id !== 'tableSiswa') return true;
      if (activeTahunAjaran === 'all') return true;
      const tr = new $.fn.dataTable.Api(settings).row(dataIndex).node();
      return tr && String(tr.getAttribute('data-tahun-ajaran') || '') === activeTahunAjaran;
    });

    const table = $('#tableSiswa').DataTable({
      language: {
        search: 'Cari:',
        lengthMenu: 'Tampilkan _MENU_ data',
        info: 'Menampilkan _START_–_END_ dari _TOTAL_ data',
        infoEmpty: 'Tidak ada data',
        infoFiltered: '(difilter dari _MAX_ total data)',
        paginate: { first: '«', last: '»', next: '›', previous: '‹' },
        zeroRecords: 'Tidak ada siswa yang cocok',
        emptyTable: 'Belum ada data siswa.'
      },
      columnDefs: [
        { orderable: false, targets: [0, 4, 8] }
      ],
      pageLength: 10,
      order: [[1, 'asc']],
      initComplete: function() {
        const $searchWrap = $('#tableSiswa_wrapper').find('.dt-search, .dataTables_filter').first();
        if ($searchWrap.length) {
          $searchWrap.css({ display: 'inline-flex', alignItems: 'center', flexWrap: 'wrap', gap: '12px' });
          $('#siswaTahunAjaranFilterWrap').prependTo($searchWrap);
        }
      }
    });

    function renumberVisibleSiswa() {
      table.rows({ search: 'applied', order: 'applied' }).nodes().toArray().forEach(function(tr, idx) {
        const firstTd = tr.querySelector('td');
        if (firstTd) firstTd.textContent = idx + 1;
      });
    }

    table.on('order.dt search.dt draw.dt', renumberVisibleSiswa);
    renumberVisibleSiswa();

    $('#filterSiswaTahunAjaran').on('change', function() {
      activeTahunAjaran = $(this).val() || 'all';
      table.draw();
    });

    $('#modalTambahSiswa').on('show.bs.modal', function() {
      if (activeTahunAjaran && activeTahunAjaran !== 'all') {
        $(this).find('input[name="tahun_ajaran"]').val(activeTahunAjaran);
      }
    });

    if (typeof window.attachDtExport === 'function') {
      window.attachDtExport(table, {
        getTitle: function() {
          return activeTahunAjaran !== 'all'
            ? 'Data Siswa-Siswi TK Harapan Bunda (Tahun Ajaran ' + activeTahunAjaran + ')'
            : 'Data Siswa-Siswi TK Harapan Bunda';
        },
        getFilename: function() {
          return activeTahunAjaran !== 'all'
            ? 'Data_Siswa_TK_Harapan_Bunda_' + activeTahunAjaran.replace(/[^a-zA-Z0-9]/g, '-')
            : 'Data_Siswa_TK_Harapan_Bunda';
        },
        columns: [0, 1, 2, 3, 5, 6, 7],
        orientation: 'landscape'
      });
    }

    // Delegasi klik tombol Lihat QR Siswa
    $(document).on('click', '.btn-view-qr', function(e) {
      e.preventDefault();
      const nama = $(this).data('nama');
      const nis  = $(this).data('nis');
      const qr   = $(this).data('qr');
      const ortu = $(this).data('ortu');
      openQrModalSiswa(nama, nis, qr, ortu);
    });

    // Handle unduh jika gambar dari URL eksternal
    $(document).on('click', '#btnDownloadQr', function(e) {
      const href = $(this).attr('href');
      const filename = $(this).attr('download') || 'QR_Code.png';
      if (href && href.startsWith('http')) {
        e.preventDefault();
        fetch(href)
          .then(res => res.blob())
          .then(blob => {
            const blobUrl = window.URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = blobUrl;
            a.download = filename;
            document.body.appendChild(a);
            a.click();
            a.remove();
            window.URL.revokeObjectURL(blobUrl);
          })
          .catch(() => {
            window.open(href, '_blank');
          });
      }
    });

    // Toggle mode Orang Tua Baru vs Pilih Orang Tua Terdaftar (1 QR untuk 2+ anak)
    $('input[name="ortu_mode"]').on('change', function() {
      const isExisting = $(this).val() === 'existing';
      $('#sectionOrtuBaru').toggle(!isExisting);
      $('#sectionOrtuExisting').toggle(isExisting);
      $('#inputNamaOrtuBaru, #inputTelpOrtuBaru').prop('required', !isExisting);
      if (!isExisting) {
        $('#ortuExistingError').hide();
      }
    });

    // Searchable dropdown Pilih Orang Tua Terdaftar
    function filterOrtuOptions(keyword) {
      const q = String(keyword || '').trim().toLowerCase();
      let visibleCount = 0;
      $('.ortu-search-option').each(function() {
        const hay = String($(this).data('search') || '');
        const match = !q || hay.includes(q);
        $(this).toggleClass('d-flex', match).toggle(match);
        if (match) visibleCount++;
      });
      $('#ortuSearchEmpty').toggle(visibleCount === 0);
    }

    $('#searchOrtuExisting').on('focus click', function() {
      filterOrtuOptions($(this).val());
      $('#ortuSearchDropdown').show();
    });

    $('#searchOrtuExisting').on('input', function() {
      $('#selectOrtuExisting').val('');
      $('#ortuExistingError').hide();
      filterOrtuOptions($(this).val());
      $('#ortuSearchDropdown').show();
    });

    $(document).on('click', '.ortu-search-option', function() {
      $('#selectOrtuExisting').val($(this).data('id'));
      $('#searchOrtuExisting').val($(this).data('label'));
      $('#ortuExistingError').hide();
      $('#ortuSearchDropdown').hide();
    });

    $(document).on('click', function(e) {
      if (!$(e.target).closest('#ortuSearchWrapper').length) {
        $('#ortuSearchDropdown').hide();
      }
    });

    $('#formTambahSiswa').on('submit', function(e) {
      const mode = $('input[name="ortu_mode"]:checked').val() || $('input[name="ortu_mode"]').val();
      if (mode === 'existing' && !$('#selectOrtuExisting').val()) {
        e.preventDefault();
        $('#ortuExistingError').show();
        $('#searchOrtuExisting').focus();
        filterOrtuOptions($('#searchOrtuExisting').val());
        $('#ortuSearchDropdown').show();
      }
    });

    // Modal Edit Siswa
    $(document).on('click', '.btn-edit-siswa', function() {
      const id       = $(this).data('id');
      const nama     = $(this).data('nama');
      const nis      = $(this).data('nis');
      const jk       = $(this).data('jk');
      const ta       = $(this).data('ta');
      const qr       = $(this).data('qr');
      const namaOrtu = $(this).data('nama-ortu');
      const telpOrtu = $(this).data('telp-ortu');
      const qrOrtu   = $(this).data('qr-ortu');

      $('#edit_siswa_nama').val(nama);
      $('#edit_siswa_nis').val(nis);
      $('#edit_siswa_jk').val(jk);
      $('#edit_siswa_ta').val(ta);
      $('#edit_siswa_qr').val(qr);
      $('#edit_siswa_nama_ortu').val(namaOrtu || '');
      $('#edit_siswa_telp_ortu').val(telpOrtu || '');
      $('#edit_siswa_qr_penjemput').val(qrOrtu || '');

      const updateUrl = "{{ url('/admin/siswa') }}/" + id;
      $('#formEditSiswa').attr('action', updateUrl);
    });
  });
</script>
@endsection
