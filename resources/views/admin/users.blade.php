@extends('layouts.admin')

@section('title', 'Kelola Akun Pengguna - Admin TK Harapan Bunda')

@section('content')

  <!-- Header Halaman -->
  <div class="d-flex justify-content-between align-items-center flex-wrap" style="margin-bottom: 22px; gap: 12px;">
    <div>
      <h1 class="page-header-title">Kelola Akun Pengguna</h1>
      <p class="page-header-sub mb-0">Kelola akun akses sistem login untuk Administrator dan Dewan Guru.</p>
    </div>
    <button type="button" class="btn-brand-primary" data-toggle="modal" data-target="#modalTambahUser">
      <i class="fa-solid fa-user-plus"></i> Tambah Pengguna Baru
    </button>
  </div>

  <!-- Tabel Akun Pengguna -->
  <div class="admin-card">
    <div class="table-responsive" style="margin: 0 -8px;">
      <table id="tableUsers" class="custom-table" style="width:100%">
        <thead>
          <tr>
            <th style="width: 50px; text-align: center;">No</th>
            <th>Nama Lengkap</th>
            <th style="width: 150px;">Role Akses</th>
            <th style="width: 120px;">Status</th>
            <th style="width: 150px;">Terdaftar Sejak</th>
            <th style="width: 190px; text-align: center;">Aksi</th>
          </tr>
        </thead>
        <tbody>
          @forelse($users as $index => $u)
          <tr>
            <td class="text-muted" style="text-align: center;">{{ $index + 1 }}</td>
            <td style="color: #334155; font-size: 13px;">
              {{ $u->nama }}
            </td>
            <td style="color: #334155; font-size: 13px;">
              {{ $u->role === 'admin' ? 'Administrator' : 'Guru' }}
            </td>
            <td>
              @if($u->status === 'aktif')
                <span class="badge-pill badge-green">Aktif</span>
              @else
                <span class="badge-pill badge-red">Nonaktif</span>
              @endif
            </td>
            <td style="color: #334155; font-size: 13px;">
              {{ $u->created_at ? $u->created_at->format('d M Y') : '-' }}
            </td>
            <td style="text-align: center;">
              <div class="d-flex justify-content-center" style="gap: 6px;">
                <!-- Tombol Detail -->
                <button type="button" class="btn btn-sm btn-outline-success btn-detail-user"
                  title="Lihat Detail Akun"
                  style="border-radius: 8px; padding: 4px 10px; font-size: 12px; font-weight: 600;"
                  data-id="{{ $u->id_user }}"
                  data-nama="{{ $u->nama }}"
                  data-foto="{{ $u->foto ? asset($u->foto) : '' }}"
                  data-username="{{ $u->username }}"
                  data-password="{{ $u->readable_password ?? '' }}"
                  data-role="{{ $u->role === 'admin' ? 'Administrator' : 'Guru' }}"
                  data-status="{{ $u->status === 'aktif' ? 'Aktif' : 'Nonaktif' }}"
                  data-created="{{ $u->created_at ? $u->created_at->format('d M Y') : '-' }}"
                  data-toggle="modal"
                  data-target="#modalDetailUser">
                  Detail
                </button>

                <!-- Tombol Ubah Data -->
                <button type="button" class="btn btn-sm btn-outline-primary btn-edit-user"
                  title="Ubah Data Akun"
                  style="border-radius: 8px; padding: 4px 10px; font-size: 12px; font-weight: 600;"
                  data-id="{{ $u->id_user }}"
                  data-nama="{{ $u->nama }}"
                  data-foto="{{ $u->foto ? asset($u->foto) : '' }}"
                  data-username="{{ $u->username }}"
                  data-password="{{ $u->readable_password ?? '' }}"
                  data-role="{{ $u->role }}"
                  data-status="{{ $u->status }}"
                  data-is-self="{{ Auth::id() == $u->id_user ? '1' : '0' }}"
                  data-toggle="modal"
                  data-target="#modalEditUser">
                  Edit
                </button>

                <!-- Tombol Hapus -->
                @if(Auth::id() != $u->id_user)
                  <form action="{{ route('admin.users.destroy', $u->id_user) }}" method="POST" data-confirm="Apakah Anda yakin ingin menghapus akun pengguna {{ $u->nama }} ({{ $u->username }})?" style="display: inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-outline-danger"
                      title="Hapus Akun"
                      style="border-radius: 8px; padding: 4px 10px; font-size: 12px; font-weight: 600;">
                      Hapus
                    </button>
                  </form>
                @else
                  <button type="button" class="btn btn-sm btn-outline-secondary"
                    title="Tidak dapat menghapus akun sendiri yang sedang aktif"
                    disabled
                    style="border-radius: 8px; padding: 4px 10px; font-size: 12px; font-weight: 600; opacity: 0.4; cursor: not-allowed;">
                    Hapus
                  </button>
                @endif
              </div>
            </td>
          </tr>
          @empty
          <tr>
            <td colspan="6" class="text-center py-4 text-muted">Belum ada akun pengguna terdaftar.</td>
          </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>

  <!-- Modal Detail Akun Pengguna -->
  <div class="modal fade" id="modalDetailUser" tabindex="-1" role="dialog" aria-labelledby="modalDetailUserLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
      <div class="modal-content" style="border-radius: 16px; border: none; box-shadow: 0 10px 30px rgba(0,0,0,0.1);">
        <div class="modal-header" style="border-bottom: 1px solid #f1f5f9; padding: 18px 24px;">
          <h5 class="modal-title" id="modalDetailUserLabel" style="font-weight: 700; color: #1e293b;">
            Detail Akun Pengguna
          </h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="background: none; border: none; font-size: 20px;">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body" style="padding: 20px 24px;">
          <div class="text-center mb-3">
            <img id="detail_foto_img" src="" alt="Foto Profil" class="rounded-circle" style="width: 84px; height: 84px; object-fit: cover; object-position: top; border: 2px solid #e2e8f0; display: none;">
            <div id="detail_foto_empty" class="mx-auto rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 84px; height: 84px; background: #f1f5f9; color: #94a3b8; border: 2px solid #e2e8f0;">
              <i class="fas fa-user" style="font-size: 32px;"></i>
            </div>
          </div>

          <div class="form-group mb-3">
            <label style="font-weight: 600; color: #475569; font-size: 13px;">Nama Lengkap</label>
            <input type="text" id="detail_nama" class="form-control" readonly style="border-radius: 8px; background: #f8fafc;">
          </div>

          <div class="form-group mb-3">
            <label style="font-weight: 600; color: #475569; font-size: 13px;">Username</label>
            <input type="text" id="detail_username" class="form-control" readonly style="border-radius: 8px; background: #f8fafc;">
          </div>

          <div class="form-group mb-3">
            <label style="font-weight: 600; color: #475569; font-size: 13px;">Password</label>
            <input type="text" id="detail_password" class="form-control" readonly style="border-radius: 8px; background: #f8fafc;">
          </div>

          <div class="row">
            <div class="col-md-4 form-group mb-0">
              <label style="font-weight: 600; color: #475569; font-size: 13px;">Role Akses</label>
              <input type="text" id="detail_role" class="form-control" readonly style="border-radius: 8px; background: #f8fafc;">
            </div>
            <div class="col-md-4 form-group mb-0">
              <label style="font-weight: 600; color: #475569; font-size: 13px;">Status</label>
              <input type="text" id="detail_status" class="form-control" readonly style="border-radius: 8px; background: #f8fafc;">
            </div>
            <div class="col-md-4 form-group mb-0">
              <label style="font-weight: 600; color: #475569; font-size: 13px;">Terdaftar Sejak</label>
              <input type="text" id="detail_created" class="form-control" readonly style="border-radius: 8px; background: #f8fafc;">
            </div>
          </div>
        </div>
        <div class="modal-footer" style="border-top: 1px solid #f1f5f9; padding: 14px 24px;">
          <button type="button" class="btn btn-secondary" data-dismiss="modal" style="border-radius: 8px; font-weight: 600;">Tutup</button>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal Tambah Pengguna Baru -->
  <div class="modal fade" id="modalTambahUser" tabindex="-1" role="dialog" aria-labelledby="modalTambahUserLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
      <div class="modal-content" style="border-radius: 16px; border: none; box-shadow: 0 10px 30px rgba(0,0,0,0.1);">
        <form action="{{ route('admin.users.store') }}" method="POST">
          @csrf
          <div class="modal-header" style="border-bottom: 1px solid #f1f5f9; padding: 18px 24px;">
            <h5 class="modal-title" id="modalTambahUserLabel" style="font-weight: 700; color: #1e293b;">
              Tambah Akun Pengguna
            </h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="background: none; border: none; font-size: 20px;">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body" style="padding: 20px 24px;">

            <!-- 1. Role Akses terlebih dahulu -->
            <div class="form-group mb-3">
              <label style="font-weight: 600; color: #475569; font-size: 13px;">Role Akses <span class="text-danger">*</span></label>
              <select id="add_role" name="role" class="form-control" required style="border-radius: 8px;">
                <option value="guru" selected>Guru / Pendidik</option>
                <option value="admin">Administrator</option>
              </select>
            </div>

            <!-- 2a. Pilih Guru Terdaftar (otomatis isi nama & foto) -->
            <div id="wrapPilihGuru" class="form-group mb-3">
              <label style="font-weight: 600; color: #475569; font-size: 13px;">Nama Guru Terdaftar <span class="text-danger">*</span></label>
              <select id="add_guru_nip" name="guru_nip" class="form-control" required style="border-radius: 8px;">
                <option value="">-- Pilih Guru TK Harapan Bunda --</option>
                @foreach($guruList as $g)
                  <option value="{{ $g->nip }}" data-nama="{{ $g->nama }}" data-foto="{{ $g->foto ? asset($g->foto) : '' }}">
                    {{ $g->nama }} ({{ $g->jabatan }})
                  </option>
                @endforeach
              </select>
              <small class="text-muted">Hanya guru yang terdaftar di Struktur Sekolah yang dapat dibuatkan akun. Foto profil otomatis mengikuti foto guru.</small>
            </div>

            <!-- 2b. Nama Admin (manual jika role = admin) -->
            <div id="wrapNamaAdmin" class="form-group mb-3" style="display: none;">
              <label style="font-weight: 600; color: #475569; font-size: 13px;">Nama Lengkap <span class="text-danger">*</span></label>
              <input type="text" id="add_nama_admin" name="nama" class="form-control" placeholder="Contoh: Administrator Sekolah" style="border-radius: 8px;">
            </div>

            <!-- 3. Username menggunakan Email -->
            <div class="form-group mb-3">
              <label style="font-weight: 600; color: #475569; font-size: 13px;">Username (Email) <span class="text-danger">*</span></label>
              <input type="email" name="username" class="form-control" placeholder="Contoh: nama@gmail.com" required style="border-radius: 8px;">
            </div>

            <!-- 4. Password -->
            <div class="form-group mb-0">
              <label style="font-weight: 600; color: #475569; font-size: 13px;">Password <span class="text-danger">*</span></label>
              <input type="text" name="password" class="form-control" placeholder="Minimal 6 karakter" required minlength="6" style="border-radius: 8px;">
            </div>

          </div>
          <div class="modal-footer" style="border-top: 1px solid #f1f5f9; padding: 14px 24px;">
            <button type="button" class="btn btn-secondary" data-dismiss="modal" style="border-radius: 8px; font-weight: 600;">Batal</button>
            <button type="submit" class="btn-brand-primary">
              Simpan Akun
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <!-- Modal Edit Pengguna -->
  <div class="modal fade" id="modalEditUser" tabindex="-1" role="dialog" aria-labelledby="modalEditUserLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
      <div class="modal-content" style="border-radius: 16px; border: none; box-shadow: 0 10px 30px rgba(0,0,0,0.1);">
        <form id="formEditUser" method="POST">
          @csrf
          @method('PUT')
          <div class="modal-header" style="border-bottom: 1px solid #f1f5f9; padding: 18px 24px;">
            <h5 class="modal-title" id="modalEditUserLabel" style="font-weight: 700; color: #1e293b;">
              Ubah Akun Pengguna
            </h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="background: none; border: none; font-size: 20px;">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body" style="padding: 20px 24px;">
            
            <div class="form-group mb-3">
              <label style="font-weight: 600; color: #475569; font-size: 13px;">Nama Lengkap <span class="text-danger">*</span></label>
              <input type="text" id="edit_nama" name="nama" class="form-control" required style="border-radius: 8px;">
            </div>

            <div class="form-group mb-3">
              <label style="font-weight: 600; color: #475569; font-size: 13px;">Username <span class="text-danger">*</span></label>
              <input type="text" id="edit_username" name="username" class="form-control" required style="border-radius: 8px;">
            </div>

            <div class="form-group mb-3">
              <label style="font-weight: 600; color: #475569; font-size: 13px;">Password Saat Ini</label>
              <input type="text" id="edit_current_password" class="form-control" readonly placeholder="Belum tersimpan — isi password baru di bawah untuk mengatur ulang" style="border-radius: 8px; background: #f8fafc;">
              <small class="text-muted">Password aktif pengguna saat ini (dapat dicek jika pengguna lupa sandi).</small>
            </div>

            <div class="form-group mb-3">
              <label style="font-weight: 600; color: #475569; font-size: 13px;">Password Baru (Opsional)</label>
              <input type="text" name="password" class="form-control" placeholder="Kosongkan jika tidak ingin mengubah password" minlength="6" style="border-radius: 8px;">
              <small class="text-muted">Biarkan kosong bila pengguna tetap menggunakan password di atas.</small>
            </div>

            <div class="row">
              <div class="col-md-6 mb-3">
                <label style="font-weight: 600; color: #475569; font-size: 13px;">Role Akses <span class="text-danger">*</span></label>
                <select id="edit_role" name="role" class="form-control" required style="border-radius: 8px;">
                  <option value="guru">Guru / Pendidik</option>
                  <option value="admin">Administrator</option>
                </select>
                <small id="roleWarning" class="text-warning font-weight-bold" style="display: none; font-size: 11px;">
                  Akun Anda sendiri harus tetap berstatus Administrator.
                </small>
              </div>

              <div class="col-md-6 mb-3">
                <label style="font-weight: 600; color: #475569; font-size: 13px;">Status Akun <span class="text-danger">*</span></label>
                <select id="edit_status" name="status" class="form-control" required style="border-radius: 8px;">
                  <option value="aktif">Aktif (Dapat Login)</option>
                  <option value="nonaktif">Nonaktif (Diblokir)</option>
                </select>
                <small id="statusWarning" class="text-warning font-weight-bold" style="display: none; font-size: 11px;">
                  Akun Anda sendiri tidak dapat dinonaktifkan.
                </small>
              </div>
            </div>

          </div>
          <div class="modal-footer" style="border-top: 1px solid #f1f5f9; padding: 14px 24px;">
            <button type="button" class="btn btn-secondary" data-dismiss="modal" style="border-radius: 8px; font-weight: 600;">Batal</button>
            <button type="submit" class="btn-brand-primary">
              Perbarui Akun
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>

@endsection

@section('scripts')
<script>
  $(document).ready(function() {
    // Inisialisasi DataTable untuk tabel Akun Pengguna
    $('#tableUsers').DataTable({
      language: {
        search: 'Cari:',
        lengthMenu: 'Tampilkan _MENU_ data',
        info: 'Menampilkan _START_ sampai _END_ dari _TOTAL_ data',
        infoEmpty: 'Tidak ada data yang tersedia',
        infoFiltered: '(difilter dari _MAX_ total data)',
        paginate: {
          first: 'Pertama',
          last: 'Terakhir',
          next: 'Berikutnya',
          previous: 'Sebelumnya'
        },
        zeroRecords: 'Tidak ada data pengguna yang cocok dengan pencarian',
        emptyTable: 'Belum ada data akun pengguna.'
      },
      columnDefs: [
        { orderable: false, targets: [5] } // Kolom Aksi tidak bisa diurutkan
      ],
      pageLength: 10,
      order: [[0, 'asc']]
    });

    // Toggle input Nama Guru vs Nama Admin berdasarkan Role di Modal Tambah
    function toggleTambahRoleFields() {
      const role = $('#add_role').val();
      if (role === 'guru') {
        $('#wrapPilihGuru').show();
        $('#add_guru_nip').prop('required', true);
        $('#wrapNamaAdmin').hide();
        $('#add_nama_admin').prop('required', false).val('');
      } else {
        $('#wrapPilihGuru').hide();
        $('#add_guru_nip').prop('required', false).val('');
        $('#wrapNamaAdmin').show();
        $('#add_nama_admin').prop('required', true);
      }
    }

    $('#add_role').on('change', toggleTambahRoleFields);
    toggleTambahRoleFields();

    // Handle Modal Detail User
    $(document).on('click', '.btn-detail-user', function() {
      const foto = $(this).data('foto');
      if (foto) {
        $('#detail_foto_img').attr('src', foto).show();
        $('#detail_foto_empty').hide().removeClass('d-inline-flex');
      } else {
        $('#detail_foto_img').hide().attr('src', '');
        $('#detail_foto_empty').show().addClass('d-inline-flex');
      }

      $('#detail_nama').val($(this).data('nama') || '-');
      $('#detail_username').val($(this).data('username') || '-');
      $('#detail_password').val($(this).data('password') || 'Belum tersimpan (atur ulang di Edit)');
      $('#detail_role').val($(this).data('role') || '-');
      $('#detail_status').val($(this).data('status') || '-');
      $('#detail_created').val($(this).data('created') || '-');
    });

    // Handle Modal Edit User
    $(document).on('click', '.btn-edit-user', function() {
      const id       = $(this).data('id');
      const nama     = $(this).data('nama');
      const username = $(this).data('username');
      const password = $(this).data('password');
      const role     = $(this).data('role');
      const status   = $(this).data('status');
      const isSelf   = $(this).data('is-self') == '1';

      $('#edit_nama').val(nama);
      $('#edit_username').val(username);
      $('#edit_current_password').val(password || '');
      $('#edit_role').val(role);
      $('#edit_status').val(status);

      // Jika mengedit akun sendiri, beri proteksi visual
      if (isSelf) {
        $('#edit_role').find('option[value="guru"]').attr('disabled', true);
        $('#edit_status').find('option[value="nonaktif"]').attr('disabled', true);
        $('#roleWarning').show();
        $('#statusWarning').show();
      } else {
        $('#edit_role').find('option[value="guru"]').removeAttr('disabled');
        $('#edit_status').find('option[value="nonaktif"]').removeAttr('disabled');
        $('#roleWarning').hide();
        $('#statusWarning').hide();
      }

      const updateUrl = "{{ url('/admin/users') }}/" + id;
      $('#formEditUser').attr('action', updateUrl);
    });
  });
</script>
@endsection
