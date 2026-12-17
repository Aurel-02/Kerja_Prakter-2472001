@php
  $todayStr = now()->toDateString();
  $upcomingItem = $kalenderList->first(fn ($item) => $item->tanggal && \Carbon\Carbon::parse($item->tanggal)->toDateString() >= $todayStr);
  $focusItem = $upcomingItem ?? $kalenderList->last();
  $initialKalenderDate = ($focusItem && $focusItem->tanggal)
    ? \Carbon\Carbon::parse($focusItem->tanggal)->toDateString()
    : $todayStr;

  $kalenderEventsJson = $kalenderList->map(function ($item) {
    $tgl = $item->tanggal ? \Carbon\Carbon::parse($item->tanggal) : null;
    return [
      'id' => $item->id_kalender,
      'title' => $item->judul_kegiatan,
      'start' => $tgl ? $tgl->toDateString() : null,
      'allDay' => true,
      'backgroundColor' => '#16a34a',
      'borderColor' => '#15803d',
      'textColor' => '#ffffff',
      'extendedProps' => [
        'id_kalender' => $item->id_kalender,
        'date_iso' => $tgl ? $tgl->toDateString() : '',
        'tanggal_label' => $tgl ? $tgl->locale('id')->translatedFormat('l, d F Y') : '-',
        'tanggal_short' => $tgl ? $tgl->locale('id')->translatedFormat('d M Y') : '-',
        'tahun_ajaran' => $item->tahun_ajaran ?? '-',
        'semester' => $item->semester ? 'Semester ' . $item->semester : '-',
        'semester_num' => (string) ($item->semester ?? ''),
        'keterangan' => $item->keterangan ?: '-',
        'raw_keterangan' => $item->keterangan ?? '',
      ],
    ];
  })->filter(fn ($e) => !empty($e['start']))->values();
@endphp

<style>
  .fc-white-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    padding: 24px;
    box-shadow: 0 2px 10px rgba(15, 23, 42, 0.04);
  }

  #fullCalendarAkademik {
    --fc-page-bg-color: #ffffff;
    --fc-neutral-bg-color: #ffffff;
    --fc-list-event-hover-bg-color: #f0fdf4;
    --fc-border-color: #e2e8f0;
    --fc-today-bg-color: #f8fafc;
    background: #ffffff;
  }

  #fullCalendarAkademik .fc-toolbar {
    flex-wrap: wrap;
    gap: 10px;
    margin-bottom: 18px !important;
  }

  #fullCalendarAkademik .fc-toolbar-title {
    font-size: 1.35rem !important;
    font-weight: 700;
    color: #0f172a;
    text-transform: capitalize;
  }

  #fullCalendarAkademik .fc-button-primary {
    background: #ffffff !important;
    color: #334155 !important;
    border: 1px solid #cbd5e1 !important;
    border-radius: 7px !important;
    font-size: 13px !important;
    font-weight: 600 !important;
    padding: 7px 14px !important;
    box-shadow: none !important;
    text-transform: capitalize;
  }

  #fullCalendarAkademik .fc-button-primary:hover {
    background: #f0fdf4 !important;
    color: #15803d !important;
    border-color: #86efac !important;
  }

  #fullCalendarAkademik .fc-button-primary.fc-button-active,
  #fullCalendarAkademik .fc-button-primary:not(:disabled):active {
    background: #16a34a !important;
    color: #ffffff !important;
    border-color: #16a34a !important;
  }

  #fullCalendarAkademik .fc-button-group {
    gap: 4px;
  }

  #fullCalendarAkademik .fc-col-header-cell {
    background: #ffffff;
    padding: 10px 0;
  }

  #fullCalendarAkademik .fc-col-header-cell-cushion {
    color: #475569;
    font-size: 13px;
    font-weight: 700;
    text-decoration: none !important;
  }

  #fullCalendarAkademik .fc-daygrid-day {
    background: #ffffff;
  }

  #fullCalendarAkademik .fc-daygrid-day-frame {
    min-height: 112px;
    padding: 4px;
  }

  #fullCalendarAkademik .fc-daygrid-day-number {
    color: #334155;
    font-size: 13.5px;
    font-weight: 600;
    padding: 6px 8px;
    text-decoration: none !important;
    display: inline-flex;
    align-items: center;
    gap: 6px;
  }

  #fullCalendarAkademik .fc-day-has-agenda {
    background: #ffffff;
    cursor: pointer;
  }

  #fullCalendarAkademik .fc-day-has-agenda .fc-daygrid-day-number {
    color: #15803d;
    font-weight: 700;
  }

  #fullCalendarAkademik .fc-agenda-dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: #16a34a;
    display: inline-block;
    flex-shrink: 0;
  }

  #fullCalendarAkademik .fc-daygrid-event {
    border-radius: 5px;
    padding: 3px 7px;
    font-size: 12px;
    font-weight: 600;
    cursor: pointer;
    border: none !important;
    background: #16a34a !important;
    color: #ffffff !important;
    margin-top: 2px;
  }

  #fullCalendarAkademik .fc-daygrid-event:hover {
    background: #15803d !important;
  }

  #fullCalendarAkademik .fc-list-event-dot {
    border-color: #16a34a !important;
  }

  #fullCalendarAkademik .fc-daygrid-more-link {
    color: #16a34a;
    font-size: 11.5px;
    font-weight: 700;
  }

  .kal-legend-bar {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 12.5px;
    color: #64748b;
    margin-top: 14px;
    padding-top: 12px;
    border-top: 1px solid #f1f5f9;
  }

  /* Daftar Agenda: tampilan sederhana & bersih */
  .kal-sem-tabs {
    display: flex;
    border-bottom: 1px solid #e2e8f0;
    margin-bottom: 8px;
    gap: 16px;
  }

  .kal-sem-tab {
    background: transparent;
    border: none;
    border-bottom: 2px solid transparent;
    color: #64748b;
    font-size: 13px;
    font-weight: 600;
    padding: 8px 2px;
    cursor: pointer;
    outline: none !important;
  }

  .kal-sem-tab:hover {
    color: #1e293b;
  }

  .kal-sem-tab.active {
    color: #16a34a;
    border-bottom-color: #16a34a;
    font-weight: 700;
  }

  .kal-agenda-list {
    max-height: 600px;
    overflow-y: auto;
  }

  .kal-agenda-row {
    padding: 12px 6px;
    border-bottom: 1px solid #f1f5f9;
    cursor: pointer;
    transition: background-color 0.12s ease;
  }

  .kal-agenda-row:last-child {
    border-bottom: none;
  }

  .kal-agenda-row:hover {
    background: #f8fafc;
  }

  .kal-detail-table {
    width: 100%;
    border-collapse: collapse;
  }

  .kal-detail-table tr {
    border-bottom: 1px solid #f1f5f9;
  }

  .kal-detail-table tr:last-child {
    border-bottom: none;
  }

  .kal-detail-table th {
    width: 130px;
    padding: 10px 10px 10px 0;
    font-size: 13px;
    font-weight: 600;
    color: #64748b;
    vertical-align: top;
    text-align: left;
  }

  .kal-detail-table td {
    padding: 10px 0;
    font-size: 13.5px;
    color: #1e293b;
    line-height: 1.5;
    vertical-align: top;
  }
</style>

<div class="row">
  <div class="col-lg-8 col-xl-9 mb-4">
    <div class="fc-white-card">
      <div id="fullCalendarAkademik"></div>
      <div class="kal-legend-bar">
        <span style="width: 10px; height: 10px; border-radius: 50%; background: #16a34a; display: inline-block;"></span>
        <span>
          @if(!empty($editable))
            Penanda hijau menunjukkan tanggal yang memiliki agenda. Klik tanggal kosong untuk tambah agenda, atau klik agenda untuk ubah/hapus.
          @else
            Penanda hijau menunjukkan tanggal yang memiliki agenda kegiatan.
          @endif
        </span>
      </div>
    </div>
  </div>

  <div class="col-lg-4 col-xl-3 mb-4">
    <div class="fc-white-card h-100 d-flex flex-column" style="padding: 20px;">
      <div style="margin-bottom: 10px;">
        <h5 class="mb-1" style="font-size: 15.5px; font-weight: 700; color: #1e293b;">Daftar Agenda</h5>
        <div style="font-size: 12px; color: #64748b;">Klik agenda untuk melihat detail</div>
      </div>

      <div class="kal-sem-tabs">
        <button type="button" class="kal-sem-tab active" data-semester="all">Semua</button>
        <button type="button" class="kal-sem-tab" data-semester="1">Semester 1</button>
        <button type="button" class="kal-sem-tab" data-semester="2">Semester 2</button>
      </div>

      <div class="kal-agenda-list" id="kalAgendaSideList">
        @forelse($kalenderList as $item)
          @php
            $tglItem = $item->tanggal ? \Carbon\Carbon::parse($item->tanggal) : null;
          @endphp
          <div class="kal-agenda-row"
            data-id="{{ $item->id_kalender }}"
            data-date="{{ $tglItem ? $tglItem->toDateString() : '' }}"
            data-semester="{{ $item->semester ?? '' }}"
            data-title="{{ $item->judul_kegiatan }}"
            data-tanggal-label="{{ $tglItem ? $tglItem->locale('id')->translatedFormat('l, d F Y') : '-' }}"
            data-tahun="{{ $item->tahun_ajaran ?? '-' }}"
            data-ket="{{ $item->keterangan ?: '-' }}"
            data-raw-ket="{{ $item->keterangan ?? '' }}">
            <div style="font-size: 11.5px; font-weight: 600; color: #16a34a; margin-bottom: 2px;">
              {{ $tglItem ? $tglItem->locale('id')->translatedFormat('d F Y') : '-' }}
            </div>
            <div style="font-size: 13.5px; font-weight: 600; color: #1e293b; line-height: 1.35;">
              {{ $item->judul_kegiatan }}
            </div>
            <div style="font-size: 12px; color: #64748b; margin-top: 2px;">
              {{ $item->tahun_ajaran ?? '-' }} - Semester {{ $item->semester ?? '-' }}
            </div>
          </div>
        @empty
          <div class="text-center text-muted py-4" style="font-size: 13px;">
            Belum ada agenda kalender akademik terdaftar.
          </div>
        @endforelse
      </div>
    </div>
  </div>
</div>

<!-- Modal Detail Agenda Kalender -->
<div class="modal fade" id="modalDetailAgendaKalender" tabindex="-1" role="dialog" aria-labelledby="modalDetailAgendaLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content" style="border-radius: 12px; border: 1px solid #e2e8f0; box-shadow: 0 10px 30px rgba(0,0,0,0.12);">
      <div class="modal-header" style="background: #ffffff; border-bottom: 1px solid #e2e8f0; padding: 16px 22px;">
        <h5 class="modal-title" id="modalDetailAgendaLabel" style="font-weight: 700; font-size: 16px; color: #1e293b;">
          Detail Agenda Kegiatan
        </h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="background: none; border: none; font-size: 20px; color: #64748b; cursor: pointer;">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body" id="modalDetailAgendaBody" style="padding: 16px 22px;"></div>
      <div class="modal-footer" style="background: #ffffff; border-top: 1px solid #f1f5f9; padding: 12px 22px;">
        <button type="button" class="btn btn-secondary" data-dismiss="modal" style="border-radius: 8px; font-size: 13px; font-weight: 600; padding: 6px 18px;">
          Tutup
        </button>
      </div>
    </div>
  </div>
</div>

<script>
  window.__kalenderEventsData = @json($kalenderEventsJson);
  window.__kalenderInitialDate = @json($initialKalenderDate);
  window.__kalenderEditable = @json((bool) ($editable ?? false));
</script>
