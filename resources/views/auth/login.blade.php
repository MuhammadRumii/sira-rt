<x-auth-layout>
  <div class="card-auth bg-white">
      <div class="text-center mb-4">
        <img src="{{ asset('images/logo.png') }}" alt="Logo"
             style="height:200px; width:auto;">
    </div>
    <h5 class="mb-3">Masuk ke akun</h5>

    @if($errors->any())
      <div class="alert alert-danger py-2">
        {{ $errors->first() }}
      </div>
    @endif

    <form method="POST" action="{{ route('login.post') }}">
      @csrf

      <div class="mb-3">
        <label class="form-label">NIK</label>
        <input name="nik" value="{{ old('nik') }}" required class="form-control" placeholder="Masukkan NIK">
      </div>

      <div class="mb-3">
        <label class="form-label">Password</label>
        <input type="password" name="password" required class="form-control" placeholder="Password">
      </div>

      <div class="d-grid mb-2">
        <button class="btn btn-primary btn-primary-custom">Masuk</button>
      </div>

      <div class="text-center small-muted">
        Belum punya akun? <a href="{{ route('register') }}">Daftar</a>
      </div>
    </form>
    <div class="footer-note">© Sistem Informasi Administrasi RT</div>
  </div>
</x-auth-layout>
