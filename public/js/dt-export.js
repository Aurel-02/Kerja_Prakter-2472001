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

    const { headers, rows } = extractData();
    if (rows.length === 0) {
      if (typeof window.showToast === 'function') {
        window.showToast('Tidak ada data untuk diekspor.', 'info');
      }
      return;
    }

    const sheetData = [[title], [], headers, ...rows];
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
    window.XLSX.writeFile(wb, filename + '.xlsx');
  }

  function exportPdf() {
    if (typeof window.pdfMake === 'undefined') {
      if (typeof window.showToast === 'function') {
        window.showToast('Library PDF belum termuat. Periksa koneksi internet.', 'error');
      }
      return;
    }

    if (typeof opts.customPdf === 'function') {
      opts.customPdf(dtInstance, opts);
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
          text: title,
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

    window.pdfMake.createPdf(docDefinition).download(filename + '.pdf');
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
