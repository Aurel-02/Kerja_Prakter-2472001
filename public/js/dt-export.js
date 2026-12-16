/**
 * Reliable DataTables Export Helper (Excel .xlsx via SheetJS & PDF .pdf via pdfmake)
 * Compatible with DataTables 1.x, 2.x, and 3.x.
 */
window.attachDtExport = function (dtInstance, options) {
  if (!dtInstance) return;

  const opts = options || {};
  const title = opts.title || 'Laporan TK Harapan Bunda';
  const filename = opts.filename || 'Laporan_TK_Harapan_Bunda';
  const columns = Array.isArray(opts.columns) ? opts.columns : null;
  const orientation = opts.orientation || 'landscape';

  function resolveTitle() {
    return typeof opts.getTitle === 'function' ? opts.getTitle() : title;
  }

  function resolveFilename() {
    return typeof opts.getFilename === 'function' ? opts.getFilename() : filename;
  }

  function cleanText(el) {
    return (el ? el.textContent : '')
      .replace(/\s+/g, ' ')
      .trim();
  }

  function extractData() {
    const tableNode = dtInstance.table().node();
    const thNodes = Array.from(tableNode.querySelectorAll('thead th'));
    const colIndices = columns || thNodes.map((_, idx) => idx);

    const headers = colIndices.map((idx) => cleanText(thNodes[idx]));
    const rows = [];

    const rowNodes = dtInstance.rows({ search: 'applied' }).nodes().toArray();
    rowNodes.forEach(function (tr) {
      const tdNodes = tr.querySelectorAll('td');
      if (!tdNodes.length) return;
      const rowData = colIndices.map((idx) => cleanText(tdNodes[idx]));
      rows.push(rowData);
    });

    return { headers, rows };
  }

  function exportExcel() {
    if (typeof window.XLSX === 'undefined') {
      if (typeof window.showToast === 'function') {
        window.showToast('Library Excel belum termuat. Periksa koneksi internet.', 'error');
      }
      return;
    }

    const activeTitle = resolveTitle();
    const activeFilename = resolveFilename();

    if (typeof opts.customExcel === 'function') {
      opts.customExcel(dtInstance, Object.assign({}, opts, {
        title: activeTitle,
        filename: activeFilename
      }));
      return;
    }

    const { headers, rows } = extractData();
    if (rows.length === 0) {
      if (typeof window.showToast === 'function') {
        window.showToast('Tidak ada data untuk diekspor.', 'info');
      }
      return;
    }

    const sheetData = [[activeTitle], [], headers, ...rows];
    const ws = window.XLSX.utils.aoa_to_sheet(sheetData);

    // Auto-fit column widths
    ws['!cols'] = headers.map(function (h, i) {
      let maxLen = h.length;
      rows.forEach(function (r) {
        const len = String(r[i] || '').length;
        if (len > maxLen) maxLen = len;
      });
      return { wch: Math.min(Math.max(maxLen + 3, 10), 42) };
    });

    const wb = window.XLSX.utils.book_new();
    window.XLSX.utils.book_append_sheet(wb, ws, 'Data');
    window.XLSX.writeFile(wb, activeFilename + '.xlsx');
  }

  function exportPdf() {
    if (typeof window.pdfMake === 'undefined') {
      if (typeof window.showToast === 'function') {
        window.showToast('Library PDF belum termuat. Periksa koneksi internet.', 'error');
      }
      return;
    }

    const activeTitle = resolveTitle();
    const activeFilename = resolveFilename();

    if (typeof opts.customPdf === 'function') {
      opts.customPdf(dtInstance, Object.assign({}, opts, {
        title: activeTitle,
        filename: activeFilename
      }));
      return;
    }

    const { headers, rows } = extractData();
    if (rows.length === 0) {
      if (typeof window.showToast === 'function') {
        window.showToast('Tidak ada data untuk diekspor.', 'info');
      }
      return;
    }

    const body = [
      headers.map(function (h) {
        return { text: h, style: 'tableHeader' };
      }),
      ...rows.map(function (r) {
        return r.map(function (cell) {
          return { text: String(cell || '-'), style: 'tableCell' };
        });
      })
    ];

    const widths = headers.map(function (_, idx) {
      return idx === 0 ? 28 : '*';
    });

    const docDefinition = {
      pageOrientation: orientation,
      pageSize: 'A4',
      pageMargins: [36, 36, 36, 36],
      content: [
        {
          text: activeTitle,
          style: 'title'
        },
        {
          table: {
            headerRows: 1,
            widths: widths,
            body: body
          },
          layout: {
            fillColor: function () { return null; },
            hLineWidth: function () { return 0.7; },
            vLineWidth: function () { return 0.7; },
            hLineColor: function () { return '#000000'; },
            vLineColor: function () { return '#000000'; }
          }
        }
      ],
      styles: {
        title: {
          fontSize: 14,
          bold: true,
          color: '#000000',
          alignment: 'center',
          margin: [0, 0, 0, 14]
        },
        tableHeader: {
          bold: true,
          fontSize: 9.5,
          color: '#000000',
          margin: [4, 5, 4, 5]
        },
        tableCell: {
          fontSize: 9,
          color: '#000000',
          margin: [4, 4, 4, 4]
        }
      }
    };

    window.pdfMake.createPdf(docDefinition).download(activeFilename + '.pdf');
  }

  window.jQuery(document).off('click.dtExportExcel').on('click.dtExportExcel', '.btn-export-excel', function (e) {
    e.preventDefault();
    exportExcel();
  });

  window.jQuery(document).off('click.dtExportPdf').on('click.dtExportPdf', '.btn-export-pdf', function (e) {
    e.preventDefault();
    exportPdf();
  });
};

window.exportExcelSheetsByDate = function (config) {
  if (typeof window.XLSX === 'undefined') {
    if (typeof window.showToast === 'function') {
      window.showToast('Library Excel belum termuat. Periksa koneksi internet.', 'error');
    }
    return;
  }

  const rawNodes = Array.isArray(config.rowNodes) ? config.rowNodes : [];
  const rowNodes = typeof config.filterFn === 'function' ? rawNodes.filter(config.filterFn) : rawNodes;
  if (rowNodes.length === 0) {
    if (typeof window.showToast === 'function') {
      window.showToast('Tidak ada data untuk diekspor.', 'info');
    }
    return;
  }

  const grouped = {};
  rowNodes.forEach(function (tr) {
    const tgl = (tr.dataset && tr.dataset.tanggal) ? tr.dataset.tanggal : '-';
    if (!grouped[tgl]) {
      grouped[tgl] = {
        hariTanggal: (tr.dataset && tr.dataset.hariTanggal) ? tr.dataset.hariTanggal : tgl,
        nodes: []
      };
    }
    grouped[tgl].nodes.push(tr);
  });

  const bulanShort = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
  function formatSheetName(isoDate, usedNames) {
    let base = String(isoDate || 'Data');
    const parts = base.split('-');
    if (parts.length === 3) {
      const mIdx = parseInt(parts[1], 10) - 1;
      if (mIdx >= 0 && mIdx < 12) {
        base = parts[2] + ' ' + bulanShort[mIdx] + ' ' + parts[0];
      }
    }
    base = base.replace(/[\\/?*\[\]:]/g, '-').trim().slice(0, 31) || 'Data';
    let candidate = base;
    let suffix = 2;
    while (usedNames[candidate]) {
      const tag = ' (' + suffix + ')';
      candidate = base.slice(0, 31 - tag.length) + tag;
      suffix++;
    }
    usedNames[candidate] = true;
    return candidate;
  }

  const wb = window.XLSX.utils.book_new();
  const usedNames = {};
  const sortedDates = Object.keys(grouped).sort();
  const headers = config.headers || [];

  sortedDates.forEach(function (tgl) {
    const group = grouped[tgl];
    const rows = group.nodes.map(function (tr, idx) {
      return config.mapRow(tr, idx);
    });

    const sheetData = [
      [config.sheetTitle || 'Laporan TK Harapan Bunda'],
      ['Hari, Tanggal: ' + group.hariTanggal],
      [],
      headers,
      ...rows
    ];

    const ws = window.XLSX.utils.aoa_to_sheet(sheetData);
    ws['!cols'] = headers.map(function (h, i) {
      let maxLen = String(h).length;
      rows.forEach(function (r) {
        const len = String(r[i] != null ? r[i] : '').length;
        if (len > maxLen) maxLen = len;
      });
      return { wch: Math.min(Math.max(maxLen + 3, 10), 45) };
    });

    const sheetName = formatSheetName(tgl, usedNames);
    window.XLSX.utils.book_append_sheet(wb, ws, sheetName);
  });

  window.XLSX.writeFile(wb, (config.filename || 'Laporan_TK_Harapan_Bunda') + '.xlsx');
};
