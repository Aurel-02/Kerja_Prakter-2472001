<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.22/index.global.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@fullcalendar/core@6.1.22/locales/id.global.min.js"></script>
<script>
  document.addEventListener('DOMContentLoaded', function () {
    const calendarEl = document.getElementById('fullCalendarAkademik');
    if (!calendarEl || typeof FullCalendar === 'undefined') return;

    const allEvents = window.__kalenderEventsData || [];
    const initialDate = window.__kalenderInitialDate || new Date().toISOString().slice(0, 10);

    function buildEventDateSet(events) {
      const map = {};
      events.forEach(function (ev) {
        if (ev.start) map[ev.start] = true;
      });
      return map;
    }

    let eventDateMap = buildEventDateSet(allEvents);

    function escapeHtml(str) {
      const div = document.createElement('div');
      div.textContent = str == null ? '' : String(str);
      return div.innerHTML;
    }

    function openAgendaDetailModal(items) {
      if (!items || !items.length) return;
      const bodyEl = document.getElementById('modalDetailAgendaBody');
      bodyEl.innerHTML = items.map(function (ev, idx) {
        const p = ev.extendedProps || {};
        return `
          <div style="${idx > 0 ? 'margin-top: 14px; padding-top: 14px; border-top: 1px dashed #cbd5e1;' : ''}">
            <table class="kal-detail-table">
              <tr>
                <th>Nama Kegiatan</th>
                <td style="font-weight: 700; color: #0f172a;">${escapeHtml(ev.title)}</td>
              </tr>
              <tr>
                <th>Tanggal</th>
                <td>${escapeHtml(p.tanggal_label || ev.start)}</td>
              </tr>
              <tr>
                <th>Tahun Ajaran</th>
                <td>${escapeHtml(p.tahun_ajaran || '-')}</td>
              </tr>
              <tr>
                <th>Semester</th>
                <td>${escapeHtml(p.semester || '-')}</td>
              </tr>
              <tr>
                <th>Keterangan</th>
                <td>${escapeHtml(p.keterangan || '-')}</td>
              </tr>
            </table>
          </div>
        `;
      }).join('');

      if (window.jQuery && typeof window.jQuery('#modalDetailAgendaKalender').modal === 'function') {
        window.jQuery('#modalDetailAgendaKalender').modal('show');
      }
    }

    function formatIsoLocal(dateObj) {
      const y = dateObj.getFullYear();
      const m = String(dateObj.getMonth() + 1).padStart(2, '0');
      const d = String(dateObj.getDate()).padStart(2, '0');
      return y + '-' + m + '-' + d;
    }

    function decorateEventDays() {
      calendarEl.querySelectorAll('.fc-daygrid-day').forEach(function (cell) {
        const dateStr = cell.getAttribute('data-date');
        const numLink = cell.querySelector('.fc-daygrid-day-number');
        const existingDot = cell.querySelector('.fc-agenda-dot');
        if (dateStr && eventDateMap[dateStr]) {
          cell.classList.add('fc-day-has-agenda');
          if (numLink && !existingDot) {
            const dot = document.createElement('span');
            dot.className = 'fc-agenda-dot';
            numLink.prepend(dot);
          }
        } else {
          cell.classList.remove('fc-day-has-agenda');
          if (existingDot) existingDot.remove();
        }
      });
    }

    const calendar = new FullCalendar.Calendar(calendarEl, {
      initialView: 'dayGridMonth',
      initialDate: initialDate,
      locale: 'id',
      height: 'auto',
      fixedWeekCount: false,
      dayMaxEvents: 2,
      headerToolbar: {
        left: 'prev,next today',
        center: 'title',
        right: 'dayGridMonth,listMonth'
      },
      buttonText: {
        today: 'Hari Ini',
        month: 'Bulan',
        list: 'Daftar'
      },
      noEventsText: 'Tidak ada agenda kegiatan pada bulan ini.',
      events: allEvents,
      dayCellDidMount: function (info) {
        const iso = formatIsoLocal(info.date);
        if (eventDateMap[iso]) {
          info.el.classList.add('fc-day-has-agenda');
          const numLink = info.el.querySelector('.fc-daygrid-day-number');
          if (numLink && !numLink.querySelector('.fc-agenda-dot')) {
            const dot = document.createElement('span');
            dot.className = 'fc-agenda-dot';
            numLink.prepend(dot);
          }
        }
      },
      datesSet: function () {
        decorateEventDays();
      },
      eventClick: function (info) {
        info.jsEvent.preventDefault();
        openAgendaDetailModal([info.event]);
      },
      dateClick: function (info) {
        const matched = calendar.getEvents().filter(function (ev) {
          return ev.startStr === info.dateStr;
        });
        if (matched.length > 0) {
          openAgendaDetailModal(matched);
        }
      }
    });

    calendar.render();

    document.querySelectorAll('.kal-sem-tab').forEach(function (btn) {
      btn.addEventListener('click', function () {
        document.querySelectorAll('.kal-sem-tab').forEach(function (b) { b.classList.remove('active'); });
        this.classList.add('active');

        const sem = this.getAttribute('data-semester');
        const filtered = sem === 'all'
          ? allEvents
          : allEvents.filter(function (ev) {
              return String((ev.extendedProps || {}).semester_num || '') === sem;
            });

        eventDateMap = buildEventDateSet(filtered);
        calendar.removeAllEvents();
        calendar.addEventSource(filtered);
        if (filtered.length > 0 && filtered[0].start) {
          calendar.gotoDate(filtered[0].start);
        }
        decorateEventDays();

        document.querySelectorAll('.kal-agenda-row').forEach(function (item) {
          const itemSem = String(item.getAttribute('data-semester') || '');
          item.style.display = (sem === 'all' || itemSem === sem) ? 'block' : 'none';
        });
      });
    });

    document.querySelectorAll('.kal-agenda-row').forEach(function (item) {
      item.addEventListener('click', function () {
        const targetDate = this.getAttribute('data-date');
        if (targetDate) {
          calendar.gotoDate(targetDate);
          decorateEventDays();
        }
        openAgendaDetailModal([{
          title: this.getAttribute('data-title') || '-',
          start: targetDate || '-',
          extendedProps: {
            tanggal_label: this.getAttribute('data-tanggal-label') || '-',
            tahun_ajaran: this.getAttribute('data-tahun') || '-',
            semester: this.getAttribute('data-semester') ? 'Semester ' + this.getAttribute('data-semester') : '-',
            keterangan: this.getAttribute('data-ket') || '-'
          }
        }]);
      });
    });
  });
</script>
