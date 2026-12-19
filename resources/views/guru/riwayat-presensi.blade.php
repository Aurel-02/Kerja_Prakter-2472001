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

  <!-- Kartu Terpadu: Filter + Ringkasan + Export + Tabel -->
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
        <select id="selectStatusPresensi" name="status" class="form-control" style="border-radius: 8px; font-size: 13px;">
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
        <span>Hadir: <strong id="badgeTotalHadir" style="color: #1e293b;">{{ $totalHadir }}</strong></span>
        <span style="color: #cbd5e1;">|</span>
        <span>Izin: <strong id="badgeTotalIzin" style="color: #1e293b;">{{ $totalIzin }}</strong></span>
        <span style="color: #cbd5e1;">|</span>
        <span>Sakit: <strong id="badgeTotalSakit" style="color: #1e293b;">{{ $totalSakit }}</strong></span>
        <span style="color: #cbd5e1;">|</span>
        <span>Alpha: <strong id="badgeTotalAlpha" style="color: #1e293b;">{{ $totalAlpha }}</strong></span>
      </div>

      <div class="d-flex align-items-center" style="gap: 8px;">
        <button type="button" class="btn btn-outline-success font-weight-bold" data-toggle="modal" data-target="#modalRekapBulanan" style="border-radius: 8px; font-size: 12.5px; padding: 6px 14px;">
          Unduh Rekap Bulanan
        </button>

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
              <td style="color: #334155; font-size: 13px;">
                {{ \Carbon\Carbon::parse($item->tanggal)->translatedFormat('d M Y') }}
              </td>
              <td>
                <div style="color: #334155; font-size: 13px;">{{ $item->siswa->nama ?? '-' }}</div>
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

  <!-- Modal Export Rekap Bulanan -->
  <div class="modal fade" id="modalRekapBulanan" tabindex="-1" role="dialog" aria-labelledby="modalRekapBulananLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
      <div class="modal-content" style="border-radius: 12px; border: 1px solid #e2e8f0;">
        <div class="modal-header" style="border-bottom: 1px solid #f1f5f9;">
          <h5 class="modal-title font-weight-bold" id="modalRekapBulananLabel" style="font-size: 16px; color: #1e293b;">
            Export Rekap Bulanan
          </h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Tutup">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <div class="row" style="gap: 12px 0;">
            <div class="col-sm-6">
              <label for="inputBulanMulaiRekap" style="font-size: 13px; font-weight: 700; color: #475569;">Dari Bulan</label>
              <input type="month" id="inputBulanMulaiRekap" class="form-control" value="{{ now()->format('Y-m') }}" required style="border-radius: 8px; font-size: 13.5px;">
            </div>
            <div class="col-sm-6">
              <label for="inputBulanSelesaiRekap" style="font-size: 13px; font-weight: 700; color: #475569;">Sampai Bulan</label>
              <input type="month" id="inputBulanSelesaiRekap" class="form-control" value="{{ now()->format('Y-m') }}" required style="border-radius: 8px; font-size: 13.5px;">
            </div>
          </div>
          <small class="text-muted d-block mt-2" style="font-size: 12px;">
            Setiap bulan akan dicetak pada halaman PDF / sheet Excel terpisah.
          </small>
        </div>
        <div class="modal-footer" style="border-top: 1px solid #f1f5f9; gap: 8px;">
          <button type="button" class="btn btn-outline-secondary font-weight-bold" data-dismiss="modal" style="border-radius: 8px; font-size: 13px;">Batal</button>
          <button type="button" id="btnModalRekapPdf" class="btn btn-danger font-weight-bold" style="border-radius: 8px; font-size: 13px;">
            Export PDF
          </button>
          <button type="button" id="btnModalRekapExcel" class="btn btn-success font-weight-bold" style="border-radius: 8px; font-size: 13px;">
            Export Excel
          </button>
        </div>
      </div>
    </div>
  </div>

@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/exceljs@4.4.0/dist/exceljs.min.js"></script>
<script>
  $(document).ready(function() {
    const serverMulai = '{{ $tanggalMulai }}';
    const serverSelesai = '{{ $tanggalSelesai }}';
    const serverStatus = '{{ $statusFilter }}';

    function matchesPresensiFilter(tr) {
      if (!tr || !tr.dataset) return true;
      const tgl = tr.dataset.tanggal || '';
      const rowStatus = (tr.dataset.status || '').toLowerCase();
      const mulai = $('#inputTanggalMulai').val() || '';
      const selesai = $('#inputTanggalSelesai').val() || '';
      const status = ($('#selectStatusPresensi').val() || 'all').toLowerCase();

      if (mulai && tgl && tgl < mulai) return false;
      if (selesai && tgl && tgl > selesai) return false;
      if (status !== 'all' && rowStatus !== status) return false;
      return true;
    }

    if ($.fn.dataTable && $.fn.dataTable.ext && Array.isArray($.fn.dataTable.ext.search)) {
      $.fn.dataTable.ext.search.push(function(settings, data, dataIndex) {
        if (!settings || !settings.nTable || settings.nTable.id !== 'tableRiwayatPresensi') {
          return true;
        }
        const tr = settings.aoData && settings.aoData[dataIndex] ? settings.aoData[dataIndex].nTr : null;
        return matchesPresensiFilter(tr);
      });
    }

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

    function refreshStatusBadges() {
      const visibleRows = dtRiwayat.rows({ search: 'applied' }).nodes().toArray();
      let hadir = 0, izin = 0, sakit = 0, alpha = 0;
      visibleRows.forEach(function(tr) {
        const st = (tr.dataset.status || '').toLowerCase();
        if (st === 'hadir') hadir++;
        else if (st === 'izin') izin++;
        else if (st === 'sakit') sakit++;
        else if (st === 'alpha') alpha++;
      });
      $('#badgeTotalHadir').text(hadir);
      $('#badgeTotalIzin').text(izin);
      $('#badgeTotalSakit').text(sakit);
      $('#badgeTotalAlpha').text(alpha);
    }

    $('#selectSemesterPresensi').on('change', function() {
      const opt = $(this).find('option:selected');
      const mulai = opt.data('mulai');
      const selesai = opt.data('selesai');
      if (mulai && selesai) {
        $('#inputTanggalMulai').val(mulai);
        $('#inputTanggalSelesai').val(selesai);
        $('#formFilterRiwayat').submit();
      }
    });

    $('#inputTanggalMulai, #inputTanggalSelesai').on('change', function() {
      $('#selectSemesterPresensi').val('');
      const mulai = $('#inputTanggalMulai').val() || '';
      const selesai = $('#inputTanggalSelesai').val() || '';
      if (mulai && selesai && mulai <= selesai) {
        if (mulai < serverMulai || selesai > serverSelesai) {
          $('#formFilterRiwayat').submit();
          return;
        }
      }
      dtRiwayat.draw();
      refreshStatusBadges();
    });

    $('#selectStatusPresensi').on('change', function() {
      if (serverStatus !== 'all') {
        $('#formFilterRiwayat').submit();
        return;
      }
      dtRiwayat.draw();
      refreshStatusBadges();
    });

    if (dtRiwayat && typeof window.attachDtExport === 'function') {
      window.attachDtExport(dtRiwayat, {
        title: 'Daftar Hadir TK Harapan Bunda ({{ $tanggalMulai }} s.d. {{ $tanggalSelesai }})',
        filename: 'Daftar_Hadir_TK_Harapan_Bunda_{{ $tanggalMulai }}_{{ $tanggalSelesai }}',
        getTitle: function() {
          const m = $('#inputTanggalMulai').val() || serverMulai;
          const s = $('#inputTanggalSelesai').val() || serverSelesai;
          return 'Daftar Hadir TK Harapan Bunda (' + m + ' s.d. ' + s + ')';
        },
        getFilename: function() {
          const m = $('#inputTanggalMulai').val() || serverMulai;
          const s = $('#inputTanggalSelesai').val() || serverSelesai;
          return 'Daftar_Hadir_TK_Harapan_Bunda_' + m + '_' + s;
        },
        columns: [0, 1, 2, 3, 4],
        orientation: 'portrait',
        customExcel: function (dt, opts) {
          if (typeof window.exportExcelSheetsByDate === 'function') {
            window.exportExcelSheetsByDate({
              rowNodes: dt.rows({ search: 'applied' }).nodes().toArray(),
              filterFn: matchesPresensiFilter,
              sheetTitle: 'Daftar Hadir TK Harapan Bunda',
              headers: ['No', 'Nama Siswa', 'Status', 'Keterangan'],
              mapRow: function (tr, idx) {
                return [
                  idx + 1,
                  tr.dataset.nama || '-',
                  tr.dataset.status || '-',
                  tr.dataset.keterangan || '-'
                ];
              },
              filename: opts.filename
            });
          }
        },
        customPdf: function (dt, opts) {
          const rowNodes = dt.rows({ search: 'applied' }).nodes().toArray().filter(matchesPresensiFilter);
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

    const routeRekapBulanan = "{{ route($routePrefix . '.riwayat-presensi.rekap-bulanan') }}";

    function buildRekapFilename(months, ext) {
      const first = months[0];
      const last = months[months.length - 1];
      if (months.length === 1) {
        return 'Rekap_Absensi_Bulanan_' + first.bulan_nama + '_' + first.tahun + '.' + ext;
      }
      return 'Rekap_Absensi_Bulanan_' + first.bulan_nama + '_' + first.tahun + '_sd_' + last.bulan_nama + '_' + last.tahun + '.' + ext;
    }

    function fetchRekapBulananByMonthInput() {
      const mulai = ($('#inputBulanMulaiRekap').val() || '').trim();
      const selesai = ($('#inputBulanSelesaiRekap').val() || '').trim();
      const ymPattern = /^\d{4}-\d{2}$/;
      if (!ymPattern.test(mulai) || !ymPattern.test(selesai)) {
        return Promise.reject(new Error('Silakan pilih rentang Dari Bulan dan Sampai Bulan terlebih dahulu.'));
      }
      const url = routeRekapBulanan
        + '?bulan_mulai=' + encodeURIComponent(mulai)
        + '&bulan_selesai=' + encodeURIComponent(selesai);

      return fetch(url, { headers: { 'Accept': 'application/json' } })
        .then(function (res) {
          if (!res.ok) throw new Error('Gagal mengambil data rekap bulanan.');
          return res.json();
        })
        .then(function (data) {
          if (!data || !data.success || !Array.isArray(data.months) || data.months.length === 0) {
            throw new Error('Data rekap bulanan tidak tersedia.');
          }
          return data.months;
        });
    }

    function exportRekapBulananPdf(months) {
      if (typeof window.pdfMake === 'undefined') {
        if (typeof window.showToast === 'function') {
          window.showToast('Library PDF belum termuat. Periksa koneksi internet.', 'error');
        }
        return;
      }

      const content = [];

      months.forEach(function (m, pageIdx) {
        const daysCount = Number(m.days_in_month) || (m.rows && m.rows[0] && m.rows[0].days ? m.rows[0].days.length : 31);
        const lastColIdx = 3 + daysCount + 3;
        const dayWidths = [];
        for (let d = 1; d <= daysCount; d++) dayWidths.push(14);

        const headerRow1 = [
          { text: 'NO', rowSpan: 2, style: 'rekapTh', alignment: 'center', margin: [0, 6, 0, 0] },
          { text: 'NAMA', rowSpan: 2, style: 'rekapTh', alignment: 'center', margin: [0, 6, 0, 0] },
          { text: 'L/P', rowSpan: 2, style: 'rekapTh', alignment: 'center', margin: [0, 6, 0, 0] },
          { text: 'TANGGAL', colSpan: daysCount, style: 'rekapTh', alignment: 'center' }
        ];
        for (let i = 0; i < daysCount - 1; i++) headerRow1.push({});
        headerRow1.push(
          { text: 'S', rowSpan: 2, style: 'rekapTh', alignment: 'center', margin: [0, 6, 0, 0] },
          { text: 'I', rowSpan: 2, style: 'rekapTh', alignment: 'center', margin: [0, 6, 0, 0] },
          { text: 'A', rowSpan: 2, style: 'rekapTh', alignment: 'center', margin: [0, 6, 0, 0] },
          { text: 'Ket', rowSpan: 2, style: 'rekapTh', alignment: 'center', margin: [0, 6, 0, 0] }
        );

        const headerRow2 = [{}, {}, {}];
        for (let d = 1; d <= daysCount; d++) {
          headerRow2.push({ text: String(d), style: 'rekapDayTh', alignment: 'center' });
        }
        headerRow2.push({}, {}, {}, {});

        const tableBody = [headerRow1, headerRow2];

        (m.rows || []).forEach(function (r) {
          const rowCells = [
            { text: String(r.no), style: 'rekapTd', alignment: 'center' },
            { text: r.nama || '-', style: 'rekapTd', alignment: 'left' },
            { text: r.lp || '-', style: 'rekapTd', alignment: 'center' }
          ];
          const dayMarks = (r.days || []).slice(0, daysCount);
          while (dayMarks.length < daysCount) dayMarks.push('');
          dayMarks.forEach(function (mark) {
            rowCells.push({
              text: mark || '',
              style: mark === '.' ? 'rekapDotTd' : 'rekapTd',
              alignment: 'center'
            });
          });
          rowCells.push(
            { text: String(r.s ?? 0), style: 'rekapTd', alignment: 'center' },
            { text: String(r.i ?? 0), style: 'rekapTd', alignment: 'center' },
            { text: String(r.a ?? 0), style: 'rekapTd', alignment: 'center' },
            { text: '', style: 'rekapTd', alignment: 'left' }
          );
          tableBody.push(rowCells);
        });

        content.push({
          text: 'TAMAN KANAK-KANAK HARAPAN BUNDA',
          style: 'rekapTitle',
          pageBreak: pageIdx > 0 ? 'before' : undefined
        });

        content.push({
          columns: [
            { text: 'BULAN : ' + m.bulan_upper, style: 'rekapMeta', alignment: 'left' },
            { text: 'TAHUN : ' + m.tahun, style: 'rekapMeta', alignment: 'right' }
          ],
          margin: [0, 0, 0, 6]
        });

        content.push({
          table: {
            headerRows: 2,
            widths: [18, 108, 20].concat(dayWidths, [16, 16, 16, '*']),
            body: tableBody
          },
          layout: {
            fillColor: function () { return null; },
            hLineWidth: function () { return 0.6; },
            vLineWidth: function () { return 0.6; },
            hLineColor: function () { return '#000000'; },
            vLineColor: function () { return '#000000'; },
            paddingLeft: function (i) { return (i === 1 || i === lastColIdx) ? 3 : 0.5; },
            paddingRight: function (i) { return (i === 1 || i === lastColIdx) ? 3 : 0.5; },
            paddingTop: function () { return 2.5; },
            paddingBottom: function () { return 2.5; }
          }
        });
      });

      const docDefinition = {
        pageOrientation: 'landscape',
        pageSize: 'A4',
        pageMargins: [18, 22, 18, 22],
        content: content,
        styles: {
          rekapTitle: { fontSize: 12, bold: true, color: '#000000', alignment: 'center', margin: [0, 0, 0, 6] },
          rekapMeta: { fontSize: 9.5, bold: true, color: '#000000' },
          rekapTh: { fontSize: 8, bold: true, color: '#000000' },
          rekapDayTh: { fontSize: 7, bold: true, color: '#000000' },
          rekapTd: { fontSize: 7.5, color: '#000000' },
          rekapDotTd: { fontSize: 9, bold: true, color: '#000000', lineHeight: 0.85 }
        }
      };

      window.pdfMake.createPdf(docDefinition).download(buildRekapFilename(months, 'pdf'));
    }

    async function exportRekapBulananExcel(months) {
      if (typeof window.ExcelJS === 'undefined') {
        if (typeof window.showToast === 'function') {
          window.showToast('Library Excel belum termuat. Periksa koneksi internet.', 'error');
        }
        return;
      }

      const workbook = new window.ExcelJS.Workbook();
      const usedSheetNames = {};

      const thinBorder = {
        top: { style: 'thin', color: { argb: 'FF000000' } },
        left: { style: 'thin', color: { argb: 'FF000000' } },
        bottom: { style: 'thin', color: { argb: 'FF000000' } },
        right: { style: 'thin', color: { argb: 'FF000000' } }
      };

      months.forEach(function (m) {
        const baseName = String(m.sheet_name || m.ym || 'Rekap').replace(/[\\/?*\[\]:]/g, '-').trim().slice(0, 31) || 'Rekap';
        let sheetName = baseName;
        let suffix = 2;
        while (usedSheetNames[sheetName]) {
          const tag = ' (' + suffix + ')';
          sheetName = baseName.slice(0, 31 - tag.length) + tag;
          suffix++;
        }
        usedSheetNames[sheetName] = true;

        const sheet = workbook.addWorksheet(sheetName, {
          pageSetup: {
            paperSize: 9,
            orientation: 'landscape',
            fitToPage: true,
            fitToWidth: 1,
            fitToHeight: 0,
            margins: { left: 0.3, right: 0.3, top: 0.4, bottom: 0.4, header: 0.2, footer: 0.2 }
          }
        });

        const daysCount = Number(m.days_in_month) || (m.rows && m.rows[0] && m.rows[0].days ? m.rows[0].days.length : 31);
        const colS = 4 + daysCount;
        const colI = 5 + daysCount;
        const colA = 6 + daysCount;
        const colKet = 7 + daysCount;
        const totalCols = colKet;

        // Baris 1: Judul Tengah
        sheet.getCell(1, 1).value = 'TAMAN KANAK-KANAK HARAPAN BUNDA';
        sheet.mergeCells(1, 1, 1, totalCols);
        sheet.getRow(1).height = 22;
        sheet.getCell(1, 1).font = { name: 'Arial', size: 12, bold: true, color: { argb: 'FF000000' } };
        sheet.getCell(1, 1).alignment = { horizontal: 'center', vertical: 'middle' };

        // Baris 2: Info Bulan & Tahun
        sheet.getCell(2, 1).value = 'BULAN : ' + m.bulan_upper;
        sheet.mergeCells(2, 1, 2, 6);
        sheet.getCell(2, 1).font = { name: 'Arial', size: 10, bold: true, color: { argb: 'FF000000' } };
        sheet.getCell(2, 1).alignment = { horizontal: 'left', vertical: 'middle' };

        const tahunStartCol = Math.max(7, totalCols - 5);
        sheet.getCell(2, tahunStartCol).value = 'TAHUN : ' + m.tahun;
        sheet.mergeCells(2, tahunStartCol, 2, totalCols);
        sheet.getCell(2, tahunStartCol).font = { name: 'Arial', size: 10, bold: true, color: { argb: 'FF000000' } };
        sheet.getCell(2, tahunStartCol).alignment = { horizontal: 'right', vertical: 'middle' };
        sheet.getRow(2).height = 18;

        sheet.getRow(3).height = 8;

        // Baris 4 & 5: Header Tabel 2 Baris
        const row4 = sheet.getRow(4);
        const row5 = sheet.getRow(5);
        row4.height = 18;
        row5.height = 16;

        row4.getCell(1).value = 'NO';
        row4.getCell(2).value = 'NAMA';
        row4.getCell(3).value = 'L/P';
        row4.getCell(4).value = 'TANGGAL';
        for (let d = 1; d <= daysCount; d++) {
          row5.getCell(3 + d).value = d;
        }
        row4.getCell(colS).value = 'S';
        row4.getCell(colI).value = 'I';
        row4.getCell(colA).value = 'A';
        row4.getCell(colKet).value = 'Ket';

        sheet.mergeCells(4, 1, 5, 1);
        sheet.mergeCells(4, 2, 5, 2);
        sheet.mergeCells(4, 3, 5, 3);
        sheet.mergeCells(4, 4, 4, 3 + daysCount);
        sheet.mergeCells(4, colS, 5, colS);
        sheet.mergeCells(4, colI, 5, colI);
        sheet.mergeCells(4, colA, 5, colA);
        sheet.mergeCells(4, colKet, 5, colKet);

        for (let rIdx = 4; rIdx <= 5; rIdx++) {
          const row = sheet.getRow(rIdx);
          for (let c = 1; c <= totalCols; c++) {
            const cell = row.getCell(c);
            cell.font = { name: 'Arial', size: rIdx === 5 ? 8 : 9, bold: true, color: { argb: 'FF000000' } };
            cell.alignment = { horizontal: 'center', vertical: 'middle' };
            cell.border = thinBorder;
          }
        }

        // Baris Data Siswa
        (m.rows || []).forEach(function (r, idx) {
          const rowNum = 6 + idx;
          const row = sheet.getRow(rowNum);
          row.height = 18;

          const dayMarks = (r.days || []).slice(0, daysCount);
          while (dayMarks.length < daysCount) dayMarks.push('');

          const values = [
            r.no,
            r.nama || '-',
            r.lp || '-',
            ...dayMarks,
            r.s ?? 0,
            r.i ?? 0,
            r.a ?? 0,
            ''
          ];

          for (let c = 1; c <= totalCols; c++) {
            const val = values[c - 1];
            const cell = row.getCell(c);
            cell.value = val !== undefined && val !== null ? val : '';
            cell.font = {
              name: 'Arial',
              size: val === '.' ? 11 : 9,
              bold: val === '.',
              color: { argb: 'FF000000' }
            };
            cell.alignment = {
              horizontal: (c === 2 || c === totalCols) ? 'left' : 'center',
              vertical: 'middle'
            };
            cell.border = thinBorder;
          }
        });

        // Lebar kolom
        const colWidths = [4.5, 28, 5];
        for (let d = 1; d <= daysCount; d++) colWidths.push(3.2);
        colWidths.push(4, 4, 4, 22);
        colWidths.forEach(function (w, idx) {
          sheet.getColumn(idx + 1).width = w;
        });
      });

      const buffer = await workbook.xlsx.writeBuffer();
      const blob = new Blob([buffer], { type: 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet' });
      const url = URL.createObjectURL(blob);
      const a = document.createElement('a');
      a.href = url;
      a.download = buildRekapFilename(months, 'xlsx');
      document.body.appendChild(a);
      a.click();
      document.body.removeChild(a);
      URL.revokeObjectURL(url);
    }

    $('#btnModalRekapPdf').on('click', function () {
      const btn = $(this);
      const originalText = btn.text();
      btn.prop('disabled', true).text('Memproses...');

      fetchRekapBulananByMonthInput()
        .then(function (months) {
          exportRekapBulananPdf(months);
          $('#modalRekapBulanan').modal('hide');
        })
        .catch(function (err) {
          if (typeof window.showToast === 'function') {
            window.showToast(err.message || 'Gagal membuat rekap bulanan PDF.', 'error');
          }
        })
        .finally(function () {
          btn.prop('disabled', false).text(originalText);
        });
    });

    $('#btnModalRekapExcel').on('click', function () {
      const btn = $(this);
      const originalText = btn.text();
      btn.prop('disabled', true).text('Memproses...');

      fetchRekapBulananByMonthInput()
        .then(function (months) {
          return exportRekapBulananExcel(months).then(function () {
            $('#modalRekapBulanan').modal('hide');
          });
        })
        .catch(function (err) {
          if (typeof window.showToast === 'function') {
            window.showToast(err.message || 'Gagal membuat rekap bulanan Excel.', 'error');
          }
        })
        .finally(function () {
          btn.prop('disabled', false).text(originalText);
        });
    });
  });
</script>
@endsection
