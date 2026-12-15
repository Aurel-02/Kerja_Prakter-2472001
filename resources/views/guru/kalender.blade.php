@extends('layouts.guru')

@section('title', 'Kalender Akademik - Portal Guru')

@section('content')

  <!-- Judul Halaman -->
  <div style="margin-bottom: 22px;">
    <h1 class="page-header-title">Kalender Akademik</h1>
    <p class="page-header-sub mb-0">Daftar agenda kegiatan belajar mengajar, peringatan hari besar, dan jadwal evaluasi semester di TK Harapan Bunda.</p>
  </div>

  <div class="admin-card">
    <div class="table-responsive" style="margin: 0 -8px;">
      <table id="tableGuruKalender" class="custom-table" style="width:100%">
        <thead>
          <tr>
            <th style="width: 50px; text-align: center;">No</th>
            <th style="width: 190px;">Tanggal</th>
            <th>Nama Kegiatan</th>
            <th style="width: 120px;">Tahun Ajaran</th>
            <th style="width: 130px;">Semester</th>
            <th>Keterangan</th>
          </tr>
        </thead>
        <tbody>
          @forelse($kalenderList as $index => $item)
          <tr>
            <td class="text-muted" style="text-align: center;">{{ $index + 1 }}</td>
            <td style="color: #334155; font-size: 13px;">
              {{ $item->tanggal ? \Carbon\Carbon::parse($item->tanggal)->locale('id')->translatedFormat('d F Y') : '-' }}
            </td>
            <td style="color: #334155; font-size: 13px;">{{ $item->judul_kegiatan }}</td>
            <td style="color: #334155; font-size: 13px;">{{ $item->tahun_ajaran }}</td>
            <td style="color: #334155; font-size: 13px;">{{ $item->semester ?? '-' }}</td>
            <td style="color: #334155; font-size: 13px;">{{ $item->keterangan ?? '-' }}</td>
          </tr>
          @empty
          <tr>
            <td colspan="6" class="text-center py-4 text-muted">Belum ada agenda kegiatan kalender akademik terdaftar.</td>
          </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>

@endsection

@section('scripts')
<script>
  $(document).ready(function() {
    $('#tableGuruKalender').DataTable({
      language: {
        search: 'Cari:',
        lengthMenu: 'Tampilkan _MENU_ data',
        info: 'Menampilkan _START_ sampai _END_ dari _TOTAL_ agenda',
        infoEmpty: 'Tidak ada data yang tersedia',
        infoFiltered: '(difilter dari _MAX_ total agenda)',
        paginate: {
          first: 'Pertama',
          last: 'Terakhir',
          next: 'Berikutnya',
          previous: 'Sebelumnya'
        },
        zeroRecords: 'Tidak ada agenda yang cocok dengan pencarian',
        emptyTable: 'Belum ada agenda kegiatan kalender akademik.'
      },
      pageLength: 10,
      order: [[0, 'asc']]
    });
  });
</script>
@endsection
