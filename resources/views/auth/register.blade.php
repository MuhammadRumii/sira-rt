<x-auth-layout>
  <div class="card-modern p-4 p-md-5" style="max-width: 480px; width: 100%;">
      
      {{-- Branding --}}
      <div class="text-center mb-4 auth-logo-header">
          <img src="{{ asset('images/logo.png') }}" alt="Logo" style="height: 60px; width: auto;" class="mb-2">
          <div>
              <span style="background: linear-gradient(135deg, var(--primary), var(--accent)); -webkit-background-clip: text; -webkit-text-fill-color: transparent; font-weight: 800; font-size: 24px; font-family: 'Plus Jakarta Sans', sans-serif; letter-spacing: -0.5px;">SIRA</span>
              <p class="text-muted small mb-0">Sistem Informasi Administrasi RT 26</p>
          </div>
      </div>

      <div class="border-bottom pb-3 mb-4">
          <h5 class="fw-bold mb-1 text-dark-mode">Daftar Akun Warga</h5>
          <p class="text-muted small mb-0">Daftarkan NIK Anda untuk mengakses layanan digital RT 26.</p>
      </div>

      @if($errors->any())
        <div class="alert alert-danger border-0 rounded-3 mb-4 shadow-sm py-2.5">
          <div class="d-flex gap-2 align-items-start">
            <i class="bi bi-exclamation-triangle-fill text-danger fs-5" style="line-height: 1.2;"></i>
            <ul class="mb-0 ps-3 small fw-semibold text-danger">
              @foreach($errors->all() as $err)
                <li>{{ $err }}</li>
              @endforeach
            </ul>
          </div>
        </div>
      @endif

      <form method="POST" action="{{ route('register.post') }}">
        @csrf

        {{-- NAMA LENGKAP --}}
        <div class="mb-3">
          <label class="form-label text-dark-mode fw-semibold small">Nama Lengkap Sesuai KTP</label>
          <div class="input-group">
            <span class="input-group-text bg-light-mode border-end-0 text-muted"><i class="bi bi-person-fill"></i></span>
            <input name="name" value="{{ old('name') }}" required class="form-control border-start-0 ps-0" placeholder="Masukkan nama lengkap Anda">
          </div>
        </div>

        {{-- NIK --}}
        <div class="mb-3">
          <label class="form-label text-dark-mode fw-semibold small">Nomor Induk Kependudukan (NIK)</label>
          <div class="input-group">
            <span class="input-group-text bg-light-mode border-end-0 text-muted"><i class="bi bi-card-text"></i></span>
            <input name="nik" value="{{ old('nik') }}" required class="form-control border-start-0 ps-0" placeholder="Masukkan 16 digit NIK" maxlength="16">
          </div>
        </div>

        {{-- NO HANDPHONE --}}
        <div class="mb-3">
          <label class="form-label text-dark-mode fw-semibold small">Nomor Handphone (Aktif)</label>
          <div class="input-group">
            <span class="input-group-text bg-light-mode border-end-0 text-muted"><i class="bi bi-telephone-fill"></i></span>
            <input name="phone" value="{{ old('phone') }}" class="form-control border-start-0 ps-0" placeholder="Contoh: 0812xxxxxxxx">
          </div>
        </div>

        {{-- PASSWORD --}}
        <div class="mb-3">
          <label class="form-label text-dark-mode fw-semibold small">Kata Sandi</label>
          <div class="input-group">
            <span class="input-group-text bg-light-mode border-end-0 text-muted"><i class="bi bi-lock-fill"></i></span>
            <input type="password" name="password" required class="form-control border-start-0 ps-0" placeholder="Minimal 6 karakter" autocomplete="new-password">
          </div>
        </div>

        {{-- KONFIRMASI PASSWORD --}}
        <div class="mb-4">
          <label class="form-label text-dark-mode fw-semibold small">Konfirmasi Kata Sandi</label>
          <div class="input-group">
            <span class="input-group-text bg-light-mode border-end-0 text-muted"><i class="bi bi-shield-lock-fill"></i></span>
            <input type="password" name="password_confirmation" required class="form-control border-start-0 ps-0" placeholder="Ulangi kata sandi Anda" autocomplete="new-password">
          </div>
        </div>

        {{-- SUBMIT --}}
        <div class="d-grid mb-4">
          <button type="submit" class="btn btn-main py-2.5 rounded-3 fw-bold">
            <i class="bi bi-person-plus-fill me-1.5"></i> Buat Akun Warga
          </button>
        </div>

        {{-- ALTERNATIVE --}}
        <div class="text-center small">
          <span class="text-muted">Sudah memiliki akun warga?</span> 
          <a href="{{ route('login') }}" class="fw-bold text-primary text-decoration-none hover-underline ms-1">Masuk Disini</a>
        </div>
      </form>

      {{-- FOOTER NOTE --}}
      <div class="text-center mt-5 pt-3 border-top" style="font-size: 11px; color: var(--text-light-muted); font-weight: 500;">
        © {{ date('Y') }} SIRA — RT 26 Digital Citizen Service
      </div>
  </div>
</x-auth-layout>
