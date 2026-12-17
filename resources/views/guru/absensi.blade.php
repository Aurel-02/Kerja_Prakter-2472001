@extends(auth()->check() && auth()->user()->role === 'admin' ? 'layouts.admin' : 'layouts.guru')

@php
  $routePrefix = request()->routeIs('admin.*') ? 'admin' : 'guru';
  $isPenjemputanTab = ($activeTab ?? 'absensi') === 'penjemputan';
@endphp

@section('title', ($isPenjemputanTab ? 'Penjemputan Pulang' : 'Presensi Kehadiran') . ' - ' . (auth()->check() && auth()->user()->role === 'admin' ? 'Portal Admin' : 'Portal Guru'))

@section('content')

  <!-- Header -->
  <div class="d-flex justify-content-between align-items-center flex-wrap" style="margin-bottom: 20px; gap: 12px;">
    <div>
      <h1 class="page-header-title">{{ $isPenjemputanTab ? 'Penjemputan Pulang' : 'Presensi Kehadiran' }}</h1>
      <p class="page-header-sub mb-0">
        {{ $isPenjemputanTab ? 'Verifikasi QR Code orang tua/wali dan pencatatan penjemputan pulang siswa.' : 'Pencatatan kehadiran harian siswa melalui pemindaian QR Code atau input manual.' }}
      </p>
    </div>

    <div class="d-flex align-items-center flex-wrap" style="gap: 10px;">
      @if($isPenjemputanTab)
        <a id="btnLinkRiwayatPenjemputan" href="{{ route($routePrefix . '.riwayat-penjemputan') }}" class="btn btn-outline-success" style="border-radius: 10px; font-size: 13px; font-weight: 700; padding: 9px 16px;">
          <i class="fas fa-history mr-1"></i> Riwayat Penjemputan
        </a>
      @else
        <a id="btnLinkRiwayatPresensi" href="{{ route($routePrefix . '.riwayat-presensi') }}" class="btn btn-outline-success" style="border-radius: 10px; font-size: 13px; font-weight: 700; padding: 9px 16px;">
          <i class="fas fa-history mr-1"></i> Riwayat Presensi
        </a>
      @endif
    </div>
  </div>

  <div class="tab-content" id="qrMainTabsContent">

    <!-- ==================== TAB 1: ABSENSI HADIR (QR) ==================== -->
    <div class="tab-pane fade {{ !$isPenjemputanTab ? 'show active' : '' }}" id="paneAbsensi" role="tabpanel" aria-labelledby="tab-absensi-link">

      <div class="row">
        <!-- Kolom Kiri: Kamera Scanner Absensi -->
        <div class="col-lg-4 mb-4">
          <div class="admin-card">
            <div class="card-header-flex">
              <div>
                <h2 class="card-title-main">Kamera Pemindai Kehadiran</h2>
                <div class="card-subtitle-small">Arahkan kamera ke QR Code milik Siswa</div>
              </div>
            </div>

            <div id="absenAlertFeedback" style="display: none; margin-bottom: 14px; padding: 12px 14px; border-radius: 8px; font-size: 12.5px; font-weight: 600;"></div>

            <div style="position: relative; background: #0f172a; border-radius: 12px; overflow: hidden; min-height: 220px; max-width: 280px; margin: 0 auto; display: flex; align-items: center; justify-content: center;">
              <div id="readerAbsen" style="width: 100%; max-width: 280px; margin: 0 auto;"></div>
              <div id="absenLaserLine" class="scan-laser" style="display: none;"></div>
            </div>

            <div class="row mt-3" style="gap: 8px 0;">
              <div class="col-sm-6">
                <button type="button" id="btnStartAbsen" class="btn btn-block btn-success font-weight-bold py-2" style="border-radius: 8px; font-size: 13px;">
                  Buka Kamera
                </button>
              </div>
              <div class="col-sm-6">
                <button type="button" id="btnStopAbsen" class="btn btn-block btn-outline-secondary font-weight-bold py-2" style="border-radius: 8px; font-size: 13px;" disabled>
                  Hentikan Kamera
                </button>
              </div>
            </div>

            <div class="form-group mt-3 mb-0">
              <label style="font-size: 11.5px; font-weight: 600; color: #64748b; margin-bottom: 4px;">Pilihan Kamera:</label>
              <select id="cameraSelectionAbsen" class="form-control" style="border-radius: 8px; font-size: 12.5px;">
                <option value="environment" selected>Kamera Belakang (Utama)</option>
                <option value="user">Kamera Depan</option>
              </select>
            </div>

            <div style="margin-top: 20px; padding-top: 16px; border-top: 1px dashed var(--border-color);">
              <div style="font-size: 13px; font-weight: 700; color: #1e293b; margin-bottom: 4px;">Input Kode Manual / Barcode</div>
              <p style="font-size: 11.5px; color: #64748b; margin-bottom: 8px;">Ketik QR Code atau NIS siswa lalu tekan Catat Hadir.</p>
              
              <div class="input-group">
                <input type="text" id="manualQrAbsen" class="form-control" placeholder="Contoh: SISWA-TK-001 atau NIS..." style="border-radius: 8px 0 0 8px; font-size: 13px;">
                <div class="input-group-append">
                  <button class="btn btn-success font-weight-bold px-3" type="button" id="btnSubmitManualAbsen" style="border-radius: 0 8px 8px 0; font-size: 13px;">
                    Catat Hadir
                  </button>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Kolom Kanan: Rekap Daftar Absensi -->
        <div class="col-lg-8 mb-4">
          <div class="admin-card">
            <div class="card-header-flex flex-wrap" style="gap: 10px;">
              <div>
                <h2 class="card-title-main">Rekap Kehadiran ({{ $tanggalFormatted }})</h2>
                <div class="card-subtitle-small">Total {{ $totalSiswa }} siswa terdaftar</div>
              </div>
              <div class="d-inline-flex flex-wrap align-items-center" style="gap: 10px; font-size: 12.5px; color: #64748b; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 5px 12px;">
                <span>Hadir: <strong id="countHadirBadge" style="color: #1e293b;">{{ $totalHadir }}</strong></span>
                <span style="color: #cbd5e1;">|</span>
                <span>Izin/Sakit: <strong id="countIzinSakitBadge" style="color: #1e293b;">{{ $totalIzin + $totalSakit }}</strong></span>
                <span style="color: #cbd5e1;">|</span>
                <span>Belum: <strong id="countBelumBadge" style="color: #1e293b;">{{ $totalBelumAbsen }}</strong></span>
              </div>
            </div>

            <form id="formBulkAbsen" action="{{ route($routePrefix . '.absensi.bulk-status') }}" method="POST" class="d-none align-items-center flex-wrap mb-3 p-2" style="gap: 8px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px;">
              @csrf
              <input type="hidden" name="tanggal" value="{{ $tanggal }}">
              <div id="bulkHiddenInputs"></div>
              <span style="font-size: 12.5px; font-weight: 700; color: #1e293b;" class="mr-1">
                <span id="bulkSelectedCount">0</span> siswa dipilih:
              </span>
              <select name="status" id="bulkStatusSelect" class="form-control form-control-sm" style="width: auto; border-radius: 8px; font-weight: 600;" required>
                <option value="hadir">Hadir</option>
                <option value="izin">Izin</option>
                <option value="sakit">Sakit</option>
              </select>
              <input type="text" name="keterangan" id="bulkKeteranganInput" class="form-control form-control-sm d-none" placeholder="Keterangan izin / sakit" maxlength="255" style="width: 230px; border-radius: 8px;">
              <button type="submit" class="btn btn-sm btn-success font-weight-bold" style="border-radius: 8px; padding: 5px 14px;">
                Simpan Kehadiran
              </button>
            </form>

            <div class="table-responsive" style="margin: 0 -8px;">
              <table id="tableAbsensi" class="custom-table" style="width: 100%;">
                <thead>
                  <tr>
                    <th style="width: 36px; text-align: center;">
                      <input type="checkbox" id="checkAllSiswa" title="Pilih Semua">
                    </th>
                    <th style="width: 42px; text-align: center;">No</th>
                    <th>Nama Siswa</th>
                    <th style="width: 115px; text-align: center;">Status</th>
                    <th style="width: 90px; text-align: center;">Aksi</th>
                  </tr>
                </thead>
                <tbody>
                  @foreach($siswaList as $index => $s)
                    @php
                      $absen = $absensiMap->get($s->id_siswa);
                      $status = $absen ? $absen->status : 'belum';
                    @endphp
                    <tr id="row-siswa-{{ $s->id_siswa }}">
                      <td style="text-align: center;">
                        <input type="checkbox" class="check-siswa-item" value="{{ $s->id_siswa }}">
                      </td>
                      <td class="text-muted" style="text-align: center;">{{ $index + 1 }}</td>
                      <td>
                        <div style="font-weight: 700; color: #1e293b; font-size: 13px;">{{ $s->nama }}</div>
                        <div style="font-size: 11px; color: #64748b;">NIS: {{ $s->nis ?? '-' }}</div>
                      </td>
                      <td style="text-align: center;" class="col-status-absen">
                        @if($status === 'hadir')
                          <span class="badge-pill badge-green">Hadir</span>
                        @elseif($status === 'izin')
                          <span class="badge-pill badge-blue">Izin</span>
                        @elseif($status === 'sakit')
                          <span class="badge-pill badge-yellow">Sakit</span>
                        @elseif($status === 'alpha')
                          <span class="badge-pill badge-red">Alpha</span>
                        @else
                          <span class="badge-pill" style="background: #f1f5f9; color: #64748b;">Belum Dicatat</span>
                        @endif
                      </td>
                      <td style="text-align: center;">
                        <button type="button" class="btn btn-sm btn-outline-primary btn-edit-absen"
                          title="Ubah Status Kehadiran"
                          style="border-radius: 7px; font-size: 11.5px; padding: 4px 10px; font-weight: 600;"
                          data-id="{{ $s->id_siswa }}"
                          data-nama="{{ $s->nama }}"
                          data-status="{{ $status === 'belum' ? 'hadir' : $status }}"
                          data-ket="{{ ($absen && $absen->status !== 'hadir') ? $absen->keterangan : '' }}"
                          data-toggle="modal"
                          data-target="#modalUbahAbsen">
                          Ubah
                        </button>
                      </td>
                    </tr>
                  @endforeach
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>

    </div>

    <!-- ==================== TAB 2: PENJEMPUTAN PULANG (QR) ==================== -->
    <div class="tab-pane fade {{ $isPenjemputanTab ? 'show active' : '' }}" id="panePenjemputan" role="tabpanel" aria-labelledby="tab-penjemputan-link">

      <div class="row">
        <!-- Kolom Kiri: Kamera Pemindai Penjemputan -->
        <div class="col-lg-4 mb-4">
          <div class="admin-card">
            <div class="card-header-flex">
              <div>
                <h2 class="card-title-main" id="jemputScannerTitle">Kamera Pemindai QR</h2>
                <div class="card-subtitle-small" id="jemputScannerHint">Buka kamera untuk langsung pindai QR Penjemput, atau klik "Scan Penjemputan" pada siswa</div>
              </div>
              <button type="button" id="btnResetJemput" class="btn btn-sm btn-outline-danger" style="display: none; border-radius: 6px; font-size: 11px; font-weight: 600;">
                Batal
              </button>
            </div>

            <div id="jemputAlertFeedback" style="display: none; margin-bottom: 14px; padding: 12px 14px; border-radius: 8px; font-size: 12.5px; font-weight: 600;"></div>

            <div style="position: relative; background: #0f172a; border-radius: 12px; overflow: hidden; min-height: 220px; max-width: 280px; margin: 0 auto; display: flex; align-items: center; justify-content: center;">
              <div id="readerJemput" style="width: 100%; max-width: 280px; margin: 0 auto;"></div>
              <div id="jemputLaserLine" class="scan-laser" style="display: none;"></div>
            </div>

            <div class="row mt-3" style="gap: 8px 0;">
              <div class="col-sm-6">
                <button type="button" id="btnStartJemput" class="btn btn-block btn-success font-weight-bold py-2" style="border-radius: 8px; font-size: 13px;">
                  Buka Kamera
                </button>
              </div>
              <div class="col-sm-6">
                <button type="button" id="btnStopJemput" class="btn btn-block btn-outline-secondary font-weight-bold py-2" style="border-radius: 8px; font-size: 13px;" disabled>
                  Hentikan Kamera
                </button>
              </div>
            </div>

            <div class="form-group mt-3 mb-0">
              <label style="font-size: 11.5px; font-weight: 600; color: #64748b; margin-bottom: 4px;">Pilihan Kamera:</label>
              <select id="cameraSelectionJemput" class="form-control" style="border-radius: 8px; font-size: 12.5px;">
                <option value="environment" selected>Kamera Belakang (Utama)</option>
                <option value="user">Kamera Depan</option>
              </select>
            </div>

            <div style="margin-top: 20px; padding-top: 16px; border-top: 1px dashed var(--border-color);">
              <div style="font-size: 13px; font-weight: 700; color: #1e293b; margin-bottom: 4px;">Input Kode Manual / Scanner Barcode</div>
              <p id="jemputManualHint" style="font-size: 11.5px; color: #64748b; margin-bottom: 8px;">Ketik kode QR Penjemput / Siswa lalu tekan Periksa.</p>
              
              <div class="input-group">
                <input type="text" id="manualQrJemput" class="form-control" placeholder="Contoh: SISWA-TK-001 atau ORTU-TK-001..." style="border-radius: 8px 0 0 8px; font-size: 13px;">
                <div class="input-group-append">
                  <button class="btn btn-primary font-weight-bold px-3" type="button" id="btnSubmitManualJemput" style="border-radius: 0 8px 8px 0; font-size: 13px;">
                    Periksa
                  </button>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Kolom Kanan: Siswa Siap Dijemput & Rekap Pulang -->
        <div class="col-lg-8 mb-4">

          <!-- Daftar Siswa Hadir / Siap Absen Pulang -->
          <div class="admin-card mb-4">
            <div class="card-header-flex">
              <div>
                <h2 class="card-title-main">Siswa yang Belum Dijemput</h2>
                <div class="card-subtitle-small">Otomatis terisi dari Presensi Kehadiran ({{ $tanggalTodayFormatted }})</div>
              </div>
              <span class="badge-pill badge-yellow" id="waitingCountBadge">{{ isset($menungguPenjemputan) ? $menungguPenjemputan->count() : 0 }} Menunggu</span>
            </div>

            <div id="waitingListContainer" style="display: flex; flex-direction: column; gap: 8px; max-height: 240px; overflow-y: auto;">
              @if(isset($menungguPenjemputan) && $menungguPenjemputan->count() > 0)
                @foreach($menungguPenjemputan as $w)
                  <div class="waiting-item" data-id-siswa="{{ $w->id_siswa }}" style="background: #fffbeb; border: 1px solid #fde68a; border-radius: 8px; padding: 10px 12px; display: flex; align-items: center; justify-content: space-between; gap: 10px;">
                    <div>
                      <div style="font-size: 13px; font-weight: 700; color: #1e293b;">{{ $w->siswa->nama ?? 'Siswa' }}</div>
                      <div style="font-size: 11px; color: #64748b;">NIS: {{ $w->siswa->nis ?? '-' }}</div>
                    </div>
                    <div style="flex-shrink: 0;">
                      <button type="button" class="btn btn-sm btn-success font-weight-bold btn-scan-ortu-waiting"
                        style="border-radius: 7px; font-size: 11.5px; padding: 5px 12px;"
                        data-id="{{ $w->id_siswa }}"
                        data-nama="{{ $w->siswa->nama ?? 'Siswa' }}"
                        data-nis="{{ $w->siswa->nis ?? '-' }}"
                        data-jk="{{ $w->siswa->jenis_kelamin ?? '-' }}"
                        data-ta="{{ $w->siswa->tahun_ajaran ?? '-' }}"
                        data-id-ortu="{{ $w->id_ortu_wali }}"
                        data-nama-ortu="{{ $w->orangTua->nama ?? '-' }}"
                        data-telp-ortu="{{ $w->orangTua->no_telp ?? '-' }}">
                        <i class="fa-solid fa-qrcode mr-1"></i> Scan Penjemputan
                      </button>
                    </div>
                  </div>
                @endforeach
              @else
                <div id="emptyWaitingMessage" style="text-align: center; padding: 20px 10px; color: #94a3b8; font-size: 12px;">
                  Belum ada siswa yang menunggu penjemputan pada {{ $tanggalTodayFormatted }}.
                </div>
              @endif
            </div>
          </div>

          <!-- Rekap Penjemputan Selesai -->
          <div class="admin-card">
            <div class="card-header-flex">
              <div>
                <h2 class="card-title-main">Rekap Penjemputan ({{ $tanggalTodayFormatted }})</h2>
                <div class="card-subtitle-small">Daftar siswa yang telah selesai dijemput</div>
              </div>
              <span class="badge-pill badge-green" id="todayCountBadge">{{ isset($riwayatHariIni) ? $riwayatHariIni->count() : 0 }} Tercatat</span>
            </div>

            <div id="riwayatListContainer" style="display: flex; flex-direction: column; gap: 8px; max-height: 240px; overflow-y: auto;">
              @if(isset($riwayatHariIni) && $riwayatHariIni->count() > 0)
                @foreach($riwayatHariIni as $r)
                  @php
                    $ketTrim = trim((string) ($r->keterangan ?? ''));
                    $penjemputTampil = ($ketTrim !== '' && $ketTrim !== '-')
                      ? $ketTrim
                      : ($r->orangTua->nama ?? '-');
                  @endphp
                  <div class="riwayat-item" style="background: #f8fafc; border: 1px solid var(--border-color); border-radius: 8px; padding: 10px 12px;">
                    <div style="font-size: 13px; font-weight: 700; color: #1e293b; margin-bottom: 4px;">{{ $r->siswa->nama ?? 'Siswa' }}</div>
                    <div style="display: flex; align-items: center; justify-content: space-between; gap: 8px; flex-wrap: wrap;">
                      <div style="font-size: 11.5px; color: #64748b;">
                        Penjemput: <span style="color: #334155; font-weight: 600;">{{ $penjemputTampil }}</span>
                      </div>
                      <span class="badge-pill badge-green" style="font-size: 10.5px;">{{ \Carbon\Carbon::parse($r->waktu)->format('H:i') }} WIB</span>
                    </div>
                  </div>
                @endforeach
              @else
                <div id="emptyRiwayatMessage" style="text-align: center; padding: 20px 10px; color: #94a3b8; font-size: 12px;">
                  Belum ada data penjemputan yang tercatat pada {{ $tanggalTodayFormatted }}.
                </div>
              @endif
            </div>
          </div>

        </div>
      </div>

    </div>

  </div>

  <!-- Popup Modal Berhasil Scan QR Absensi -->
  <div class="modal fade" id="modalAbsenBerhasil" tabindex="-1" role="dialog" aria-labelledby="modalAbsenBerhasilLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
      <div class="modal-content" style="border-radius: 16px; border: none; box-shadow: 0 12px 32px rgba(0,0,0,0.16); overflow: hidden;">
        <div class="modal-header" style="background: #16a34a; color: #ffffff; padding: 14px 20px; border: none;">
          <h5 class="modal-title" id="modalAbsenBerhasilLabel" style="font-weight: 700; font-size: 15.5px; display: flex; align-items: center; gap: 8px;">
            <i class="fa-solid fa-circle-check"></i> Kehadiran Berhasil Dicatat!
          </h5>
          <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close" style="opacity: 0.95; outline: none; background: none; border: none; font-size: 22px; cursor: pointer;">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body text-center" style="padding: 24px 22px 18px;">
          <div style="width: 58px; height: 58px; border-radius: 50%; background: #dcfce7; color: #16a34a; display: inline-flex; align-items: center; justify-content: center; font-size: 28px; margin-bottom: 12px;">
            <i class="fa-solid fa-user-check"></i>
          </div>

          <h4 id="popupAbsenNama" style="font-weight: 800; color: #0f172a; margin-bottom: 4px; font-size: 19px;">-</h4>
          <div style="font-size: 12.5px; color: #64748b; margin-bottom: 14px;">
            NIS: <strong id="popupAbsenNis" style="color: #334155;">-</strong>
          </div>

          <div id="popupAbsenMsg" style="background: #f0fdf4; border: 1px solid #bbf7d0; border-radius: 10px; padding: 10px 14px; font-size: 12.5px; color: #166534; font-weight: 600;">
            Kehadiran siswa berhasil dicatat &amp; otomatis masuk ke tab Penjemputan Pulang.
          </div>
        </div>
        <div class="modal-footer" style="background: #f8fafc; border-top: 1px solid #f1f5f9; padding: 12px 20px; justify-content: center;">
          <button type="button" class="btn btn-success font-weight-bold px-4" data-dismiss="modal" style="border-radius: 8px; font-size: 13px; background: #16a34a;">
            Tutup &amp; Lanjut Scan
          </button>
        </div>
      </div>
    </div>
  </div>

  <!-- Popup Berhasil Scan QR Siswa (Mode Penjemputan) -->
  <div class="modal fade" id="modalScanSiswaBerhasil" tabindex="-1" role="dialog" aria-labelledby="modalScanSiswaLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
      <div class="modal-content" style="border-radius: 16px; border: none; box-shadow: 0 12px 32px rgba(0,0,0,0.16); overflow: hidden;">
        <div class="modal-header" style="background: #16a34a; color: #ffffff; padding: 14px 20px; border: none;">
          <h5 class="modal-title" id="modalScanSiswaLabel" style="font-weight: 700; font-size: 15.5px; display: flex; align-items: center; gap: 8px;">
            <i class="fa-solid fa-circle-check"></i> Berhasil Scan QR Siswa
          </h5>
          <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close" style="opacity: 0.95; outline: none; background: none; border: none; font-size: 22px; cursor: pointer;">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body text-center" style="padding: 24px 22px 18px;">
          <div style="width: 58px; height: 58px; border-radius: 50%; background: #dcfce7; color: #16a34a; display: inline-flex; align-items: center; justify-content: center; font-size: 28px; margin-bottom: 12px;">
            <i class="fa-solid fa-check"></i>
          </div>

          <h4 id="popupSiswaNama" style="font-weight: 800; color: #0f172a; margin-bottom: 4px; font-size: 19px;">-</h4>
          <div style="font-size: 12.5px; color: #64748b; margin-bottom: 14px;">
            NIS: <strong id="popupSiswaNis" style="color: #334155;">-</strong> &bull; Orang Tua: <strong id="popupSiswaOrtu" style="color: #166534;">-</strong>
          </div>

          <div style="background: #f0fdf4; border: 1px solid #bbf7d0; border-radius: 10px; padding: 10px 14px; font-size: 12.5px; color: #166534; font-weight: 600;">
            Data siswa telah dicatat ke daftar <strong>Siswa yang Belum Dijemput</strong>.
          </div>

          <div id="popupAlreadyNote" style="display: none; margin-top: 10px; background: #fffbeb; border: 1px solid #fde68a; border-radius: 8px; padding: 8px 12px; font-size: 11.5px; color: #92400e; font-weight: 600;"></div>
        </div>
        <div class="modal-footer" style="background: #f8fafc; border-top: 1px solid #f1f5f9; padding: 12px 20px; display: flex; justify-content: space-between; gap: 8px;">
          <button type="button" class="btn btn-outline-secondary font-weight-bold" data-dismiss="modal" style="border-radius: 8px; font-size: 12.5px; padding: 7px 16px;">
            Tutup
          </button>
          <button type="button" id="btnPopupScanOrtu" class="btn btn-success font-weight-bold" style="border-radius: 8px; font-size: 12.5px; padding: 7px 16px; background: #16a34a;">
            <i class="fa-solid fa-qrcode mr-1"></i> Scan Penjemputan
          </button>
        </div>
      </div>
    </div>
  </div>

  <!-- Popup Modal Hasil Scan QR Universal (Sukses / Gagal) -->
  <div class="modal fade" id="modalHasilScanQr" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
      <div class="modal-content" style="border-radius: 16px; border: none; box-shadow: 0 12px 32px rgba(0,0,0,0.16); overflow: hidden;">
        <div id="qrPopupHeader" class="modal-header" style="background: #16a34a; color: #ffffff; padding: 14px 20px; border: none;">
          <h5 class="modal-title" style="font-weight: 700; font-size: 15.5px; display: flex; align-items: center; gap: 8px; color: #ffffff;">
            <i id="qrPopupHeaderIcon" class="fa-solid fa-circle-check"></i>
            <span id="qrPopupTitle">Hasil Scan QR</span>
          </h5>
          <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close" style="opacity: 0.95; outline: none; background: none; border: none; font-size: 22px; cursor: pointer;">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body text-center" style="padding: 24px 22px 18px;">
          <div id="qrPopupIconWrap" style="width: 58px; height: 58px; border-radius: 50%; background: #dcfce7; color: #16a34a; display: inline-flex; align-items: center; justify-content: center; font-size: 28px; margin-bottom: 12px;">
            <i id="qrPopupBodyIcon" class="fa-solid fa-check"></i>
          </div>
          <h4 id="qrPopupHeading" style="font-weight: 800; color: #0f172a; margin-bottom: 6px; font-size: 18px;">-</h4>
          <div id="qrPopupMessage" style="background: #f0fdf4; border: 1px solid #bbf7d0; border-radius: 10px; padding: 10px 14px; font-size: 12.5px; color: #166534; font-weight: 600;">
            -
          </div>
        </div>
        <div class="modal-footer" style="background: #f8fafc; border-top: 1px solid #f1f5f9; padding: 12px 20px; justify-content: center;">
          <button id="qrPopupCloseBtn" type="button" class="btn btn-success font-weight-bold px-4" data-dismiss="modal" style="border-radius: 8px; font-size: 13px; background: #16a34a;">
            Tutup
          </button>
        </div>
      </div>
    </div>
  </div>

  <!-- Popup Modal Konfirmasi Penjemputan (Terpadu) -->
  <div class="modal fade" id="modalKonfirmasiPenjemputan" tabindex="-1" role="dialog" aria-labelledby="modalKonfirmasiPenjemputanLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
      <div class="modal-content" style="border-radius: 16px; border: none; box-shadow: 0 12px 32px rgba(0,0,0,0.16); overflow: hidden;">
        <form id="formPopupSimpanPenjemputan">
          @csrf
          <input type="hidden" id="popupInputJemputOrtuId" name="id_ortu_wali" value="">

          <div class="modal-header" style="background: #16a34a; color: #ffffff; padding: 14px 20px; border: none;">
            <h5 class="modal-title" id="modalKonfirmasiPenjemputanLabel" style="font-weight: 700; font-size: 15.5px; display: flex; align-items: center; gap: 8px; color: #ffffff;">
              <i class="fa-solid fa-circle-check"></i> Scan QR Penjemput Berhasil!
            </h5>
            <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close" style="opacity: 0.95; outline: none; background: none; border: none; font-size: 22px; cursor: pointer;">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>

          <div class="modal-body" style="padding: 22px 22px 16px;">
            <div class="text-center mb-3">
              <div style="width: 54px; height: 54px; border-radius: 50%; background: #dcfce7; color: #16a34a; display: inline-flex; align-items: center; justify-content: center; font-size: 26px; margin-bottom: 10px;">
                <i class="fa-solid fa-check"></i>
              </div>
              <div id="popupConfirmSiswaList"></div>
            </div>

            <div style="background: #f0fdf4; border: 1px solid #bbf7d0; border-radius: 10px; padding: 12px 14px; margin-bottom: 14px;">
              <div style="font-size: 11.5px; font-weight: 700; color: #166534; text-transform: uppercase; letter-spacing: 0.3px; margin-bottom: 4px;">
                Orang Tua / Wali
              </div>
              <div id="popupConfirmOrtuNama" style="font-size: 15px; font-weight: 800; color: #0f172a;">-</div>
              <div id="popupConfirmOrtuTelp" style="font-size: 12px; color: #64748b;">No. Telepon: -</div>
            </div>

            <div id="popupConfirmAlreadyNote" style="display: none; margin-bottom: 14px; background: #fffbeb; border: 1px solid #fde68a; border-radius: 8px; padding: 8px 12px; font-size: 12px; color: #92400e; font-weight: 600;"></div>

            <div class="form-group mb-3">
              <label style="font-size: 12.5px; font-weight: 700; color: #334155; margin-bottom: 6px; display: block;">
                Dijemput Oleh:
              </label>
              <div class="row" style="gap: 8px 0;">
                <div class="col-6 pr-1">
                  <label style="display: flex; align-items: center; gap: 8px; padding: 9px 12px; border: 1px solid #cbd5e1; border-radius: 8px; background: #f8fafc; cursor: pointer; margin: 0; font-size: 12.5px; font-weight: 600; color: #1e293b;">
                    <input type="radio" name="jenis_penjemput_popup" value="ortu" checked>
                    <span>Orang Tua / Wali</span>
                  </label>
                </div>
                <div class="col-6 pl-1">
                  <label style="display: flex; align-items: center; gap: 8px; padding: 9px 12px; border: 1px solid #cbd5e1; border-radius: 8px; background: #f8fafc; cursor: pointer; margin: 0; font-size: 12.5px; font-weight: 600; color: #1e293b;">
                    <input type="radio" name="jenis_penjemput_popup" value="diwakilkan">
                    <span>Diwakilkan</span>
                  </label>
                </div>
              </div>
            </div>

            <div class="form-group mb-0" id="popupKetGroup" style="display: none;">
              <label for="popupInputJemputKet" style="font-size: 12.5px; font-weight: 600; color: #475569; margin-bottom: 5px;">
                Keterangan Penjemput <span class="text-danger">*</span>
              </label>
              <input type="text" id="popupInputJemputKet" name="keterangan" class="form-control" value="-" placeholder="Contoh: Dijemput oleh Kakak / Bibi" style="border-radius: 8px; font-size: 13px;">
            </div>
          </div>

          <div class="modal-footer" style="background: #f8fafc; border-top: 1px solid #f1f5f9; padding: 12px 20px; display: flex; justify-content: space-between; gap: 8px;">
            <button type="button" class="btn btn-outline-secondary font-weight-bold" data-dismiss="modal" style="border-radius: 8px; font-size: 13px; padding: 7px 16px;">
              Batal
            </button>
            <button type="submit" id="btnPopupKonfirmasiPenjemputan" class="btn btn-success font-weight-bold" style="border-radius: 8px; font-size: 13px; padding: 7px 18px; background: #16a34a;">
              Konfirmasi &amp; Simpan Penjemputan
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <!-- Modal Ubah Status Absensi Manual -->
  <div class="modal fade" id="modalUbahAbsen" tabindex="-1" role="dialog" aria-labelledby="modalUbahAbsenLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
      <div class="modal-content" style="border-radius: 16px; border: none; box-shadow: 0 10px 30px rgba(0,0,0,0.12);">
        <form action="{{ route($routePrefix . '.absensi.status') }}" method="POST">
          @csrf
          <input type="hidden" name="id_siswa" id="editAbsenSiswaId">
          <input type="hidden" name="tanggal" value="{{ $tanggal }}">

          <div class="modal-header" style="border-bottom: 1px solid #f1f5f9; padding: 16px 22px;">
            <h5 class="modal-title" id="modalUbahAbsenLabel" style="font-weight: 700; color: #1e293b;">
              Ubah Status Kehadiran: <span id="editAbsenSiswaNama" class="text-success"></span>
            </h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="background: none; border: none; font-size: 20px;">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body" style="padding: 20px 22px;">
            <div class="form-group mb-3">
              <label style="font-weight: 600; color: #475569; font-size: 13px;">Status Kehadiran <span class="text-danger">*</span></label>
              <select name="status" id="editAbsenStatus" class="form-control" required style="border-radius: 8px;">
                <option value="hadir">Hadir</option>
                <option value="izin">Izin</option>
                <option value="sakit">Sakit</option>
                <option value="alpha">Alpha (Tanpa Keterangan)</option>
              </select>
            </div>
            <div class="form-group mb-0" id="editAbsenKetGroup" style="display: none;">
              <label style="font-weight: 600; color: #475569; font-size: 13px;">Keterangan <span class="text-danger" id="editAbsenKetRequired">*</span></label>
              <input type="text" name="keterangan" id="editAbsenKet" class="form-control" placeholder="Contoh: Izin acara keluarga / Demam" maxlength="255" style="border-radius: 8px;">
            </div>
          </div>
          <div class="modal-footer" style="border-top: 1px solid #f1f5f9; padding: 12px 22px;">
            <button type="button" class="btn btn-secondary" data-dismiss="modal" style="border-radius: 8px; font-weight: 600;">Batal</button>
            <button type="submit" class="btn-brand-primary">Simpan Status</button>
          </div>
        </form>
      </div>
    </div>
  </div>

@endsection

@section('styles')
<style>
  .scan-laser {
    position: absolute;
    left: 10%;
    right: 10%;
    height: 2px;
    background: #22c55e;
    box-shadow: 0 0 10px #22c55e, 0 0 20px #22c55e;
    animation: scanMove 2.2s infinite ease-in-out;
    pointer-events: none;
    z-index: 10;
  }
  @keyframes scanMove {
    0% { top: 20%; }
    50% { top: 80%; }
    100% { top: 20%; }
  }
  #readerAbsen__scan_region, #readerJemput__scan_region { min-height: 240px !important; }
  #readerAbsen video, #readerJemput video { border-radius: 10px !important; object-fit: cover !important; }
  #readerAbsen__dashboard_section_csr, #readerAbsen__dashboard_section_swaplink,
  #readerJemput__dashboard_section_csr, #readerJemput__dashboard_section_swaplink { display: none !important; }
  #readerAbsen__dashboard, #readerJemput__dashboard { padding: 0 !important; background: transparent !important; }
</style>
@endsection

@section('scripts')
<script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>

<script>
  const csrfToken = '{{ csrf_token() }}';
  const activeTanggal = "{{ $tanggal }}";

  // Routes
  const routeScanAbsensi = "{{ route($routePrefix . '.absensi.scan') }}";
  const routeCekOtomatis = "{{ route($routePrefix . '.scan-qr.cek-otomatis') }}";
  const routeCekSiswa    = "{{ route($routePrefix . '.scan-qr.cek-siswa') }}";
  const routeAbsenSiswa  = "{{ route($routePrefix . '.scan-qr.absen-siswa') }}";
  const routeCekOrtu     = "{{ route($routePrefix . '.scan-qr.cek-ortu') }}";
  const routeSimpan      = "{{ route($routePrefix . '.scan-qr.simpan') }}";

  // Helper Alert
  function setAlertBox(el, message, type = 'error') {
    el.style.display = 'block';
    el.innerHTML = message;
    if (type === 'error') {
      el.style.background = '#fef2f2';
      el.style.border = '1px solid #fecaca';
      el.style.color = '#991b1b';
    } else if (type === 'success') {
      el.style.background = '#f0fdf4';
      el.style.border = '1px solid #bbf7d0';
      el.style.color = '#166534';
    } else {
      el.style.background = '#fffbeb';
      el.style.border = '1px solid #fef3c7';
      el.style.color = '#92400e';
    }
  }

  // ==================== LOGIC TAB 1: ABSENSI HADIR ====================
  let html5QrAbsen = null;
  let isScanningAbsen = false;
  let absenCooldown = false;

  const absenStatusBadge = document.getElementById('absenStatusBadge') || {};
  const btnStartAbsen = document.getElementById('btnStartAbsen');
  const btnStopAbsen = document.getElementById('btnStopAbsen');
  const cameraSelectionAbsen = document.getElementById('cameraSelectionAbsen');
  const absenLaserLine = document.getElementById('absenLaserLine');
  const absenAlertFeedback = document.getElementById('absenAlertFeedback');
  const manualQrAbsen = document.getElementById('manualQrAbsen');
  const btnSubmitManualAbsen = document.getElementById('btnSubmitManualAbsen');

  function handleAbsenCode(code) {
    if (absenCooldown) return;
    absenCooldown = true;
    setTimeout(() => { absenCooldown = false; }, 1800);

    absenAlertFeedback.style.display = 'none';
    absenStatusBadge.textContent = 'Mencatat Absen...';

    fetch(routeScanAbsensi, {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': csrfToken,
        'Accept': 'application/json'
      },
      body: JSON.stringify({ kode: code, tanggal: activeTanggal })
    })
    .then(res => res.json())
    .then(data => {
      if (data.success && data.data) {
        const s = data.data;
        document.getElementById('popupAbsenNama').textContent = s.nama;
        document.getElementById('popupAbsenNis').textContent = s.nis || '-';

        const msgBox = document.getElementById('popupAbsenMsg');
        if (data.already_exists) {
          msgBox.style.background = '#fffbeb';
          msgBox.style.borderColor = '#fde68a';
          msgBox.style.color = '#92400e';
          msgBox.innerHTML = data.message;
        } else {
          msgBox.style.background = '#f0fdf4';
          msgBox.style.borderColor = '#bbf7d0';
          msgBox.style.color = '#166534';
          msgBox.innerHTML = 'Kehadiran siswa berhasil dicatat &amp; otomatis masuk ke tab Penjemputan Pulang.';

          updateAbsenTableRowLive(s.id_siswa);

          // Sinkronkan langsung ke daftar Tab 2 (Siswa Hadir / Siap Dijemput) jika ada ortu
          if (s.id_ortu_wali) {
            addWaitingItemToDom({
              id_siswa: s.id_siswa,
              nama: s.nama,
              nis: s.nis,
              jenis_kelamin: s.jenis_kelamin,
              tahun_ajaran: s.tahun_ajaran,
              id_ortu_wali: s.id_ortu_wali,
              nama_ortu: s.nama_ortu,
              no_telp_ortu: s.no_telp_ortu,
              waktu: s.waktu || '-'
            });
          }
        }

        $('#modalAbsenBerhasil').modal('show');
        absenStatusBadge.textContent = isScanningAbsen ? 'Memindai Siswa...' : 'Kamera Siap';
        absenStatusBadge.className = isScanningAbsen ? 'badge-pill badge-green' : 'badge-pill badge-yellow';
      } else {
        setAlertBox(absenAlertFeedback, data.message || 'Data siswa tidak ditemukan.', 'error');
        showQrResultPopup('error', 'Scan QR Kehadiran Gagal', 'Kode QR Tidak Ditemukan', data.message || 'Data siswa tidak ditemukan di sistem.');
        absenStatusBadge.textContent = 'Tidak Ditemukan';
        absenStatusBadge.className = 'badge-pill badge-red';
      }
    })
    .catch(err => {
      console.error(err);
      setAlertBox(absenAlertFeedback, 'Gagal menghubungi server kehadiran.', 'error');
      showQrResultPopup('error', 'Scan QR Gagal', 'Koneksi Bermasalah', 'Gagal menghubungi server. Silakan coba lagi.');
    });
  }

  function showQrResultPopup(type, title, heading, messageHtml) {
    const isSuccess = type === 'success';
    const isWarning = type === 'warning';
    const header = document.getElementById('qrPopupHeader');
    const headerIcon = document.getElementById('qrPopupHeaderIcon');
    const titleEl = document.getElementById('qrPopupTitle');
    const iconWrap = document.getElementById('qrPopupIconWrap');
    const bodyIcon = document.getElementById('qrPopupBodyIcon');
    const headingEl = document.getElementById('qrPopupHeading');
    const msgEl = document.getElementById('qrPopupMessage');
    const closeBtn = document.getElementById('qrPopupCloseBtn');

    header.style.background = isSuccess ? '#16a34a' : (isWarning ? '#d97706' : '#dc2626');
    headerIcon.className = isSuccess ? 'fa-solid fa-circle-check' : (isWarning ? 'fa-solid fa-circle-info' : 'fa-solid fa-circle-xmark');
    titleEl.textContent = title;

    iconWrap.style.background = isSuccess ? '#dcfce7' : (isWarning ? '#fef3c7' : '#fee2e2');
    iconWrap.style.color = isSuccess ? '#16a34a' : (isWarning ? '#d97706' : '#dc2626');
    bodyIcon.className = isSuccess ? 'fa-solid fa-check' : (isWarning ? 'fa-solid fa-exclamation' : 'fa-solid fa-xmark');

    headingEl.textContent = heading;
    msgEl.style.background = isSuccess ? '#f0fdf4' : (isWarning ? '#fffbeb' : '#fef2f2');
    msgEl.style.borderColor = isSuccess ? '#bbf7d0' : (isWarning ? '#fde68a' : '#fecaca');
    msgEl.style.color = isSuccess ? '#166534' : (isWarning ? '#92400e' : '#991b1b');
    msgEl.innerHTML = messageHtml;

    closeBtn.className = isSuccess
      ? 'btn btn-success font-weight-bold px-4'
      : (isWarning ? 'btn btn-warning font-weight-bold px-4 text-white' : 'btn btn-danger font-weight-bold px-4');
    closeBtn.style.background = isSuccess ? '#16a34a' : (isWarning ? '#d97706' : '#dc2626');

    $('#modalHasilScanQr').modal('show');
  }

  function updateAbsenTableRowLive(idSiswa) {
    const row = document.getElementById('row-siswa-' + idSiswa);
    if (!row) return;
    const statusCell = row.querySelector('.col-status-absen');
    const wasBelum = statusCell && statusCell.textContent.trim() === 'Belum Dicatat';

    if (statusCell) statusCell.innerHTML = '<span class="badge-pill badge-green">Hadir</span>';

    const hadirBadge = document.getElementById('countHadirBadge');
    const belumBadge = document.getElementById('countBelumBadge');
    if (hadirBadge) {
      const curr = parseInt(hadirBadge.textContent.replace(/\D/g, '')) || 0;
      hadirBadge.textContent = curr + 1;
    }
    if (belumBadge && wasBelum) {
      const currB = Math.max(0, (parseInt(belumBadge.textContent.replace(/\D/g, '')) || 1) - 1);
      belumBadge.textContent = currB;
    }
  }

  btnSubmitManualAbsen.addEventListener('click', function () {
    const val = manualQrAbsen.value.trim();
    if (val) {
      handleAbsenCode(val);
      manualQrAbsen.value = '';
    }
  });
  manualQrAbsen.addEventListener('keypress', function (e) {
    if (e.key === 'Enter') btnSubmitManualAbsen.click();
  });

  function startAbsenCamera() {
    stopJemputCamera().then(() => {
      html5QrAbsen.start(
        { facingMode: cameraSelectionAbsen.value || "environment" },
        { fps: 10, qrbox: { width: 220, height: 220 }, aspectRatio: 1.0 },
        (decodedText) => handleAbsenCode(decodedText),
        () => {}
      ).then(() => {
        isScanningAbsen = true;
        btnStartAbsen.disabled = true;
        btnStopAbsen.disabled = false;
        absenLaserLine.style.display = 'block';
        absenStatusBadge.textContent = 'Memindai Siswa...';
        absenStatusBadge.className = 'badge-pill badge-green';
      }).catch((err) => {
        console.error(err);
        absenStatusBadge.textContent = 'Kamera Ditolak';
        absenStatusBadge.className = 'badge-pill badge-red';
        setAlertBox(absenAlertFeedback, 'Tidak dapat mengakses kamera. Pastikan izin kamera diberikan di browser.', 'error');
      });
    });
  }

  function stopAbsenCamera() {
    if (html5QrAbsen && isScanningAbsen) {
      return html5QrAbsen.stop().then(() => {
        isScanningAbsen = false;
        btnStartAbsen.disabled = false;
        btnStopAbsen.disabled = true;
        absenLaserLine.style.display = 'none';
        absenStatusBadge.textContent = 'Kamera Berhenti';
        absenStatusBadge.className = 'badge-pill badge-yellow';
      }).catch(() => {});
    }
    return Promise.resolve();
  }

  // ==================== LOGIC TAB 2: PENJEMPUTAN PULANG ====================
  let html5QrJemput = null;
  let isScanningJemput = false;
  let jemputStep = 1; // 1 = Scan Siswa, 2 = Scan Ortu
  let activeSiswa = null;
  let lastScannedSiswa = null;
  let jemputCooldown = false;

  const jemputStatusBadge = document.getElementById('jemputStatusBadge') || {};
  const btnStartJemput = document.getElementById('btnStartJemput');
  const btnStopJemput = document.getElementById('btnStopJemput');
  const cameraSelectionJemput = document.getElementById('cameraSelectionJemput');
  const jemputLaserLine = document.getElementById('jemputLaserLine');
  const jemputScannerTitle = document.getElementById('jemputScannerTitle');
  const jemputScannerHint = document.getElementById('jemputScannerHint');
  const jemputManualHint = document.getElementById('jemputManualHint');
  const manualQrJemput = document.getElementById('manualQrJemput');
  const btnSubmitManualJemput = document.getElementById('btnSubmitManualJemput');

  const btnResetJemput = document.getElementById('btnResetJemput');
  const jemputAlertFeedback = document.getElementById('jemputAlertFeedback');

  const waitingListContainer = document.getElementById('waitingListContainer');
  const emptyWaitingMessage = document.getElementById('emptyWaitingMessage');
  const waitingCountBadge = document.getElementById('waitingCountBadge');
  const tabWaitingBadge = document.getElementById('tabWaitingBadge');

  const riwayatListContainer = document.getElementById('riwayatListContainer');
  const emptyRiwayatMessage = document.getElementById('emptyRiwayatMessage');
  const todayCountBadge = document.getElementById('todayCountBadge');

  function setJemputStep1(keepAlert = false) {
    jemputStep = 1;
    activeSiswa = null;
    jemputScannerTitle.textContent = 'Kamera Pemindai QR';
    jemputScannerHint.textContent = 'Buka kamera untuk langsung pindai QR Penjemput, atau klik "Scan Penjemputan" pada siswa';
    manualQrJemput.placeholder = 'Contoh: ORTU-TK-001 atau SISWA-TK-001...';
    jemputManualHint.textContent = 'Ketik kode QR Penjemput / Siswa lalu tekan Periksa.';

    btnResetJemput.style.display = 'none';
    if (!keepAlert) jemputAlertFeedback.style.display = 'none';

    jemputStatusBadge.textContent = isScanningJemput ? 'Memindai QR...' : 'Kamera Siap';
    jemputStatusBadge.className = isScanningJemput ? 'badge-pill badge-green' : 'badge-pill badge-yellow';
  }

  function setJemputStep2(siswa) {
    jemputStep = 2;
    activeSiswa = siswa;
    jemputScannerTitle.textContent = 'Kamera Pemindai (Orang Tua)';
    jemputScannerHint.textContent = 'Arahkan kamera ke QR Penjemput untuk ' + siswa.nama;
    manualQrJemput.placeholder = 'Ketik QR Code / ID Orang Tua...';
    jemputManualHint.textContent = 'Ketik kode QR penjemput lalu tekan Periksa.';

    btnResetJemput.style.display = 'inline-block';

    jemputStatusBadge.textContent = isScanningJemput ? 'Memindai Ortu...' : 'Siap Scan Ortu';
    jemputStatusBadge.className = isScanningJemput ? 'badge-pill badge-green' : 'badge-pill badge-yellow';
  }

  function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text == null ? '' : String(text);
    return div.innerHTML;
  }

  function syncPopupPenjemputMode(mode) {
    const ketGroup = document.getElementById('popupKetGroup');
    const ketInput = document.getElementById('popupInputJemputKet');
    if (mode === 'diwakilkan') {
      ketGroup.style.display = 'block';
      ketInput.required = true;
      if (ketInput.value.trim() === '-') ketInput.value = '';
      setTimeout(() => ketInput.focus(), 50);
    } else {
      ketGroup.style.display = 'none';
      ketInput.required = false;
      ketInput.value = '-';
    }
  }

  document.querySelectorAll('input[name="jenis_penjemput_popup"]').forEach(radio => {
    radio.addEventListener('change', function () {
      syncPopupPenjemputMode(this.value);
    });
  });

  function openKonfirmasiPenjemputanModal(penjemput, siswaList, sudahDijemputList = []) {
    document.getElementById('popupInputJemputOrtuId').value = penjemput.id_ortu_wali;
    document.getElementById('popupConfirmOrtuNama').textContent = penjemput.nama || '-';
    document.getElementById('popupConfirmOrtuTelp').textContent = 'No. Telepon: ' + (penjemput.no_telp || '-');

    const ortuRadio = document.querySelector('input[name="jenis_penjemput_popup"][value="ortu"]');
    if (ortuRadio) ortuRadio.checked = true;
    syncPopupPenjemputMode('ortu');

    const listContainer = document.getElementById('popupConfirmSiswaList');
    if (siswaList.length === 1) {
      const s = siswaList[0];
      listContainer.innerHTML = `
        <input type="hidden" name="id_siswa_list[]" value="${s.id_siswa}">
        <h4 style="font-weight: 800; color: #0f172a; margin-bottom: 2px; font-size: 18px;">${escapeHtml(s.nama)}</h4>
        <div style="font-size: 12.5px; color: #64748b;">NIS: ${escapeHtml(s.nis || '-')}</div>
      `;
    } else {
      listContainer.innerHTML = '<div style="font-size: 12px; font-weight: 600; color: #64748b; margin-bottom: 8px;">Pilih siswa yang dijemput:</div>' +
        siswaList.map((s, idx) => `
          <label style="display: flex; align-items: center; gap: 8px; padding: 7px 10px; margin-bottom: ${idx < siswaList.length - 1 ? '6px' : '0'}; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; cursor: pointer; text-align: left;">
            <input type="checkbox" name="id_siswa_list[]" value="${s.id_siswa}" checked>
            <div>
              <div style="font-size: 14px; font-weight: 700; color: #0f172a;">${escapeHtml(s.nama)}</div>
              <div style="font-size: 11.5px; color: #64748b;">NIS: ${escapeHtml(s.nis || '-')}</div>
            </div>
          </label>
        `).join('');
    }

    const alreadyNote = document.getElementById('popupConfirmAlreadyNote');
    if (sudahDijemputList && sudahDijemputList.length > 0) {
      const names = sudahDijemputList.map(item => `${escapeHtml(item.nama)} (${escapeHtml(item.waktu)})`).join(', ');
      alreadyNote.style.display = 'block';
      alreadyNote.innerHTML = 'Info: Siswa lain atas penjemput ini sudah dijemput hari ini: ' + names;
    } else {
      alreadyNote.style.display = 'none';
      alreadyNote.innerHTML = '';
    }

    $('#modalKonfirmasiPenjemputan').modal('show');
  }

  function handleJemputCode(code) {
    if (jemputCooldown || $('.modal.show').length > 0) return;
    jemputCooldown = true;
    setTimeout(() => { jemputCooldown = false; }, 1800);

    if (jemputStep === 1) {
      processJemputOtomatis(code);
    } else if (jemputStep === 2) {
      processJemputStep2Ortu(code);
    }
  }

  function processJemputOtomatis(kode) {
    jemputAlertFeedback.style.display = 'none';
    jemputStatusBadge.textContent = 'Memeriksa QR...';

    fetch(routeCekOtomatis, {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': csrfToken,
        'Accept': 'application/json'
      },
      body: JSON.stringify({ kode: kode })
    })
    .then(res => res.json())
    .then(data => {
      if (!data.success) {
        setAlertBox(jemputAlertFeedback, data.message || 'Kode QR tidak ditemukan.', 'error');
        showQrResultPopup('error', 'Scan QR Gagal', 'Kode QR Tidak Ditemukan', data.message || 'Kode QR tidak ditemukan di sistem.');
        jemputStatusBadge.textContent = 'Tidak Ditemukan';
        jemputStatusBadge.className = 'badge-pill badge-red';
        return;
      }

      if (data.type === 'ortu') {
        if (data.already_picked_up) {
          jemputStatusBadge.textContent = 'Sudah Dijemput';
          jemputStatusBadge.className = 'badge-pill badge-yellow';
          const namaSiswaList = (data.sudah_dijemput_list || []).map(i => i.nama).join(', ');
          showQrResultPopup('warning', 'Siswa Sudah Dijemput', namaSiswaList || (data.penjemput ? data.penjemput.nama : 'Sudah Dijemput'), data.message);
          return;
        }

        jemputStatusBadge.textContent = 'Penjemput Terdeteksi';
        jemputStatusBadge.className = 'badge-pill badge-green';
        openKonfirmasiPenjemputanModal(data.penjemput, data.siswa_list || [], data.sudah_dijemput_list || []);
        return;
      }

      if (data.type === 'siswa' && data.siswa) {
        if (data.already_picked_up) {
          jemputStatusBadge.textContent = 'Sudah Dijemput';
          jemputStatusBadge.className = 'badge-pill badge-yellow';
          showQrResultPopup('warning', 'Siswa Sudah Dijemput', data.siswa.nama, data.message);
          return;
        }

        lastScannedSiswa = data.siswa;

        fetch(routeAbsenSiswa, {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': csrfToken,
            'Accept': 'application/json'
          },
          body: JSON.stringify({ id_siswa: data.siswa.id_siswa })
        })
        .then(r => r.json())
        .then(resAbsen => {
          if (resAbsen.success && resAbsen.data && !resAbsen.already_exists) {
            addWaitingItemToDom(resAbsen.data);
          }
        })
        .catch(() => {});

        document.getElementById('popupSiswaNama').textContent = data.siswa.nama;
        document.getElementById('popupSiswaNis').textContent = data.siswa.nis || '-';
        document.getElementById('popupSiswaOrtu').textContent = data.siswa.nama_ortu || '-';
        document.getElementById('popupAlreadyNote').style.display = 'none';

        $('#modalScanSiswaBerhasil').modal('show');
        setJemputStep1(false);
      }
    })
    .catch(() => {
      setAlertBox(jemputAlertFeedback, 'Gagal menghubungi server.', 'error');
      showQrResultPopup('error', 'Scan QR Gagal', 'Koneksi Bermasalah', 'Gagal menghubungi server. Silakan coba lagi.');
    });
  }

  document.getElementById('btnPopupScanOrtu').addEventListener('click', function () {
    if (!lastScannedSiswa) return;
    $('#modalScanSiswaBerhasil').modal('hide');
    setJemputStep2(lastScannedSiswa);
    setAlertBox(jemputAlertFeedback, 'Siap memindai QR Orang Tua untuk menjemput <strong>' + lastScannedSiswa.nama + '</strong>.', 'success');
    if (!isScanningJemput) startJemputCamera();
  });

  $(document).on('click', '.btn-scan-ortu-waiting', function () {
    const siswaObj = {
      id_siswa: $(this).data('id'),
      nama: $(this).data('nama'),
      nis: $(this).data('nis'),
      jenis_kelamin: $(this).data('jk'),
      tahun_ajaran: $(this).data('ta'),
      id_ortu_wali: $(this).data('id-ortu'),
      nama_ortu: $(this).data('nama-ortu'),
      no_telp_ortu: $(this).data('telp-ortu')
    };

    setJemputStep2(siswaObj);
    setAlertBox(jemputAlertFeedback, 'Siap memindai QR Orang Tua untuk menjemput <strong>' + siswaObj.nama + '</strong>.', 'success');
    window.scrollTo({ top: 0, behavior: 'smooth' });
    if (!isScanningJemput) startJemputCamera();
  });

  function processJemputStep2Ortu(kodeOrtu) {
    if (!activeSiswa) return;
    jemputAlertFeedback.style.display = 'none';
    jemputStatusBadge.textContent = 'Memverifikasi Penjemput...';

    fetch(routeCekOrtu, {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': csrfToken,
        'Accept': 'application/json'
      },
      body: JSON.stringify({ id_siswa: activeSiswa.id_siswa, kode_ortu: kodeOrtu })
    })
    .then(res => res.json())
    .then(data => {
      if (data.already_picked_up) {
        jemputStatusBadge.textContent = 'Sudah Dijemput';
        jemputStatusBadge.className = 'badge-pill badge-yellow';
        showQrResultPopup('warning', 'Siswa Sudah Dijemput', data.siswa ? data.siswa.nama : activeSiswa.nama, data.message);
        setJemputStep1(false);
        return;
      }

      if (data.success && data.matched) {
        jemputStatusBadge.textContent = 'Penjemput Cocok!';
        jemputStatusBadge.className = 'badge-pill badge-green';
        openKonfirmasiPenjemputanModal(
          data.penjemput,
          [{
            id_siswa: activeSiswa.id_siswa,
            nama: activeSiswa.nama,
            nis: activeSiswa.nis || '-'
          }],
          []
        );
      } else {
        let mismatchHtml = '';
        if (data.penjemput) {
          mismatchHtml = 'QR Code terdeteksi atas nama <strong>' + data.penjemput.nama + '</strong>, namun orang tua terdaftar dari <strong>' + (data.siswa ? data.siswa.nama : 'siswa') + '</strong> adalah <strong>' + (data.siswa ? data.siswa.nama_ortu_sah : '-') + '</strong>.';
        } else {
          mismatchHtml = data.message || 'QR Code penjemput tidak terdaftar atau tidak cocok.';
        }
        setAlertBox(jemputAlertFeedback, mismatchHtml, 'error');
        jemputStatusBadge.textContent = 'Penjemput Tidak Cocok';
        jemputStatusBadge.className = 'badge-pill badge-red';
        showQrResultPopup('error', 'Verifikasi QR Penjemput Gagal', 'Penjemput Tidak Cocok!', mismatchHtml);
      }
    })
    .catch(() => {
      setAlertBox(jemputAlertFeedback, 'Gagal memverifikasi data penjemput.', 'error');
      showQrResultPopup('error', 'Scan QR Gagal', 'Koneksi Bermasalah', 'Gagal memverifikasi data penjemput. Silakan coba lagi.');
    });
  }

  function submitPenjemputanForm(formEl, btn, defaultBtnText) {
    const formData = new FormData(formEl);
    const hasStudents = formData.getAll('id_siswa_list[]').length > 0 || Boolean(formData.get('id_siswa'));
    if (!hasStudents) {
      alert('Pilih minimal satu siswa yang dijemput.');
      return;
    }

    btn.disabled = true;
    btn.textContent = 'Menyimpan...';

    fetch(routeSimpan, {
      method: 'POST',
      headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' },
      body: formData
    })
    .then(res => res.json())
    .then(data => {
      btn.disabled = false;
      btn.textContent = defaultBtnText;

      if (data.success && (data.items || data.data)) {
        const items = data.items || [data.data];
        $('#modalKonfirmasiPenjemputan').modal('hide');

        let feedbackHtml = '<i class="fa-solid fa-circle-check mr-1"></i> ' + escapeHtml(data.message);
        if (data.wa_url) {
          window.open(data.wa_url, '_blank', 'noopener');
          feedbackHtml += ' <a href="' + escapeHtml(data.wa_url) + '" target="_blank" rel="noopener" class="btn btn-sm btn-success font-weight-bold ml-2" style="border-radius: 6px; padding: 2px 10px; font-size: 11.5px;"><i class="fa-brands fa-whatsapp mr-1"></i> Kirim Notifikasi WA</a>';
        }

        setAlertBox(jemputAlertFeedback, feedbackHtml, 'success');
        items.forEach(item => {
          removeWaitingItemFromDom(item.id_siswa);
          addRiwayatItemToDom(item);
        });
        if (typeof window.showToast === 'function') {
          window.showToast(data.message, 'success');
        }
        setTimeout(() => setJemputStep1(true), 300);
      } else {
        setAlertBox(jemputAlertFeedback, data.message || 'Gagal menyimpan penjemputan.', 'error');
        showQrResultPopup('error', 'Gagal Menyimpan Penjemputan', 'Proses Gagal', data.message || 'Gagal menyimpan penjemputan.');
      }
    })
    .catch(() => {
      btn.disabled = false;
      btn.textContent = defaultBtnText;
      setAlertBox(jemputAlertFeedback, 'Terjadi kesalahan koneksi saat menyimpan.', 'error');
    });
  }

  document.getElementById('formPopupSimpanPenjemputan').addEventListener('submit', function (e) {
    e.preventDefault();
    submitPenjemputanForm(
      this,
      document.getElementById('btnPopupKonfirmasiPenjemputan'),
      'Konfirmasi & Simpan Penjemputan'
    );
  });

  function addWaitingItemToDom(item) {
    if (emptyWaitingMessage) emptyWaitingMessage.style.display = 'none';
    if (waitingListContainer.querySelector(`.waiting-item[data-id-siswa="${item.id_siswa}"]`)) return;

    const div = document.createElement('div');
    div.className = 'waiting-item';
    div.setAttribute('data-id-siswa', item.id_siswa);
    div.style.cssText = 'background: #fffbeb; border: 1px solid #fde68a; border-radius: 8px; padding: 10px 12px; display: flex; align-items: center; justify-content: space-between; gap: 10px;';
    div.innerHTML = `
      <div>
        <div style="font-size: 13px; font-weight: 700; color: #1e293b;">${item.nama}</div>
        <div style="font-size: 11px; color: #64748b;">NIS: ${item.nis || '-'}</div>
      </div>
      <div style="flex-shrink: 0;">
        <button type="button" class="btn btn-sm btn-success font-weight-bold btn-scan-ortu-waiting"
          style="border-radius: 7px; font-size: 11.5px; padding: 5px 12px;"
          data-id="${item.id_siswa}"
          data-nama="${item.nama}"
          data-nis="${item.nis || '-'}"
          data-jk="${item.jenis_kelamin || '-'}"
          data-ta="${item.tahun_ajaran || '-'}"
          data-id-ortu="${item.id_ortu_wali}"
          data-nama-ortu="${item.nama_ortu || '-'}"
          data-telp-ortu="${item.no_telp_ortu || '-'}">
          <i class="fa-solid fa-qrcode mr-1"></i> Scan Penjemputan
        </button>
      </div>
    `;
    waitingListContainer.prepend(div);

    const curr = parseInt(waitingCountBadge.textContent) || 0;
    waitingCountBadge.textContent = (curr + 1) + ' Menunggu';
    if (tabWaitingBadge) tabWaitingBadge.textContent = (curr + 1);
  }

  function removeWaitingItemFromDom(idSiswa) {
    const el = waitingListContainer.querySelector(`.waiting-item[data-id-siswa="${idSiswa}"]`);
    if (el) {
      el.remove();
      const curr = Math.max(0, (parseInt(waitingCountBadge.textContent) || 1) - 1);
      waitingCountBadge.textContent = curr + ' Menunggu';
      if (tabWaitingBadge) tabWaitingBadge.textContent = curr;
      if (curr === 0 && emptyWaitingMessage) emptyWaitingMessage.style.display = 'block';
    }
  }

  function addRiwayatItemToDom(item) {
    if (emptyRiwayatMessage) emptyRiwayatMessage.style.display = 'none';
    const ketTrim = (item.keterangan || '').trim();
    const penjemputTampil = (ketTrim !== '' && ketTrim !== '-') ? ketTrim : (item.nama_ortu || '-');
    const div = document.createElement('div');
    div.className = 'riwayat-item';
    div.style.cssText = 'background: #f8fafc; border: 1px solid var(--border-color); border-radius: 8px; padding: 10px 12px;';
    div.innerHTML = `
      <div style="font-size: 13px; font-weight: 700; color: #1e293b; margin-bottom: 4px;">${escapeHtml(item.nama_siswa)}</div>
      <div style="display: flex; align-items: center; justify-content: space-between; gap: 8px; flex-wrap: wrap;">
        <div style="font-size: 11.5px; color: #64748b;">
          Penjemput: <span style="color: #334155; font-weight: 600;">${escapeHtml(penjemputTampil)}</span>
        </div>
        <span class="badge-pill badge-green" style="font-size: 10.5px;">${escapeHtml(item.waktu)}</span>
      </div>
    `;
    riwayatListContainer.prepend(div);
    const curr = parseInt(todayCountBadge.textContent) || 0;
    todayCountBadge.textContent = (curr + 1) + ' Tercatat';
  }

  btnResetJemput.addEventListener('click', () => setJemputStep1(false));

  btnSubmitManualJemput.addEventListener('click', function () {
    const val = manualQrJemput.value.trim();
    if (val) {
      handleJemputCode(val);
      manualQrJemput.value = '';
    }
  });
  manualQrJemput.addEventListener('keypress', function (e) {
    if (e.key === 'Enter') btnSubmitManualJemput.click();
  });

  function startJemputCamera() {
    stopAbsenCamera().then(() => {
      html5QrJemput.start(
        { facingMode: cameraSelectionJemput.value || "environment" },
        { fps: 10, qrbox: { width: 220, height: 220 }, aspectRatio: 1.0 },
        (decodedText) => handleJemputCode(decodedText),
        () => {}
      ).then(() => {
        isScanningJemput = true;
        btnStartJemput.disabled = true;
        btnStopJemput.disabled = false;
        jemputLaserLine.style.display = 'block';
        jemputStatusBadge.textContent = jemputStep === 1 ? 'Memindai Siswa...' : 'Memindai Ortu...';
        jemputStatusBadge.className = 'badge-pill badge-green';
      }).catch((err) => {
        console.error(err);
        jemputStatusBadge.textContent = 'Kamera Ditolak';
        jemputStatusBadge.className = 'badge-pill badge-red';
        setAlertBox(jemputAlertFeedback, 'Tidak dapat mengakses kamera. Pastikan izin kamera diberikan di browser.', 'error');
      });
    });
  }

  function stopJemputCamera() {
    if (html5QrJemput && isScanningJemput) {
      return html5QrJemput.stop().then(() => {
        isScanningJemput = false;
        btnStartJemput.disabled = false;
        btnStopJemput.disabled = true;
        jemputLaserLine.style.display = 'none';
        jemputStatusBadge.textContent = 'Kamera Berhenti';
        jemputStatusBadge.className = 'badge-pill badge-yellow';
      }).catch(() => {});
    }
    return Promise.resolve();
  }

  // ==================== INISIALISASI HALAMAN ====================
  $(document).ready(function () {
    const tableAbsensi = $('#tableAbsensi').DataTable({
      language: {
        search: 'Cari:',
        lengthMenu: 'Tampilkan _MENU_ data',
        info: 'Menampilkan _START_ - _END_ dari _TOTAL_ siswa',
        infoEmpty: 'Tidak ada data',
        paginate: { first: 'Pertama', last: 'Terakhir', next: 'Berikutnya', previous: 'Sebelumnya' },
        zeroRecords: 'Siswa tidak ditemukan',
        emptyTable: 'Belum ada data siswa terdaftar.'
      },
      columnDefs: [{ orderable: false, targets: [0, 4] }],
      order: [[1, 'asc']],
      pageLength: 10
    });

    const selectedSiswaIds = new Set();

    function syncBulkAbsenBar() {
      const formBulk = $('#formBulkAbsen');
      const countEl = $('#bulkSelectedCount');
      const hiddenContainer = $('#bulkHiddenInputs');

      countEl.text(selectedSiswaIds.size);
      hiddenContainer.empty();

      if (selectedSiswaIds.size > 0) {
        formBulk.removeClass('d-none').addClass('d-flex');
        selectedSiswaIds.forEach(function (id) {
          hiddenContainer.append('<input type="hidden" name="id_siswa[]" value="' + id + '">');
        });
      } else {
        formBulk.removeClass('d-flex').addClass('d-none');
      }

      const visibleChecks = $('#tableAbsensi tbody .check-siswa-item');
      const allChecked = visibleChecks.length > 0 && visibleChecks.filter(':checked').length === visibleChecks.length;
      $('#checkAllSiswa').prop('checked', allChecked);
    }

    $('#checkAllSiswa').on('change', function () {
      const isChecked = $(this).is(':checked');
      $('#tableAbsensi tbody .check-siswa-item').each(function () {
        $(this).prop('checked', isChecked);
        const val = String($(this).val());
        if (isChecked) {
          selectedSiswaIds.add(val);
        } else {
          selectedSiswaIds.delete(val);
        }
      });
      syncBulkAbsenBar();
    });

    $(document).on('change', '.check-siswa-item', function () {
      const val = String($(this).val());
      if ($(this).is(':checked')) {
        selectedSiswaIds.add(val);
      } else {
        selectedSiswaIds.delete(val);
      }
      syncBulkAbsenBar();
    });

    tableAbsensi.on('draw.dt', function () {
      $('#tableAbsensi tbody .check-siswa-item').each(function () {
        $(this).prop('checked', selectedSiswaIds.has(String($(this).val())));
      });
      syncBulkAbsenBar();
    });

    // Keterangan hanya muncul (dan wajib) untuk status Izin / Sakit; opsional untuk Alpha
    function toggleEditKeterangan() {
      const status = $('#editAbsenStatus').val();
      const needKet = status === 'izin' || status === 'sakit';
      const showKet = needKet || status === 'alpha';
      $('#editAbsenKetGroup').toggle(showKet);
      $('#editAbsenKetRequired').toggle(needKet);
      $('#editAbsenKet').prop('required', needKet);
      if (!showKet) $('#editAbsenKet').val('');
    }

    function toggleBulkKeterangan() {
      const status = $('#bulkStatusSelect').val();
      const needKet = status === 'izin' || status === 'sakit';
      $('#bulkKeteranganInput').toggleClass('d-none', !needKet).prop('required', needKet);
      if (!needKet) $('#bulkKeteranganInput').val('');
    }

    $('#editAbsenStatus').on('change', toggleEditKeterangan);
    $('#bulkStatusSelect').on('change', toggleBulkKeterangan);

    $(document).on('click', '.btn-edit-absen', function () {
      $('#editAbsenSiswaId').val($(this).data('id'));
      $('#editAbsenSiswaNama').text($(this).data('nama'));
      $('#editAbsenStatus').val($(this).data('status'));
      $('#editAbsenKet').val($(this).data('ket') || '');
      toggleEditKeterangan();
    });

    // Init both scanner instances
    html5QrAbsen = new Html5Qrcode("readerAbsen");
    html5QrJemput = new Html5Qrcode("readerJemput");

    btnStartAbsen.addEventListener('click', startAbsenCamera);
    btnStopAbsen.addEventListener('click', stopAbsenCamera);
    cameraSelectionAbsen.addEventListener('change', () => {
      if (isScanningAbsen) stopAbsenCamera().then(() => startAbsenCamera());
    });

    btnStartJemput.addEventListener('click', startJemputCamera);
    btnStopJemput.addEventListener('click', stopJemputCamera);
    cameraSelectionJemput.addEventListener('change', () => {
      if (isScanningJemput) stopJemputCamera().then(() => startJemputCamera());
    });

    setJemputStep1();
  });
</script>
@endsection
