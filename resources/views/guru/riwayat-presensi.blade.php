@extends(auth()->check() && auth()->user()->role === 'admin' ? 'layouts.admin' : 'layouts.guru')

@section('title', 'Riwayat Presensi Kehadiran - ' . (auth()->check() && auth()->user()->role === 'admin' ? 'Portal Admin' : 'Portal Guru'))

@section('content')

  @php
    $routePrefix = request()->routeIs('admin.*') ? 'admin' : 'guru';
  @endphp

  <!-- Judul Halaman -->
  <div class="d-flex justify-content-between align-items-center flex-wrap" style="margin-bottom: 20px; gap: 12px;">
    <div>
      <h1 class="page-header-title">Riwayat Presensi Kehadiran</h1>
      <p class="page-header-sub mb-0">Catatan kehadiran harian siswa (Hadir, Izin, Sakit, Alpha).</p>
    </div>

    <div class="d-flex align-items-center flex-wrap" style="gap: 8px;">
      <a href="{{ route($routePrefix . '.absensi') }}" class="btn btn-outline-success" style="border-radius: 10px; font-size: 13px; font-weight: 700; padding: 8px 15px;">
        <i class="fas fa-arrow-left mr-1"></i> Kembali ke Presensi Kehadiran
      </a>
    </div>
  </div>

  <!-- Kartu Terpadu: Filter + Ringkasan + Export + Tabel Riwayat Presensi -->
  <div class="admin-card">
    <form id="formFilterRiwayat" action="{{ route($routePrefix . '.riwayat-presensi') }}" method="GET" class="row align-items-end pb-3 mb-3" style="gap: 10px 0; border-bottom: 1px solid #f1f5f9;">
      <div class="col-lg-3 col-sm-6">
        <label style="font-size: 12px; font-weight: 700; color: #475569; margin-bottom: 4px;">Semester</label>
        <select id="selectSemesterPresensi" name="semester" class="form-control" style="border-radius: 8px; font-size: 13px;">
          <option value="">-- Pilih Rentang Manual --</option>
          @foreach($semesterOptions ?? [] as $sem)
            <option value="{{ $sem['key'] }}" data-mulai="{{ $sem['mulai'] }}" data-selesai="{{ $sem['selesai'] }}" {{ ($semesterKey ?? '') === $sem['key'] ? 'selected' : '' }}>
              {{ $sem['label'] }}
            </option>
          @endforeach
        </select>
      </div>
      <div class="col-lg-2 col-sm-6">
        <label style="font-size: 12px; font-weight: 700; color: #475569; margin-bottom: 4px;">Dari Tanggal</label>
        <input type="date" id="inputTanggalMulai" name="tanggal_mulai" value="{{ $tanggalMulai }}" class="form-control" style="border-radius: 8px; font-size: 13px;">
      </div>
      <div class="col-lg-2 col-sm-6">
        <label style="font-size: 12px; font-weight: 700; color: #475569; margin-bottom: 4px;">Sampai Tanggal</label>
        <input type="date" id="inputTanggalSelesai" name="tanggal_selesai" value="{{ $tanggalSelesai }}" class="form-control" style="border-radius: 8px; font-size: 13px;">
      </div>
      <div class="col-lg-2 col-sm-6">
        <label style="font-size: 12px; font-weight: 700; color: #475569; margin-bottom: 4px;">Status Kehadiran</label>
        <select name="status" class="form-control" style="border-radius: 8px; font-size: 13px;">
          <option value="all" {{ $statusFilter === 'all' ? 'selected' : '' }}>Semua Status</option>
          <option value="hadir" {{ $statusFilter === 'hadir' ? 'selected' : '' }}>Hadir</option>
          <option value="izin" {{ $statusFilter === 'izin' ? 'selected' : '' }}>Izin</option>
          <option value="sakit" {{ $statusFilter === 'sakit' ? 'selected' : '' }}>Sakit</option>
          <option value="alpha" {{ $statusFilter === 'alpha' ? 'selected' : '' }}>Alpha</option>
        </select>
      </div>
      <div class="col-lg-3 col-sm-12 d-flex" style="gap: 8px;">
        <button type="submit" class="btn-brand-primary flex-fill justify-content-center" style="padding: 8px 14px; font-size: 13px;">
          <i class="fa-solid fa-filter"></i> Filter
        </button>
        <a href="{{ route($routePrefix . '.riwayat-presensi') }}" class="btn btn-outline-secondary font-weight-bold" style="border-radius: 10px; font-size: 13px; padding: 8px 14px;">
          Reset
        </a>
      </div>
    </form>

    <!-- Baris Ringkasan Status sejajar dengan Export -->
    <div class="d-flex justify-content-between align-items-center flex-wrap mb-3" style="gap: 10px;">
      <div id="riwayatStatusBadges" class="d-inline-flex flex-wrap align-items-center" style="gap: 10px; font-size: 12.5px; color: #64748b; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 5px 12px;">
        <span>Hadir: <strong style="color: #1e293b;">{{ $totalHadir }}</strong></span>
        <span style="color: #cbd5e1;">|</span>
        <span>Izin: <strong style="color: #1e293b;">{{ $totalIzin }}</strong></span>
        <span style="color: #cbd5e1;">|</span>
        <span>Sakit: <strong style="color: #1e293b;">{{ $totalSakit }}</strong></span>
        <span style="color: #cbd5e1;">|</span>
        <span>Alpha: <strong style="color: #1e293b;">{{ $totalAlpha }}</strong></span>
      </div>

      <div class="dropdown">
        <button class="btn btn-success dropdown-toggle font-weight-bold" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="border-radius: 8px; font-size: 12.5px; padding: 6px 14px;">
          Export
        </button>
        <div class="dropdown-menu dropdown-menu-right shadow-sm" style="border-radius: 10px;">
          <a class="dropdown-item btn-export-excel" href="#">Export Excel (.xlsx)</a>
          <a class="dropdown-item btn-export-pdf" href="#">Export PDF (.pdf)</a>
        </div>
      </div>
    </div>

    <div class="table-responsive" style="margin: 0 -8px;">
      <table id="tableRiwayatPresensi" class="custom-table" style="width:100%">
        <thead>
          <tr>
            <th style="width: 45px; text-align: center;">No</th>
            <th style="width: 120px;">Tanggal</th>
            <th>Nama Siswa</th>
            <th style="width: 100px; text-align: center;">Status</th>
            <th>Keterangan</th>
          </tr>
        </thead>
        <tbody>
          @foreach($riwayatList as $index => $item)
            <tr
              data-tanggal="{{ \Carbon\Carbon::parse($item->tanggal)->toDateString() }}"
              data-hari-tanggal="{{ \Carbon\Carbon::parse($item->tanggal)->locale('id')->translatedFormat('l, d F Y') }}"
              data-nama="{{ $item->siswa->nama ?? '-' }}"
              data-status="{{ ucfirst($item->status ?? '-') }}"
              data-keterangan="{{ $item->status === 'hadir' ? '-' : ($item->keterangan ?: '-') }}"
            >
              <td class="text-muted" style="text-align: center;">{{ $index + 1 }}</td>
              <td style="font-weight: 600; color: #334155; font-size: 12.5px;">
                {{ \Carbon\Carbon::parse($item->tanggal)->translatedFormat('d M Y') }}
              </td>
              <td>
                <div style="font-weight: 700; color: #1e293b; font-size: 13px;">{{ $item->siswa->nama ?? '-' }}</div>
                <div style="font-size: 11px; color: #64748b;">NIS: {{ $item->siswa->nis ?? '-' }}</div>
              </td>
              <td style="text-align: center;">
                @if($item->status === 'hadir')
                  <span class="badge-pill badge-green">Hadir</span>
                @elseif($item->status === 'izin')
                  <span class="badge-pill badge-blue">Izin</span>
                @elseif($item->status === 'sakit')
                  <span class="badge-pill badge-yellow">Sakit</span>
                @else
                  <span class="badge-pill badge-red">Alpha</span>
                @endif
              </td>
              <td class="text-muted" style="font-size: 12px;">
                {{ $item->status === 'hadir' ? '-' : ($item->keterangan ?: '-') }}
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>

@endsection

@section('scripts')
<script>
  $(document).ready(function() {
    $('#selectSemesterPresensi').on('change', function() {
      const opt = $(this).find('option:selected');
      const mulai = opt.data('mulai');
      const selesai = opt.data('selesai');
      if (mulai && selesai) {
        $('#inputTanggalMulai').val(mulai);
        $('#inputTanggalSelesai').val(selesai);
      }
    });

    $('#inputTanggalMulai, #inputTanggalSelesai').on('change', function() {
      $('#selectSemesterPresensi').val('');
    });

    const dtRiwayat = $('#tableRiwayatPresensi').DataTable({
      language: {
        search: 'Cari:',
        lengthMenu: 'Tampilkan _MENU_ data',
        info: 'Menampilkan _START_ sampai _END_ dari _TOTAL_ catatan',
        infoEmpty: 'Tidak ada catatan',
        infoFiltered: '(difilter dari _MAX_ total catatan)',
        paginate: {
          first: 'Pertama',
          last: 'Terakhir',
          next: 'Berikutnya',
          previous: 'Sebelumnya'
        },
        zeroRecords: 'Tidak ada catatan presensi yang cocok',
        emptyTable: 'Belum ada catatan riwayat presensi pada rentang tanggal ini.'
      },
      pageLength: 15,
      order: [[0, 'asc']]
    });

    if (typeof window.attachDtExport === 'function') {
      window.attachDtExport(dtRiwayat, {
        title: 'Daftar Hadir TK Harapan Bunda ({{ $tanggalMulai }} s.d. {{ $tanggalSelesai }})',
        filename: 'Daftar_Hadir_TK_Harapan_Bunda_{{ $tanggalMulai }}_{{ $tanggalSelesai }}',
        columns: [0, 1, 2, 3, 4],
        orientation: 'portrait',
        customPdf: function (dt, opts) {
          const rowNodes = dt.rows({ search: 'applied' }).nodes().toArray();
          if (rowNodes.length === 0) {
            if (typeof window.showToast === 'function') {
              window.showToast('Tidak ada data untuk diekspor.', 'info');
            }
            return;
          }

          // Kelompokkan data berdasarkan tanggal (1 tanggal = 1 halaman)
          const grouped = {};
          rowNodes.forEach(function (tr) {
            const tgl = tr.dataset.tanggal || '-';
            if (!grouped[tgl]) {
              grouped[tgl] = {
                hariTanggal: tr.dataset.hariTanggal || tgl,
                items: []
              };
            }
            grouped[tgl].items.push({
              nama: tr.dataset.nama || '-',
              status: tr.dataset.status || '-',
              keterangan: tr.dataset.keterangan || '-'
            });
          });

          const sortedDates = Object.keys(grouped).sort();
          const content = [];

          sortedDates.forEach(function (tgl, pageIndex) {
            const group = grouped[tgl];

            content.push({
              text: 'Daftar Hadir TK Harapan Bunda',
              style: 'docTitle',
              pageBreak: pageIndex > 0 ? 'before' : undefined
            });

            content.push({
              text: 'Hari, Tanggal: ' + group.hariTanggal,
              style: 'dateLabel'
            });

            const tableBody = [
              [
                { text: 'No', style: 'tblHeader', alignment: 'center' },
                { text: 'Nama Siswa', style: 'tblHeader' },
                { text: 'Status', style: 'tblHeader', alignment: 'center' },
                { text: 'Keterangan', style: 'tblHeader' }
              ]
            ];

            group.items.forEach(function (item, idx) {
              tableBody.push([
                { text: String(idx + 1), style: 'tblCell', alignment: 'center' },
                { text: item.nama, style: 'tblCell' },
                { text: item.status, style: 'tblCell', alignment: 'center' },
                { text: item.keterangan, style: 'tblCell' }
              ]);
            });

            content.push({
              table: {
                headerRows: 1,
                widths: [30, '*', 75, '*'],
                body: tableBody
              },
              layout: {
                fillColor: function () { return null; },
                hLineWidth: function () { return 0.7; },
                vLineWidth: function () { return 0.7; },
                hLineColor: function () { return '#000000'; },
                vLineColor: function () { return '#000000'; }
              }
            });
          });

          const docDefinition = {
            pageOrientation: 'portrait',
            pageSize: 'A4',
            pageMargins: [36, 36, 36, 36],
            content: content,
            styles: {
              docTitle: {
                fontSize: 14,
                bold: true,
                color: '#000000',
                alignment: 'center',
                margin: [0, 0, 0, 14]
              },
              dateLabel: {
                fontSize: 10,
                bold: false,
                color: '#000000',
                alignment: 'left',
                margin: [0, 0, 0, 8]
              },
              tblHeader: {
                bold: true,
                fontSize: 10,
                color: '#000000',
                margin: [4, 5, 4, 5]
              },
              tblCell: {
                fontSize: 9.5,
                color: '#000000',
                margin: [4, 4, 4, 4]
              }
            }
          };

          window.pdfMake.createPdf(docDefinition).download(opts.filename + '.pdf');
        }
      });
    }
  });
</script>
@endsection
