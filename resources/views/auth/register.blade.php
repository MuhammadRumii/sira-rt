<x-auth-layout>
  <div class="card-auth bg-white">
      <div class="text-center mb-4">
        <img src="{{ asset('images/logo.png') }}" alt="Logo"
             style="height:100px; width:auto;">
    </div>

    <h5 class="mb-3">Daftar Akun Warga</h5>

    @if($errors->any())
      <div class="alert alert-danger py-2">
        <ul class="mb-0">
          @foreach($errors->all() as $err)
            <li>{{ $err }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    <form method="POST" action="{{ route('register.post') }}">
      @csrf

      <div class="mb-3">
        <label class="form-label">Nama Lengkap</label>
        <input name="name" value="{{ old('name') }}" required class="form-control" placeholder="Nama lengkap">
      </div>

      <div class="mb-3">
        <label class="form-label">NIK</label>
        <input name="nik" value="{{ old('nik') }}" required class="form-control" placeholder="NIK (tanpa spasi)">
      </div>

      <div class="mb-3">
        <label class="form-label">No. Handphone</label>
        <input name="phone" value="{{ old('phone') }}" class="form-control" placeholder="0812xxxx">
      </div>

      <div class="mb-3">
        <label class="form-label">Password</label>
        <input type="password" name="password" required class="form-control" placeholder="Password minimal 6 karakter">
      </div>

      <div class="mb-3">
        <label class="form-label">Konfirmasi Password</label>
        <input type="password" name="password_confirmation" required class="form-control" placeholder="Ulangi password">
      </div>

      <div class="d-grid mb-2">
        <button class="btn btn-primary btn-primary-custom">Daftar</button>
      </div>

      <div class="text-center small-muted">
        Sudah punya akun? <a href="{{ route('login') }}">Masuk</a>
      </div>
    </form>
    <div class="footer-note">© Sistem Informasi Administrasi RT</div>
  </div>
</x-auth-layout>
