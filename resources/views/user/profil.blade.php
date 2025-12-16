@extends('layouts.app')

@section('title', 'Profil Saya')

@section('content')

<div class="row justify-content-center">
    <div class="col-md-6">

        <div class="card-modern p-4">
            <h4 class="fw-bold mb-4">Profil Saya</h4>

            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <form method="POST" action="{{ route('profil.update') }}">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Nama</label>
                    <input type="text" name="name"
                           class="form-control"
                           value="{{ old('name', $user->name) }}">
                </div>

                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email"
                           class="form-control"
                           value="{{ old('email', $user->email) }}">
                </div>

                <hr>

                <div class="mb-3">
                    <label class="form-label">Password Baru (Opsional)</label>
                    <input type="password" name="password" class="form-control">
                </div>

                <div class="mb-3">
                    <label class="form-label">Konfirmasi Password</label>
                    <input type="password" name="password_confirmation" class="form-control">
                </div>

                <button class="btn btn-main w-100">
                    Simpan Perubahan
                </button>
            </form>

        </div>

    </div>
</div>

@endsection
