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
    <p class="page-header-sub mb-0">Ringkasan data siswa, kehadiran, dan penjemputan hari ini.</p>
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
        <span class="stat-sub-text">Pengguna Terdaftar</span>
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
            <h2 class="card-title-main">Kehadiran Hari Ini ({{ \Carbon\Carbon::today()->translatedFormat('d F Y') }})</h2>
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

    <!-- Penjemputan Hari Ini -->
    <div class="col-lg-6">
      <div class="admin-card h-100 mb-0">
        <div class="card-header-flex">
          <div>
            <h2 class="card-title-main">Penjemputan Hari Ini ({{ \Carbon\Carbon::today()->translatedFormat('d F Y') }})</h2>
            <div class="card-subtitle-small">Rekap penjemputan dan siswa yang belum dijemput</div>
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

        @if($siswaBelumDijemput->isEmpty())
          <div class="p-3 text-center" style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px; font-size: 13px; color: #64748b;">
            @if($sudahDijemputCount > 0)
              Semua siswa yang hadir hari ini sudah dijemput.
            @else
              Tidak ada siswa yang sedang menunggu penjemputan hari ini.
            @endif
          </div>
        @else
          <div style="font-size: 11.5px; font-weight: 700; color: #64748b; text-transform: uppercase; letter-spacing: 0.4px; margin-bottom: 6px;">
            Daftar Siswa Belum Dijemput ({{ $siswaBelumDijemput->count() }})
          </div>
          <div style="max-height: 170px; overflow-y: auto; padding-right: 4px;">
            @foreach($siswaBelumDijemput as $item)
              @php
                $ortu = $item->orangTua ?? ($item->siswa->orangTua ?? null);
              @endphp
              <div class="activity-row">
                <div>
                  <div style="font-weight: 700; color: #1e293b; font-size: 13px;">
                    {{ $item->siswa->nama ?? '-' }}
                    @if(!empty($item->siswa?->nis))
                      <span style="font-weight: 500; color: #64748b; font-size: 12px;">({{ $item->siswa->nis }})</span>
                    @endif
                  </div>
                  <div style="font-size: 12px; color: #64748b;">
                    Orang Tua / Wali: {{ $ortu->nama ?? '-' }}
                    @if(!empty($ortu?->no_telp))
                      • {{ $ortu->no_telp }}
                    @endif
                  </div>
                </div>
                <span class="badge-pill badge-yellow" style="white-space: nowrap;">Belum Dijemput</span>
              </div>
            @endforeach
          </div>
        @endif
      </div>
    </div>
  </div>

  <!-- ================= BARIS 3: AGENDA TERDEKAT & DISTRIBUSI SISWA ================= -->
  <div class="dash-grid-split">
    <!-- Kolom Kiri: Agenda Kalender Akademik Terdekat -->
    <div class="admin-card" style="margin-bottom: 0;">
      <div class="card-header-flex">
        <div>
          <h2 class="card-title-main">Agenda Terdekat Sekolah</h2>
          <div class="card-subtitle-small">Jadwal kegiatan belajar dan agenda sekolah</div>
        </div>
        <a href="{{ route('admin.sekolah', ['tab' => 'kalender']) }}" class="btn-link-action">Buka Kalender &rarr;</a>
      </div>

      <div class="agenda-list">
        @forelse($kegiatanTerdekat as $kegiatan)
          <div class="agenda-item">
            <div class="agenda-date-box">
              <span class="agenda-day">{{ \Carbon\Carbon::parse($kegiatan->tanggal)->format('d') }}</span>
              <span class="agenda-month">{{ \Carbon\Carbon::parse($kegiatan->tanggal)->locale('id')->isoFormat('MMM') }}</span>
            </div>
            <div class="agenda-info">
              <div class="agenda-title">{{ $kegiatan->judul_kegiatan }}</div>
              <div class="agenda-desc">{{ $kegiatan->keterangan ?? 'Kegiatan pembelajaran teragendakan' }}</div>
            </div>
            <span class="badge-pill badge-green">
              {{ $kegiatan->semester ? 'Semester ' . $kegiatan->semester : '-' }}
            </span>
          </div>
        @empty
          <div class="p-3 text-center" style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px; font-size: 13px; color: #64748b;">
            Belum ada agenda kalender akademik terdaftar.
          </div>
        @endforelse
      </div>
    </div>

    <!-- Kolom Kanan: Distribusi Siswa (Doughnut Chart) -->
    <div class="admin-card" style="margin-bottom: 0; display: flex; flex-direction: column; justify-content: space-between;">
      <div>
        <div class="card-header-flex">
          <div>
            <h2 class="card-title-main">Distribusi Siswa</h2>
            <div class="card-subtitle-small">Perbandingan jumlah siswa laki-laki dan perempuan</div>
          </div>
        </div>

        <div style="position: relative; height: 195px; display: flex; align-items: center; justify-content: center; margin: 10px 0;">
          <canvas id="studentsDonutChart"></canvas>
          <div class="donut-center-label">
            <div class="donut-sub">Total Siswa</div>
            <div class="donut-num">{{ $totalSiswa }}</div>
          </div>
        </div>
      </div>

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

      new Chart(ctxDonut, {
        type: 'doughnut',
        data: {
          labels: ['Laki-laki', 'Perempuan'],
          datasets: [{
            label: 'Distribusi Siswa',
            data: hasData ? [maleCount, femaleCount] : [0, 0],
            backgroundColor: ['#16a34a', '#86efac'],
            borderWidth: 2,
            borderColor: '#ffffff',
            hoverOffset: 4
          }]
        },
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
      });
    }
  });
</script>
@endsection
