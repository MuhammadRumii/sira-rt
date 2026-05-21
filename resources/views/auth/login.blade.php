<x-auth-layout>
  <div class="card-modern p-4 p-md-5" style="max-width: 440px; width: 100%;">
      
      {{-- Branding --}}
      <div class="text-center mb-4 auth-logo-header">
          <img src="{{ asset('images/logo.png') }}" alt="Logo" style="height: 70px; width: auto;" class="mb-2">
          <div>
              <span style="background: linear-gradient(135deg, var(--primary), var(--accent)); -webkit-background-clip: text; -webkit-text-fill-color: transparent; font-weight: 800; font-size: 26px; font-family: 'Plus Jakarta Sans', sans-serif; letter-spacing: -0.5px;">SIRA</span>
              <p class="text-muted small mb-0">Sistem Informasi Administrasi RT 26</p>
          </div>
      </div>

      <div class="border-bottom pb-3 mb-4">
          <h5 class="fw-bold mb-1 text-dark-mode">Masuk ke Akun</h5>
          <p class="text-muted small mb-0">Masukkan NIK dan kata sandi warga Anda.</p>
      </div>

      @if($errors->any())
        <div class="alert alert-danger border-0 rounded-3 mb-4 shadow-sm d-flex align-items-center gap-2 py-2.5">
          <i class="bi bi-exclamation-triangle-fill text-danger fs-5"></i>
          <span class="small fw-semibold text-danger">{{ $errors->first() }}</span>
        </div>
      @endif

      <form method="POST" action="{{ route('login.post') }}">
        @csrf

        {{-- NIK --}}
        <div class="mb-3">
          <label class="form-label text-dark-mode fw-semibold small">Nomor Induk Kependudukan (NIK)</label>
          <div class="input-group">
            <span class="input-group-text bg-light-mode border-end-0 text-muted"><i class="bi bi-card-text"></i></span>
            <input name="nik" value="{{ old('nik') }}" required class="form-control border-start-0 ps-0" placeholder="Masukkan 16 digit NIK" autocomplete="username">
          </div>
        </div>

        {{-- PASSWORD --}}
        <div class="mb-4">
          <div class="d-flex justify-content-between align-items-center mb-1">
            <label class="form-label text-dark-mode fw-semibold small mb-0">Kata Sandi</label>
          </div>
          <div class="input-group">
            <span class="input-group-text bg-light-mode border-end-0 text-muted"><i class="bi bi-lock-fill"></i></span>
            <input type="password" name="password" required class="form-control border-start-0 ps-0" placeholder="Masukkan kata sandi" autocomplete="current-password">
          </div>
        </div>

        {{-- SUBMIT --}}
        <div class="d-grid mb-4">
          <button type="submit" class="btn btn-main py-2.5 rounded-3 fw-bold">
            <i class="bi bi-box-arrow-in-right me-1.5"></i> Masuk Sekarang
          </button>
        </div>

        {{-- ALTERNATIVE --}}
        <div class="text-center small">
          <span class="text-muted">Belum terdaftar sebagai warga?</span> 
          <a href="{{ route('register') }}" class="fw-bold text-primary text-decoration-none hover-underline ms-1">Daftar Akun Baru</a>
        </div>
      </form>

      {{-- FOOTER NOTE --}}
      <div class="text-center mt-5 pt-3 border-top" style="font-size: 11px; color: var(--text-light-muted); font-weight: 500;">
        © {{ date('Y') }} SIRA — RT 26 Digital Citizen Service
      </div>
  </div>
</x-auth-layout>
