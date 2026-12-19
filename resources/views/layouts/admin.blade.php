<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="utf-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
  <title>@yield('title', 'Admin - TK Harapan Bunda')</title>

  <!-- Google Font: Plus Jakarta Sans & Nunito -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

  <!-- Font Awesome 6 & SB Admin 2 Icons -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" />
  <link href="{{ asset('sb-admin-2/vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet" type="text/css">

  <!-- SB Admin 2 Template CSS -->
  <link href="{{ asset('sb-admin-2/css/sb-admin-2.min.css') }}" rel="stylesheet">

  <!-- DataTables CSS -->
  <link rel="stylesheet" href="{{ asset('adward/css/datatables/datatables.min.css') }}" />

  <!-- Portal Shared & Admin Theme Stylesheets -->
  <link rel="stylesheet" href="{{ asset('css/portal.css') }}?v=7" />
  <link rel="stylesheet" href="{{ asset('css/admin.css') }}?v=4" />
  <link rel="stylesheet" href="{{ asset('css/toast.css') }}?v=1" />

  @yield('styles')
</head>

<body id="page-top">

  <!-- Page Wrapper (SB Admin 2) -->
  <div id="wrapper">

    <!-- ================= SIDEBAR (HIJAU TEMA TK HARAPAN BUNDA) ================= -->
    <ul class="navbar-nav bg-gradient-tk sidebar sidebar-dark accordion" id="accordionSidebar">

      <!-- Sidebar - Brand -->
      <a class="sidebar-brand d-flex align-items-center justify-content-center" href="{{ route('admin.dashboard') }}">
        <div class="sidebar-brand-icon rotate-n-15">
          <i class="fas fa-graduation-cap"></i>
        </div>
        <div class="sidebar-brand-text mx-2">Portal Admin</div>
      </a>

      <hr class="sidebar-divider my-0">

      <!-- Menu Utama -->
      <div class="sidebar-heading mt-3">Menu Utama</div>

      <li class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('admin.dashboard') }}">
          <i class="fas fa-fw fa-tachometer-alt"></i>
          <span>Dashboard</span>
        </a>
      </li>

      @php
        $isPenjemputanNav = (request()->routeIs('admin.absensi') && request('tab') === 'penjemputan') || request()->routeIs('admin.scan-qr*', 'admin.riwayat-penjemputan*');
        $isPresensiNav = (request()->routeIs('admin.absensi*') && request('tab') !== 'penjemputan') || request()->routeIs('admin.riwayat-presensi*');
      @endphp

      <li class="nav-item {{ $isPresensiNav ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('admin.absensi') }}">
          <i class="fas fa-fw fa-clipboard-check"></i>
          <span>Presensi Kehadiran</span>
        </a>
      </li>

      <li class="nav-item {{ $isPenjemputanNav ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('admin.absensi', ['tab' => 'penjemputan']) }}">
          <i class="fas fa-fw fa-qrcode"></i>
          <span>Penjemputan Pulang</span>
        </a>
      </li>

      <hr class="sidebar-divider">

      <!-- Data Sekolah -->
      <div class="sidebar-heading">Data Sekolah</div>

      <li class="nav-item {{ request()->routeIs('admin.sekolah*', 'admin.guru*', 'admin.kurikulum*', 'admin.kalender*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('admin.sekolah') }}">
          <i class="fas fa-fw fa-school"></i>
          <span>Profil Sekolah</span>
        </a>
      </li>

      <li class="nav-item {{ request()->routeIs('admin.siswa') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('admin.siswa') }}">
          <i class="fas fa-fw fa-user-graduate"></i>
          <span>Data Siswa</span>
        </a>
      </li>

      <li class="nav-item {{ request()->routeIs('admin.orang-tua') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('admin.orang-tua') }}">
          <i class="fas fa-fw fa-users"></i>
          <span>Data Orang Tua</span>
        </a>
      </li>

      <hr class="sidebar-divider">

      <!-- Media & Konten -->
      <div class="sidebar-heading">Media &amp; Konten</div>

      <li class="nav-item {{ request()->routeIs('admin.galeri') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('admin.galeri') }}">
          <i class="fas fa-fw fa-images"></i>
          <span>Galeri Foto</span>
        </a>
      </li>

      <hr class="sidebar-divider">

      <!-- Sistem -->
      <div class="sidebar-heading">Sistem</div>

      <li class="nav-item {{ request()->routeIs('admin.users*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('admin.users') }}">
          <i class="fas fa-fw fa-users-cog"></i>
          <span>Kelola Pengguna</span>
        </a>
      </li>

      <li class="nav-item">
        <form action="{{ route('logout') }}" method="POST" id="logoutFormSidebar" style="display: none;">
          @csrf
        </form>
        <a class="nav-link" href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logoutFormSidebar').submit();">
          <i class="fas fa-fw fa-sign-out-alt"></i>
          <span>Logout</span>
        </a>
      </li>

      <hr class="sidebar-divider d-none d-md-block">

      <!-- Sidebar Toggler (Sidebar) -->
      <div class="text-center d-none d-md-inline">
        <button class="rounded-circle border-0" id="sidebarToggle"></button>
      </div>

    </ul>
    <!-- End of Sidebar -->

    <!-- Content Wrapper -->
    <div id="content-wrapper" class="d-flex flex-column">

      <!-- Main Content -->
      <div id="content">

        <!-- Topbar -->
        <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">

          <!-- Sidebar Toggle (Topbar) -->
          <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3" style="color: #16a34a;">
            <i class="fa fa-bars"></i>
          </button>

          <!-- Topbar Navbar -->
          <ul class="navbar-nav ml-auto">

            <!-- Nav Item - User Profile Icon -->
            <li class="nav-item">
              <a class="nav-link px-2" href="{{ route('profile.edit') }}" title="Edit Profil">
                @if(auth()->check() && auth()->user()->foto)
                  <img src="{{ asset(auth()->user()->foto) }}" alt="Profil" class="rounded-circle" style="width: 30px; height: 30px; object-fit: cover; border: 2px solid #dcfce7;">
                @else
                  <i class="fas fa-user-circle text-gray-600" style="font-size: 1.65rem;"></i>
                @endif
              </a>
            </li>

          </ul>

        </nav>
        <!-- End of Topbar -->

        <!-- Begin Page Content -->
        <div class="container-fluid pb-4">

          @yield('content')

        </div>
        <!-- /.container-fluid -->

      </div>
      <!-- End of Main Content -->

    </div>
    <!-- End of Content Wrapper -->

  </div>
  <!-- End of Page Wrapper -->

  <!-- Scroll to Top Button-->
  <a class="scroll-to-top rounded" href="#page-top">
    <i class="fas fa-angle-up"></i>
  </a>

  <!-- SB Admin 2 Core JavaScript -->
  <script src="{{ asset('sb-admin-2/vendor/jquery/jquery.min.js') }}"></script>
  <script src="{{ asset('sb-admin-2/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
  <script src="{{ asset('sb-admin-2/vendor/jquery-easing/jquery.easing.min.js') }}"></script>
  <script src="{{ asset('sb-admin-2/js/sb-admin-2.min.js') }}"></script>

  <!-- DataTables JS & Export Libraries (Excel SheetJS & PDF pdfmake) -->
  <script src="{{ asset('adward/js/datatables/datatables.min.js') }}"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>
  <script src="{{ asset('js/dt-export.js') }}?v=6"></script>

  <!-- Chart.js CDN -->
  <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>

  <!-- Modal Konfirmasi Hapus Global -->
  <div class="modal fade" id="modalKonfirmasiHapus" tabindex="-1" role="dialog" aria-labelledby="modalKonfirmasiHapusLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document" style="max-width: 420px;">
      <div class="modal-content" style="border-radius: 16px; border: none; box-shadow: 0 12px 32px rgba(0,0,0,0.15);">
        <div class="modal-header" style="border-bottom: 1px solid #f1f5f9; padding: 16px 22px;">
          <h5 class="modal-title" id="modalKonfirmasiHapusLabel" style="font-weight: 700; color: #1e293b; font-size: 16px;">
            Konfirmasi Hapus
          </h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="background: none; border: none; font-size: 20px;">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body" style="padding: 20px 22px;">
          <p id="deleteConfirmMessage" class="mb-0" style="color: #475569; font-size: 13.5px; line-height: 1.6;">
            Apakah Anda yakin ingin menghapus data ini?
          </p>
        </div>
        <div class="modal-footer" style="border-top: 1px solid #f1f5f9; padding: 14px 22px;">
          <button type="button" class="btn btn-secondary" data-dismiss="modal" style="border-radius: 8px; font-weight: 600;">Batal</button>
          <button type="button" id="btnConfirmDeleteSubmit" class="btn btn-danger" style="border-radius: 8px; font-weight: 600;">Ya, Hapus</button>
        </div>
      </div>
    </div>
  </div>

  <!-- Toast JS -->
  <script src="{{ asset('js/toast.js') }}?v=4"></script>
  <script>
    document.addEventListener('DOMContentLoaded', function() {
      @if(session('success'))
        showToast(@json(session('success')), 'success');
      @endif
      @if(session('error'))
        showToast(@json(session('error')), 'error');
      @endif
      @if($errors->any())
        @foreach($errors->all() as $error)
          showToast(@json($error), 'error', 5500);
        @endforeach
      @endif

      let pendingDeleteForm = null;
      $(document).on('submit', 'form[data-confirm]', function(e) {
        if (this.dataset.confirmed === 'true') {
          return true;
        }
        e.preventDefault();
        pendingDeleteForm = this;
        const msg = $(this).data('confirm') || 'Apakah Anda yakin ingin menghapus data ini?';
        $('#deleteConfirmMessage').text(msg);
        $('#modalKonfirmasiHapus').modal('show');
      });

      $('#btnConfirmDeleteSubmit').on('click', function() {
        if (pendingDeleteForm) {
          pendingDeleteForm.dataset.confirmed = 'true';
          const formToSubmit = pendingDeleteForm;
          pendingDeleteForm = null;
          $('#modalKonfirmasiHapus').modal('hide');
          HTMLFormElement.prototype.submit.call(formToSubmit);
        }
      });

      $('#modalKonfirmasiHapus').on('hidden.bs.modal', function() {
        pendingDeleteForm = null;
      });
    });
  </script>

  @yield('scripts')
</body>

</html>
