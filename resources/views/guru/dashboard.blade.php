@extends('layouts.guru')

@section('title', 'Dashboard Guru - TK Harapan Bunda')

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
</style>
@endsection

@section('content')

  <!-- Judul Halaman & Tombol Akses Cepat -->
  <div class="d-flex justify-content-between align-items-center flex-wrap" style="margin-bottom: 20px; gap: 12px;">
    <div>
      <h1 class="page-header-title">Dashboard Guru</h1>
      <p class="page-header-sub mb-0">Ringkasan data siswa, presensi, dan penjemputan hari ini.</p>
    </div>

    <!-- Tombol Akses Cepat -->
    <div class="d-flex flex-wrap" style="gap: 8px;">
      <a href="{{ route('guru.absensi') }}" class="btn-brand-primary" style="padding: 9px 16px; font-size: 13px;">
        <i class="fas fa-clipboard-check"></i> Catat Presensi
      </a>
      <a href="{{ route('guru.absensi', ['tab' => 'penjemputan']) }}" class="btn btn-outline-success font-weight-bold" style="border-radius: 10px; padding: 8px 16px; font-size: 13px;">
        <i class="fas fa-qrcode mr-1"></i> Scan QR Penjemputan
      </a>
    </div>
  </div>

  <!-- ================= BARIS 1: KARTU SISWA ================= -->
  <div style="margin-bottom: 22px; max-width: 320px;">
    <a href="{{ route('guru.siswa') }}" class="stat-banner-card stat-card-green" style="text-decoration: none; color: inherit;">
      <div class="stat-text-side">
        <span class="stat-label-title">Siswa</span>
        <span class="stat-value-big">{{ $totalSiswa }}</span>
        <span class="stat-sub-text">Total Siswa Aktif &rarr;</span>
      </div>
    </a>
  </div>

  <!-- ================= BARIS 2: PRESENSI HARI INI & STATUS PENJEMPUTAN ================= -->
  <div class="row mb-4">
    <!-- Presensi Hari Ini (Ringkasan + Daftar Belum Presensi) -->
    <div class="col-lg-6 mb-4 mb-lg-0">
      <div class="admin-card h-100 mb-0">
        <div class="card-header-flex">
          <div>
            <h2 class="card-title-main">Presensi Hari Ini ({{ \Carbon\Carbon::today()->translatedFormat('d F Y') }})</h2>
            <div class="card-subtitle-small">Rekap kehadiran siswa hari ini</div>
          </div>
          <a href="{{ route('guru.absensi') }}" class="btn-link-action">Catat Sekarang &rarr;</a>
        </div>

        <!-- Ringkasan Hadir, Izin, Sakit, Alpa -->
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

        @if($siswaBelumAbsen->isEmpty())
          <div class="p-3 text-center" style="background: #f0fdf4; border: 1px solid #bbf7d0; border-radius: 10px; color: #166534; font-weight: 600; font-size: 13px;">
            <i class="fas fa-check-circle mr-1"></i> Semua presensi sudah tercatat
          </div>
        @else
          <div style="font-size: 11.5px; font-weight: 700; color: #64748b; text-transform: uppercase; letter-spacing: 0.4px; margin-bottom: 6px;">
            Belum Dicatat ({{ $siswaBelumAbsen->count() }} Siswa)
          </div>
          <div style="max-height: 165px; overflow-y: auto; padding-right: 4px;">
            @foreach($siswaBelumAbsen as $s)
              <div class="d-flex justify-content-between align-items-center py-2" style="border-bottom: 1px solid #f1f5f9;">
                <div>
                  <div style="font-weight: 700; color: #1e293b; font-size: 13px;">{{ $s->nama }}</div>
                  <div style="font-size: 11.5px; color: #64748b;">NIS: {{ $s->nis ?? '-' }}</div>
                </div>
                <span style="font-size: 11.5px; font-weight: 600; color: #64748b; background: #f1f5f9; padding: 4px 10px; border-radius: 6px;">Belum Absen</span>
              </div>
            @endforeach
          </div>
        @endif
      </div>
    </div>

    <!-- Status Penjemputan Hari Ini -->
    <div class="col-lg-6">
      <div class="admin-card h-100 mb-0">
        <div class="card-header-flex">
          <div>
            <h2 class="card-title-main">Status Penjemputan Hari Ini</h2>
            <div class="card-subtitle-small">Data kepulangan siswa hari ini</div>
          </div>
          <a href="{{ route('guru.absensi', ['tab' => 'penjemputan']) }}" class="btn-link-action">Kelola Penjemputan &rarr;</a>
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

        <div class="p-3" style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px;">
          <div style="font-size: 11.5px; font-weight: 700; color: #64748b; text-transform: uppercase; letter-spacing: 0.4px; margin-bottom: 6px;">
            Penjemput Terakhir Hari Ini
          </div>
          @if($penjemputanTerakhir)
            <div class="d-flex justify-content-between align-items-center flex-wrap" style="gap: 8px;">
              <div>
                <div style="font-weight: 700; color: #1e293b; font-size: 13.5px;">
                  {{ $penjemputanTerakhir->orangTua->nama ?? 'Orang Tua / Wali' }}
                </div>
                <div style="font-size: 12px; color: #64748b;">
                  Menjemput: <strong>{{ $penjemputanTerakhir->siswa->nama ?? '-' }}</strong>
                </div>
              </div>
              <div style="font-size: 12.5px; font-weight: 700; color: #1e293b; background: #ffffff; border: 1px solid #e2e8f0; padding: 4px 10px; border-radius: 8px;">
                <i class="far fa-clock mr-1 text-muted"></i> {{ \Carbon\Carbon::parse($penjemputanTerakhir->waktu)->format('H:i') }} WIB
              </div>
            </div>
          @else
            <div style="font-size: 13px; color: #64748b;">Belum ada penjemputan yang tercatat hari ini.</div>
          @endif
        </div>
      </div>
    </div>
  </div>

  <!-- ================= BARIS 3: AGENDA & DISTRIBUSI SISWA ================= -->
  <div class="dash-grid-split">
    
    <!-- Kolom Kiri: Agenda Kalender Akademik Mendatang -->
    <div class="admin-card" style="margin-bottom: 0;">
      <div class="card-header-flex">
        <div>
          <h2 class="card-title-main">Agenda Terdekat Sekolah</h2>
          <div class="card-subtitle-small">Jadwal kegiatan belajar dan peringatan hari besar</div>
        </div>
        <a href="{{ route('guru.kalender') }}" class="btn-link-action">Buka Kalender &rarr;</a>
      </div>

      <div class="agenda-list">
        @if($kegiatanTerdekat && $kegiatanTerdekat->count() > 0)
          @foreach($kegiatanTerdekat as $kegiatan)
            <div class="agenda-item">
              <div class="agenda-date-box">
                <span class="agenda-day">{{ \Carbon\Carbon::parse($kegiatan->tanggal_mulai)->format('d') }}</span>
                <span class="agenda-month">{{ \Carbon\Carbon::parse($kegiatan->tanggal_mulai)->locale('id')->isoFormat('MMM') }}</span>
              </div>
              <div class="agenda-info">
                <div class="agenda-title">{{ $kegiatan->judul_kegiatan }}</div>
                <div class="agenda-desc">{{ $kegiatan->keterangan ?? 'Kegiatan pembelajaran teragendakan' }}</div>
              </div>
              <span class="badge-pill {{ str_contains(strtolower($kegiatan->kategori ?? ''), 'libur') ? 'badge-yellow' : 'badge-green' }}">
                {{ $kegiatan->kategori ?? 'Kegiatan' }}
              </span>
            </div>
          @endforeach
        @else
          <div class="agenda-item">
            <div class="agenda-date-box">
              <span class="agenda-day">25</span>
              <span class="agenda-month">Okt</span>
            </div>
            <div class="agenda-info">
              <div class="agenda-title">Hari Sumpah Pemuda</div>
              <div class="agenda-desc">Libur Nasional — Seluruh KBM ditiadakan</div>
            </div>
            <span class="badge-pill badge-yellow">Libur</span>
          </div>

          <div class="agenda-item">
            <div class="agenda-date-box">
              <span class="agenda-day">10</span>
              <span class="agenda-month">Nov</span>
            </div>
            <div class="agenda-info">
              <div class="agenda-title">Hari Pahlawan</div>
              <div class="agenda-desc">Peringatan Hari Pahlawan di lingkungan sekolah</div>
            </div>
            <span class="badge-pill badge-yellow">Libur</span>
          </div>

          <div class="agenda-item">
            <div class="agenda-date-box">
              <span class="agenda-day">25</span>
              <span class="agenda-month">Nov</span>
            </div>
            <div class="agenda-info">
              <div class="agenda-title">Hari Guru Nasional</div>
              <div class="agenda-desc">Pentas kreativitas dan apresiasi murid untuk dewan guru</div>
            </div>
            <span class="badge-pill badge-green">Kegiatan</span>
          </div>
        @endif
      </div>
    </div>

    <!-- Kolom Kanan: Distribusi Siswa (Doughnut Chart) -->
    <div class="admin-card" style="margin-bottom: 0; display: flex; flex-direction: column; justify-content: space-between;">
      <div>
        <div class="card-header-flex">
          <div>
            <h2 class="card-title-main">Distribusi Siswa</h2>
            <div class="card-subtitle-small">Perbandingan jenis kelamin siswa aktif</div>
          </div>
        </div>

        <!-- Wadah Donut dengan label total di tengah -->
        <div style="position: relative; height: 195px; display: flex; align-items: center; justify-content: center; margin: 10px 0;">
          <canvas id="studentsDonutChart"></canvas>
          <div class="donut-center-label">
            <div class="donut-sub">Total Siswa</div>
            <div class="donut-num">{{ $totalSiswa }}</div>
          </div>
        </div>
      </div>

      <!-- Keterangan Jenis Kelamin -->
      <div class="gender-legend-wrap">
        <span class="gender-item">
          <span class="gender-dot" style="background: #16a34a;"></span>
          <span class="gender-text">Laki-laki ({{ $totalLakiLaki }})</span>
        </span>
        <span class="gender-item">
          <span class="gender-dot" style="background: #86efac;"></span>
          <span class="gender-text">Perempuan ({{ $totalPerempuan }})</span>
        </span>
      </div>
    </div>

  </div>

@endsection



@section('scripts')
<script>
  document.addEventListener('DOMContentLoaded', function () {
    const ctxDonut = document.getElementById('studentsDonutChart');
    if (ctxDonut) {
      const maleCount = {{ (int) $totalLakiLaki }};
      const femaleCount = {{ (int) $totalPerempuan }};
      const hasData = (maleCount + femaleCount) > 0;

      const data = {
        labels: [
          'Laki-laki',
          'Perempuan'
        ],
        datasets: [{
          label: 'Distribusi Siswa',
          data: hasData ? [maleCount, femaleCount] : [0, 0],
          backgroundColor: [
            '#16a34a',
            '#86efac'
          ],
          borderWidth: 2,
          borderColor: '#ffffff',
          hoverOffset: 4
        }]
      };

      const config = {
        type: 'doughnut',
        data: data,
        options: {
          responsive: true,
          maintainAspectRatio: false,
          cutout: '72%',
          plugins: {
            legend: { display: false },
            tooltip: {
              backgroundColor: '#1e293b',
              padding: 10,
              cornerRadius: 8,
              callbacks: {
                label: function (context) {
                  return ' ' + context.label + ': ' + context.raw + ' Siswa';
                }
              }
            }
          }
        }
      };

      new Chart(ctxDonut, config);
    }
  });
</script>
@endsection
