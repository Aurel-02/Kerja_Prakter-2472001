@extends(auth()->check() && auth()->user()->role === 'admin' ? 'layouts.admin' : 'layouts.guru')

@section('title', 'Riwayat Penjemputan Pulang - ' . (auth()->check() && auth()->user()->role === 'admin' ? 'Portal Admin' : 'Portal Guru'))

@section('content')

  @php
    $routePrefix = request()->routeIs('admin.*') ? 'admin' : 'guru';
  @endphp

  <!-- Judul Halaman -->
  <div class="d-flex justify-content-between align-items-center flex-wrap" style="margin-bottom: 20px; gap: 12px;">
    <div>
      <h1 class="page-header-title">Riwayat Penjemputan Pulang</h1>
      <p class="page-header-sub mb-0">Catatan kepulangan siswa beserta verifikasi orang tua/wali penjemput.</p>
    </div>

    <div class="d-flex align-items-center flex-wrap" style="gap: 8px;">
      <a href="{{ route($routePrefix . '.absensi', ['tab' => 'penjemputan']) }}" class="btn btn-outline-success" style="border-radius: 10px; font-size: 13px; font-weight: 700; padding: 8px 15px;">
        <i class="fas fa-arrow-left mr-1"></i> Kembali ke Penjemputan Pulang
      </a>
    </div>
  </div>

  <!-- Kartu Terpadu: Filter + Ringkasan + Export + Tabel Riwayat Penjemputan -->
  <div class="admin-card">
    <form id="formFilterPenjemputan" action="{{ route($routePrefix . '.riwayat-penjemputan') }}" method="GET" class="row align-items-end pb-3 mb-3" style="gap: 10px 0; border-bottom: 1px solid #f1f5f9;">
      <div class="col-md-3 col-sm-6">
        <label style="font-size: 12px; font-weight: 700; color: #475569; margin-bottom: 4px;">Semester</label>
        <select id="selectSemesterPenjemputan" name="semester" class="form-control" style="border-radius: 8px; font-size: 13px;">
          <option value="">-- Pilih Rentang Manual --</option>
          @foreach($semesterOptions ?? [] as $sem)
            <option value="{{ $sem['key'] }}" data-mulai="{{ $sem['mulai'] }}" data-selesai="{{ $sem['selesai'] }}" {{ ($semesterKey ?? '') === $sem['key'] ? 'selected' : '' }}>
              {{ $sem['label'] }}
            </option>
          @endforeach
        </select>
      </div>
      <div class="col-md-3 col-sm-6">
        <label style="font-size: 12px; font-weight: 700; color: #475569; margin-bottom: 4px;">Dari Tanggal</label>
        <input type="date" id="inputMulaiPenjemputan" name="tanggal_mulai" value="{{ $tanggalMulai }}" class="form-control" style="border-radius: 8px; font-size: 13px;">
      </div>
      <div class="col-md-3 col-sm-6">
        <label style="font-size: 12px; font-weight: 700; color: #475569; margin-bottom: 4px;">Sampai Tanggal</label>
        <input type="date" id="inputSelesaiPenjemputan" name="tanggal_selesai" value="{{ $tanggalSelesai }}" class="form-control" style="border-radius: 8px; font-size: 13px;">
      </div>
      <div class="col-md-3 col-sm-6 d-flex" style="gap: 8px;">
        <button type="submit" class="btn-brand-primary flex-fill justify-content-center" style="padding: 8px 14px; font-size: 13px;">
          <i class="fa-solid fa-filter"></i> Filter
        </button>
        <a href="{{ route($routePrefix . '.riwayat-penjemputan') }}" class="btn btn-outline-secondary font-weight-bold" style="border-radius: 10px; font-size: 13px; padding: 8px 14px;">
          Reset
        </a>
      </div>
    </form>

    <!-- Baris Total & Export -->
    <div class="d-flex justify-content-between align-items-center flex-wrap mb-3" style="gap: 10px;">
      <div class="d-inline-flex flex-wrap align-items-center" style="gap: 10px; font-size: 12.5px; color: #64748b; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 5px 12px;">
        <span>Total Penjemputan: <strong id="badgeTotalPenjemputan" style="color: #1e293b;">{{ $penjemputanList->count() }}</strong></span>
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
      <table id="tableRiwayatPenjemputan" class="custom-table" style="width:100%">
        <thead>
          <tr>
            <th style="width: 45px; text-align: center;">No</th>
            <th style="width: 115px;">Tanggal</th>
            <th style="width: 105px; text-align: center;">Jam Pulang</th>
            <th>Nama Siswa</th>
            <th>Orang Tua / Penjemput</th>
            <th>Keterangan</th>
            <th style="width: 130px;">Petugas</th>
          </tr>
        </thead>
        <tbody>
          @foreach($penjemputanList as $index => $item)
            <tr
              data-tanggal="{{ \Carbon\Carbon::parse($item->waktu)->toDateString() }}"
              data-hari-tanggal="{{ \Carbon\Carbon::parse($item->waktu)->locale('id')->translatedFormat('l, d F Y') }}"
              data-jam="{{ \Carbon\Carbon::parse($item->waktu)->format('H:i') }} WIB"
              data-nama="{{ $item->siswa->nama ?? '-' }}"
              data-ortu="{{ $item->orangTua->nama ?? '-' }}"
              data-keterangan="{{ $item->keterangan ?? '-' }}"
              data-petugas="{{ $item->user->nama ?? '-' }}"
            >
              <td class="text-muted" style="text-align: center;">{{ $index + 1 }}</td>
              <td style="font-weight: 600; color: #334155; font-size: 12.5px;">
                {{ \Carbon\Carbon::parse($item->waktu)->translatedFormat('d M Y') }}
              </td>
              <td style="text-align: center; font-size: 12.5px; font-weight: 600; color: #334155;">
                {{ \Carbon\Carbon::parse($item->waktu)->format('H:i') }} WIB
              </td>
              <td>
                <div style="font-weight: 700; color: #1e293b; font-size: 13px;">{{ $item->siswa->nama ?? '-' }}</div>
                <div style="font-size: 11px; color: #64748b;">NIS: {{ $item->siswa->nis ?? '-' }}</div>
              </td>
              <td style="font-weight: 600; color: #1e293b; font-size: 12.5px;">
                {{ $item->orangTua->nama ?? '-' }}
              </td>
              <td class="text-muted" style="font-size: 12px;">
                {{ $item->keterangan ?? '-' }}
              </td>
              <td class="text-muted" style="font-size: 12px;">
                {{ $item->user->nama ?? '-' }}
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
    const serverMulai = '{{ $tanggalMulai }}';
    const serverSelesai = '{{ $tanggalSelesai }}';

    function matchesPenjemputanFilter(tr) {
      if (!tr || !tr.dataset) return true;
      const tgl = tr.dataset.tanggal || '';
      const mulai = $('#inputMulaiPenjemputan').val() || '';
      const selesai = $('#inputSelesaiPenjemputan').val() || '';

      if (mulai && tgl && tgl < mulai) return false;
      if (selesai && tgl && tgl > selesai) return false;
      return true;
    }

    if ($.fn.dataTable && $.fn.dataTable.ext && Array.isArray($.fn.dataTable.ext.search)) {
      $.fn.dataTable.ext.search.push(function(settings, data, dataIndex) {
        if (!settings || !settings.nTable || settings.nTable.id !== 'tableRiwayatPenjemputan') {
          return true;
        }
        const tr = settings.aoData && settings.aoData[dataIndex] ? settings.aoData[dataIndex].nTr : null;
        return matchesPenjemputanFilter(tr);
      });
    }

    const dtPenjemputan = $('#tableRiwayatPenjemputan').DataTable({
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
        zeroRecords: 'Tidak ada catatan penjemputan yang cocok',
        emptyTable: 'Belum ada catatan riwayat penjemputan pada rentang tanggal ini.'
      },
      pageLength: 15,
      order: [[0, 'asc']]
    });

    function refreshPenjemputanCount() {
      const visibleCount = dtPenjemputan.rows({ search: 'applied' }).nodes().toArray().length;
      $('#badgeTotalPenjemputan').text(visibleCount);
    }

    $('#selectSemesterPenjemputan').on('change', function() {
      const opt = $(this).find('option:selected');
      const mulai = opt.data('mulai');
      const selesai = opt.data('selesai');
      if (mulai && selesai) {
        $('#inputMulaiPenjemputan').val(mulai);
        $('#inputSelesaiPenjemputan').val(selesai);
        $('#formFilterPenjemputan').submit();
      }
    });

    $('#inputMulaiPenjemputan, #inputSelesaiPenjemputan').on('change', function() {
      $('#selectSemesterPenjemputan').val('');
      const mulai = $('#inputMulaiPenjemputan').val() || '';
      const selesai = $('#inputSelesaiPenjemputan').val() || '';
      if (mulai && selesai && mulai <= selesai) {
        if (mulai < serverMulai || selesai > serverSelesai) {
          $('#formFilterPenjemputan').submit();
          return;
        }
      }
      dtPenjemputan.draw();
      refreshPenjemputanCount();
    });

    if (typeof window.attachDtExport === 'function') {
      window.attachDtExport(dtPenjemputan, {
        title: 'Daftar Penjemputan Pulang TK Harapan Bunda ({{ $tanggalMulai }} s.d. {{ $tanggalSelesai }})',
        filename: 'Daftar_Penjemputan_TK_Harapan_Bunda_{{ $tanggalMulai }}_{{ $tanggalSelesai }}',
        getTitle: function() {
          const m = $('#inputMulaiPenjemputan').val() || serverMulai;
          const s = $('#inputSelesaiPenjemputan').val() || serverSelesai;
          return 'Daftar Penjemputan Pulang TK Harapan Bunda (' + m + ' s.d. ' + s + ')';
        },
        getFilename: function() {
          const m = $('#inputMulaiPenjemputan').val() || serverMulai;
          const s = $('#inputSelesaiPenjemputan').val() || serverSelesai;
          return 'Daftar_Penjemputan_TK_Harapan_Bunda_' + m + '_' + s;
        },
        columns: [0, 1, 2, 3, 4, 5, 6],
        orientation: 'landscape',
        customExcel: function (dt, opts) {
          if (typeof window.exportExcelSheetsByDate === 'function') {
            window.exportExcelSheetsByDate({
              rowNodes: dt.rows({ search: 'applied' }).nodes().toArray(),
              filterFn: matchesPenjemputanFilter,
              sheetTitle: 'Daftar Penjemputan Pulang TK Harapan Bunda',
              headers: ['No', 'Jam Pulang', 'Nama Siswa', 'Orang Tua / Penjemput', 'Keterangan', 'Petugas'],
              mapRow: function (tr, idx) {
                return [
                  idx + 1,
                  tr.dataset.jam || '-',
                  tr.dataset.nama || '-',
                  tr.dataset.ortu || '-',
                  tr.dataset.keterangan || '-',
                  tr.dataset.petugas || '-'
                ];
              },
              filename: opts.filename
            });
          }
        },
        customPdf: function (dt, opts) {
          const rowNodes = dt.rows({ search: 'applied' }).nodes().toArray().filter(matchesPenjemputanFilter);
          if (rowNodes.length === 0) {
            if (typeof window.showToast === 'function') {
              window.showToast('Tidak ada data untuk diekspor.', 'info');
            }
            return;
          }

          // Kelompokkan data berdasarkan tanggal (1 tanggal = 1 halaman dalam 1 PDF)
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
              jam: tr.dataset.jam || '-',
              nama: tr.dataset.nama || '-',
              ortu: tr.dataset.ortu || '-',
              keterangan: tr.dataset.keterangan || '-',
              petugas: tr.dataset.petugas || '-'
            });
          });

          const sortedDates = Object.keys(grouped).sort();
          const content = [];

          sortedDates.forEach(function (tgl, pageIndex) {
            const group = grouped[tgl];

            content.push({
              text: 'Daftar Penjemputan Pulang TK Harapan Bunda',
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
                { text: 'Jam Pulang', style: 'tblHeader', alignment: 'center' },
                { text: 'Nama Siswa', style: 'tblHeader' },
                { text: 'Orang Tua / Penjemput', style: 'tblHeader' },
                { text: 'Keterangan', style: 'tblHeader' },
                { text: 'Petugas', style: 'tblHeader' }
              ]
            ];

            group.items.forEach(function (item, idx) {
              tableBody.push([
                { text: String(idx + 1), style: 'tblCell', alignment: 'center' },
                { text: item.jam, style: 'tblCell', alignment: 'center' },
                { text: item.nama, style: 'tblCell' },
                { text: item.ortu, style: 'tblCell' },
                { text: item.keterangan, style: 'tblCell' },
                { text: item.petugas, style: 'tblCell' }
              ]);
            });

            content.push({
              table: {
                headerRows: 1,
                widths: [28, 65, '*', '*', '*', 95],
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
            pageOrientation: 'landscape',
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
                fontSize: 9.5,
                color: '#000000',
                margin: [4, 5, 4, 5]
              },
              tblCell: {
                fontSize: 9,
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
