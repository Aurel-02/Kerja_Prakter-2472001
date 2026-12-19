<div class="fasilitas-grid">
  @forelse($fasilitas as $item)
  <div class="fasilitas-item js-fasilitas-detail"
    data-judul="{{ $item->judul }}"
    data-foto="{{ $item->foto_url }}"
    data-deskripsi="{{ $item->deskripsi ?: 'Tidak ada deskripsi tambahan.' }}">
    <img src="{{ $item->foto_url }}" alt="{{ $item->judul }}" referrerpolicy="no-referrer" class="img-fluid fasilitas-img-placeholder">
    <div class="fasilitas-caption">{{ $item->judul }}</div>
  </div>
  @empty
  <div class="col-12 text-center text-muted py-4">Belum ada foto fasilitas terpasang.</div>
  @endforelse
</div>

@once
<!-- Modal Detail Foto Fasilitas -->
<div class="modal fade" id="modalDetailFasilitas" tabindex="-1" role="dialog" aria-labelledby="detailFasilitasJudul" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
    <div class="modal-content" style="border-radius: 14px; border: none; overflow: hidden; box-shadow: 0 12px 36px rgba(0,0,0,0.2);">
      <div class="modal-header" style="border-bottom: 1px solid #f1f5f9; padding: 14px 20px;">
        <h5 class="modal-title" id="detailFasilitasJudul" style="font-weight: 700; color: #1e293b;">-</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="background: none; border: none; font-size: 22px; color: #64748b; cursor: pointer;">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body" style="padding: 20px;">
        <div class="text-center mb-3">
          <img id="detailFasilitasImg" src="" alt="" referrerpolicy="no-referrer" style="max-width: 100%; max-height: 440px; border-radius: 10px; object-fit: contain;">
        </div>
        <p id="detailFasilitasDeskripsi" class="mb-0 text-muted" style="font-size: 0.95rem; line-height: 1.65; text-align: center;"></p>
      </div>
    </div>
  </div>
</div>

<script>
  document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.js-fasilitas-detail').forEach(function (card) {
      card.addEventListener('click', function () {
        var judul = this.getAttribute('data-judul') || '-';
        var foto = this.getAttribute('data-foto') || '';
        var deskripsi = this.getAttribute('data-deskripsi') || '-';

        document.getElementById('detailFasilitasJudul').textContent = judul;
        var imgEl = document.getElementById('detailFasilitasImg');
        imgEl.src = foto;
        imgEl.alt = judul;
        document.getElementById('detailFasilitasDeskripsi').textContent = deskripsi;

        if (window.jQuery && typeof window.jQuery('#modalDetailFasilitas').modal === 'function') {
          window.jQuery('#modalDetailFasilitas').modal('show');
        }
      });
    });
  });
</script>
@endonce
