@extends('layouts.admin')

@section('title', 'Dashboard Admin - TK Harapan Bunda')

@section('styles')
<style>
  .presensi-mini-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 10px;
    margin-bottom: 14px;
  }

  @media (max-width: 575.98px) {
    .presensi-mini-grid {
      grid-template-columns: repeat(2, 1fr);
    }
  }

  .activity-row {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 12px;
    padding: 10px 0;
    border-bottom: 1px solid #f1f5f9;
  }

  .activity-row:last-child {
    border-bottom: none;
    padding-bottom: 0;
  }
</style>
@endsection

@section('content')

  <!-- Judul Halaman -->
  <div style="margin-bottom: 22px;">
    <h1 class="page-header-title">Dashboard Admin</h1>
    <p class="page-header-sub mb-0">Ringkasan data utama, presensi, dan keamanan penjemputan hari ini.</p>
  </div>

  <!-- ================= BARIS 1: 3 KARTU UTAMA (SISWA, ORANG TUA, PENGGUNA) ================= -->
  <div class="dash-grid-top">
    <div class="stat-banner-card stat-card-green">
      <div class="stat-text-side">
        <span class="stat-label-title">Siswa</span>
        <span class="stat-value-big">{{ $totalSiswa }}</span>
        <span class="stat-sub-text">Total Siswa Aktif</span>
      </div>
    </div>

    <div class="stat-banner-card stat-card-green">
      <div class="stat-text-side">
        <span class="stat-label-title">Orang Tua / Wali</span>
        <span class="stat-value-big">{{ $totalOrangTua }}</span>
        <span class="stat-sub-text">Orang Tua Terdaftar</span>
      </div>
    </div>

    <div class="stat-banner-card stat-card-green">
      <div class="stat-text-side">
        <span class="stat-label-title">Pengguna</span>
        <span class="stat-value-big">{{ $totalPengguna }}</span>
        <span class="stat-sub-text">{{ $totalAdmin }} Admin &bull; {{ $totalGuruAkun }} Guru</span>
      </div>
    </div>
  </div>

  <!-- ================= BARIS 2: PRESENSI HARI INI & PENJEMPUTAN + KONTROL KEAMANAN ================= -->
  <div class="row mb-4">
    <!-- Ringkasan Kehadiran Hari Ini -->
    <div class="col-lg-6 mb-4 mb-lg-0">
      <div class="admin-card h-100 mb-0">
        <div class="card-header-flex">
          <div>
            <h2 class="card-title-main">Presensi Hari Ini ({{ \Carbon\Carbon::today()->translatedFormat('d F Y') }})</h2>
            <div class="card-subtitle-small">Rekap kehadiran siswa hari ini</div>
          </div>
          <a href="{{ route('admin.riwayat-presensi') }}" class="btn-link-action">Lihat Riwayat &rarr;</a>
        </div>

        <div class="presensi-mini-grid">
          <div class="p-2 text-center" style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px;">
            <div style="font-size: 11.5px; font-weight: 700; color: #64748b;">Hadir</div>
            <div style="font-size: 20px; font-weight: 800; color: #1e293b; line-height: 1.25;">{{ $hadirHariIni }}</div>
          </div>
          <div class="p-2 text-center" style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px;">
            <div style="font-size: 11.5px; font-weight: 700; color: #64748b;">Izin</div>
            <div style="font-size: 20px; font-weight: 800; color: #1e293b; line-height: 1.25;">{{ $izinHariIni }}</div>
          </div>
          <div class="p-2 text-center" style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px;">
            <div style="font-size: 11.5px; font-weight: 700; color: #64748b;">Sakit</div>
            <div style="font-size: 20px; font-weight: 800; color: #1e293b; line-height: 1.25;">{{ $sakitHariIni }}</div>
          </div>
          <div class="p-2 text-center" style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px;">
            <div style="font-size: 11.5px; font-weight: 700; color: #64748b;">Alpa</div>
            <div style="font-size: 20px; font-weight: 800; color: #1e293b; line-height: 1.25;">{{ $alphaHariIni }}</div>
          </div>
        </div>

        @if($belumPresensiCount === 0)
          <div class="p-3 text-center" style="background: #f0fdf4; border: 1px solid #bbf7d0; border-radius: 10px; color: #166534; font-weight: 600; font-size: 13px;">
            <i class="fas fa-check-circle mr-1"></i> Semua presensi siswa hari ini sudah tercatat
          </div>
        @else
          <div class="p-3 d-flex justify-content-between align-items-center" style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px; font-size: 13px; color: #475569;">
            <span>Siswa belum dicatat presensinya hari ini</span>
            <strong style="color: #1e293b;">{{ $belumPresensiCount }} Siswa</strong>
          </div>
        @endif
      </div>
    </div>

    <!-- Status Penjemputan Hari Ini + Konfirmasi Manual (Kontrol Keamanan) -->
    <div class="col-lg-6">
      <div class="admin-card h-100 mb-0">
        <div class="card-header-flex">
          <div>
            <h2 class="card-title-main">Status Penjemputan Hari Ini</h2>
            <div class="card-subtitle-small">Data kepulangan dan kontrol konfirmasi manual</div>
          </div>
          <a href="{{ route('admin.absensi', ['tab' => 'penjemputan']) }}" class="btn-link-action">Buka Penjemputan &rarr;</a>
        </div>

        <div class="row mb-3">
          <div class="col-6">
            <div class="p-3" style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px;">
              <div style="font-size: 12px; font-weight: 700; color: #64748b;">Sudah Dijemput</div>
              <div style="font-size: 24px; font-weight: 800; color: #1e293b; line-height: 1.2; margin-top: 4px;">{{ $sudahDijemputCount }}</div>
            </div>
          </div>
          <div class="col-6">
            <div class="p-3" style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px;">
              <div style="font-size: 12px; font-weight: 700; color: #64748b;">Belum Dijemput</div>
              <div style="font-size: 24px; font-weight: 800; color: #1e293b; line-height: 1.2; margin-top: 4px;">{{ $belumDijemputCount }}</div>
            </div>
          </div>
        </div>

        <!-- Kontrol Keamanan: Penjemputan Dikonfirmasi Manual -->
        <div class="p-3" style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px;">
          <div class="d-flex justify-content-between align-items-center mb-2">
            <span style="font-size: 11.5px; font-weight: 700; color: #64748b; text-transform: uppercase; letter-spacing: 0.4px;">
              Konfirmasi Manual Hari Ini
            </span>
            <strong style="font-size: 12.5px; color: {{ $penjemputanManual->count() > 0 ? '#b45309' : '#166534' }};">
              {{ $penjemputanManual->count() }} Kasus
            </strong>
          </div>

          @if($penjemputanManual->isEmpty())
            <div style="font-size: 12.5px; color: #64748b;">
              Tidak ada penjemputan manual hari ini. Seluruh verifikasi berjalan melalui QR Code.
            </div>
          @else
            <div style="max-height: 115px; overflow-y: auto;">
              @foreach($penjemputanManual as $pm)
                <div class="d-flex justify-content-between align-items-center py-1" style="border-top: 1px solid #e2e8f0; font-size: 12.5px;">
                  <div>
                    <strong style="color: #1e293b;">{{ $pm->siswa->nama ?? '-' }}</strong>
                    <span class="text-muted">({{ $pm->orangTua->nama ?? 'Penjemput' }})</span>
                    <div style="font-size: 11.5px; color: #64748b;">Petugas: {{ $pm->user->nama ?? '-' }}</div>
                  </div>
                  <span style="font-weight: 700; color: #1e293b; white-space: nowrap;">
                    {{ \Carbon\Carbon::parse($pm->waktu)->format('H:i') }} WIB
                  </span>
                </div>
              @endforeach
            </div>
          @endif
        </div>
      </div>
    </div>
  </div>

  <!-- ================= BARIS 3: REKAP KEHADIRAN MINGGUAN (ANGKA) & LOG AKTIVITAS TERBARU ================= -->
  <div class="row">
    <!-- Rekap Kehadiran 7 Hari Terakhir (Angka) -->
    <div class="col-lg-6 mb-4 mb-lg-0">
      <div class="admin-card h-100 mb-0">
        <div class="card-header-flex">
          <div>
            <h2 class="card-title-main">Rekap Kehadiran Mingguan</h2>
            <div class="card-subtitle-small">Ringkasan presensi 7 hari terakhir</div>
          </div>
        </div>

        <div class="row mb-3">
          <div class="col-4">
            <div class="p-2 text-center" style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px;">
              <div style="font-size: 11.5px; font-weight: 700; color: #64748b;">Total Hadir</div>
              <div style="font-size: 20px; font-weight: 800; color: #1e293b; line-height: 1.25;">{{ array_sum($weeklyHadir) }}</div>
            </div>
          </div>
          <div class="col-4">
            <div class="p-2 text-center" style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px;">
              <div style="font-size: 11.5px; font-weight: 700; color: #64748b;">Izin / Sakit</div>
              <div style="font-size: 20px; font-weight: 800; color: #1e293b; line-height: 1.25;">{{ array_sum($weeklyIzinSakit) }}</div>
            </div>
          </div>
          <div class="col-4">
            <div class="p-2 text-center" style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px;">
              <div style="font-size: 11.5px; font-weight: 700; color: #64748b;">Alpa</div>
              <div style="font-size: 20px; font-weight: 800; color: #1e293b; line-height: 1.25;">{{ array_sum($weeklyAlpa) }}</div>
            </div>
          </div>
        </div>

        <div class="table-responsive">
          <table class="custom-table mb-0" style="width: 100%; font-size: 12.5px;">
            <thead>
              <tr>
                <th>Hari / Tanggal</th>
                <th style="text-align: center;">Hadir</th>
                <th style="text-align: center;">Izin / Sakit</th>
                <th style="text-align: center;">Alpa</th>
              </tr>
            </thead>
            <tbody>
              @foreach($weeklyLabels as $idx => $label)
                <tr>
                  <td style="font-weight: 600; color: #334155;">{{ $label }}</td>
                  <td style="text-align: center; font-weight: 700; color: #1e293b;">{{ $weeklyHadir[$idx] ?? 0 }}</td>
                  <td style="text-align: center; font-weight: 600; color: #475569;">{{ $weeklyIzinSakit[$idx] ?? 0 }}</td>
                  <td style="text-align: center; font-weight: 600; color: #475569;">{{ $weeklyAlpa[$idx] ?? 0 }}</td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <!-- Log Aktivitas Terbaru -->
    <div class="col-lg-6">
      <div class="admin-card h-100 mb-0">
        <div class="card-header-flex">
          <div>
            <h2 class="card-title-main">Log Aktivitas Terbaru</h2>
            <div class="card-subtitle-small">Catatan presensi dan penjemputan terkini</div>
          </div>
        </div>

        @if($aktivitasTerbaru->isEmpty())
          <div class="text-muted py-4 text-center" style="font-size: 13px;">
            Belum ada aktivitas presensi atau penjemputan yang tercatat.
          </div>
        @else
          <div style="max-height: 310px; overflow-y: auto; padding-right: 4px;">
            @foreach($aktivitasTerbaru as $log)
              <div class="activity-row">
                <div>
                  <div style="font-weight: 700; color: #1e293b; font-size: 13px;">
                    {{ $log['judul'] }}
                    @if($log['is_manual'])
                      <span class="badge-pill badge-yellow ml-1" style="font-size: 10px; padding: 2px 7px;">Manual</span>
                    @endif
                  </div>
                  <div style="font-size: 12px; color: #64748b;">{{ $log['detail'] }}</div>
                  <div style="font-size: 11px; color: #94a3b8; margin-top: 2px;">Petugas: {{ $log['petugas'] }}</div>
                </div>
                <div style="font-size: 11.5px; font-weight: 600; color: #64748b; white-space: nowrap;">
                  {{ $log['waktu'] }}
                </div>
              </div>
            @endforeach
          </div>
        @endif
      </div>
    </div>
  </div>

@endsection
