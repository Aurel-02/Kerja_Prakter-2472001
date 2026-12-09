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
    <form action="{{ route($routePrefix . '.riwayat-penjemputan') }}" method="GET" class="row align-items-end pb-3 mb-3" style="gap: 10px 0; border-bottom: 1px solid #f1f5f9;">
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
        <span>Total Penjemputan: <strong style="color: #1e293b;">{{ $penjemputanList->count() }}</strong></span>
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
            <tr>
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
    $('#selectSemesterPenjemputan').on('change', function() {
      const opt = $(this).find('option:selected');
      const mulai = opt.data('mulai');
      const selesai = opt.data('selesai');
      if (mulai && selesai) {
        $('#inputMulaiPenjemputan').val(mulai);
        $('#inputSelesaiPenjemputan').val(selesai);
      }
    });

    $('#inputMulaiPenjemputan, #inputSelesaiPenjemputan').on('change', function() {
      $('#selectSemesterPenjemputan').val('');
    });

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

    if (typeof window.attachDtExport === 'function') {
      window.attachDtExport(dtPenjemputan, {
        title: 'Riwayat Penjemputan Pulang TK Harapan Bunda ({{ $tanggalMulai }} s.d. {{ $tanggalSelesai }})',
        filename: 'Riwayat_Penjemputan_{{ $tanggalMulai }}_{{ $tanggalSelesai }}',
        columns: [0, 1, 2, 3, 4, 5, 6],
        orientation: 'landscape'
      });
    }
  });
</script>
@endsection
