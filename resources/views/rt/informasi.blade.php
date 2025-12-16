@extends('rt.layouts.app')

@section('title', 'Informasi RT')

@section('content')
<h4 class="mb-4">Informasi RT</h4>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="card mb-4">
    <div class="card-body">
        <form method="POST" action="{{ route('rt.informasi.store') }}">
            @csrf
            <div class="mb-3">
                <label class="form-label">Judul Informasi</label>
                <input type="text" name="judul" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Isi Informasi</label>
                <textarea name="isi" rows="4" class="form-control" required></textarea>
            </div>

            <button class="btn btn-primary">Simpan Informasi</button>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header">Daftar Informasi</div>
    <ul class="list-group list-group-flush">
        @forelse($informasi as $info)
            <li class="list-group-item">
                <strong>{{ $info->judul }}</strong><br>
                <small class="text-muted">{{ $info->created_at->format('d M Y') }}</small>
                <p class="mb-0">{{ $info->isi }}</p>
            </li>
        @empty
            <li class="list-group-item text-muted">Belum ada informasi</li>
        @endforelse
    </ul>
</div>
@endsection
