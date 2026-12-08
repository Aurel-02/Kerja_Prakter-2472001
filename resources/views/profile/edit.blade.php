@extends(auth()->check() && auth()->user()->role === 'admin' ? 'layouts.admin' : 'layouts.guru')

@section('title', 'Edit Profil - ' . (auth()->check() && auth()->user()->role === 'admin' ? 'Portal Admin' : 'Portal Guru'))

@section('content')

  <!-- Header Halaman -->
  <div style="margin-bottom: 22px;">
    <h1 class="page-header-title">Edit Profil</h1>
    <p class="page-header-sub mb-0">Perbarui foto profil, nama lengkap, username, atau password akun Anda.</p>
  </div>

  <div class="admin-card" style="max-width: 720px;">
    <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
      @csrf
      @method('PUT')

      <!-- Foto Profil & Role -->
      <div class="d-flex align-items-center flex-wrap mb-4 pb-3" style="gap: 18px; border-bottom: 1px solid #f1f5f9;">
        <div id="profileAvatarWrap">
          @if($user->foto)
            <img id="profileAvatarPreview" src="{{ asset($user->foto) }}" alt="Foto Profil" class="rounded-circle" style="width: 76px; height: 76px; object-fit: cover; border: 2px solid #e2e8f0;">
          @else
            <i id="profileDefaultIcon" class="fas fa-user-circle" style="font-size: 76px; color: #cbd5e1; line-height: 1;"></i>
            <img id="profileAvatarPreview" src="" alt="Foto Profil" class="rounded-circle d-none" style="width: 76px; height: 76px; object-fit: cover; border: 2px solid #e2e8f0;">
          @endif
        </div>
        <div style="flex: 1; min-width: 220px;">
          <div style="font-weight: 700; color: #1e293b; font-size: 14px; margin-bottom: 4px;">
            Foto Profil
          </div>
          <input type="file" id="inputFotoProfil" name="foto" class="form-control-file" accept="image/jpeg,image/png,image/webp" style="font-size: 12.5px;">
          <small class="text-muted d-block mt-1">Opsional. Format JPG, PNG, atau WEBP (maks. 2MB).</small>
        </div>
      </div>

      <div class="form-group mb-3">
        <label style="font-weight: 700; color: #1e293b; font-size: 13.5px;">Role Akun</label>
        <input type="text" class="form-control" value="{{ $user->role === 'admin' ? 'Administrator' : 'Guru' }}" disabled style="border-radius: 8px; font-size: 13.5px; background: #f8fafc; font-weight: 600; color: #334155;">
      </div>

      <div class="form-group mb-3">
        <label style="font-weight: 700; color: #1e293b; font-size: 13.5px;">Nama Lengkap <span class="text-danger">*</span></label>
        <input type="text" name="nama" class="form-control" value="{{ old('nama', $user->nama) }}" required style="border-radius: 8px; font-size: 13.5px;">
      </div>

      <div class="form-group mb-4">
        <label style="font-weight: 700; color: #1e293b; font-size: 13.5px;">Username (Email) <span class="text-danger">*</span></label>
        <input type="text" name="username" class="form-control" value="{{ old('username', $user->username) }}" required style="border-radius: 8px; font-size: 13.5px;">
      </div>

      <hr style="border-top: 1px solid #f1f5f9; margin: 20px 0;">

      <div class="row">
        <div class="col-md-6 form-group mb-3">
          <label style="font-weight: 700; color: #1e293b; font-size: 13.5px;">Password Baru</label>
          <input type="password" name="password" class="form-control" placeholder="Kosongkan jika tidak ingin mengubah" autocomplete="new-password" style="border-radius: 8px; font-size: 13.5px;">
          <small class="text-muted">Minimal 6 karakter.</small>
        </div>
        <div class="col-md-6 form-group mb-3">
          <label style="font-weight: 700; color: #1e293b; font-size: 13.5px;">Konfirmasi Password Baru</label>
          <input type="password" name="password_confirmation" class="form-control" placeholder="Ulangi password baru" autocomplete="new-password" style="border-radius: 8px; font-size: 13.5px;">
        </div>
      </div>

      <div class="d-flex justify-content-end pt-3" style="border-top: 1px solid #f1f5f9;">
        <button type="submit" class="btn-brand-primary" style="padding: 9px 22px; font-size: 13.5px;">
          <i class="fas fa-save mr-1"></i> Simpan Perubahan
        </button>
      </div>
    </form>
  </div>

@endsection

@section('scripts')
<script>
  document.getElementById('inputFotoProfil')?.addEventListener('change', function (e) {
    const file = e.target.files && e.target.files[0];
    if (!file) return;
    const reader = new FileReader();
    reader.onload = function (ev) {
      const preview = document.getElementById('profileAvatarPreview');
      const defIcon = document.getElementById('profileDefaultIcon');
      if (preview) {
        preview.src = ev.target.result;
        preview.classList.remove('d-none');
      }
      if (defIcon) {
        defIcon.classList.add('d-none');
      }
    };
    reader.readAsDataURL(file);
  });
</script>
@endsection
