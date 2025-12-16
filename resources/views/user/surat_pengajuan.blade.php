@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card p-4 shadow-sm">
                <div class="text-center mb-4">
                    <img src="{{ asset('images/logo.png') }}" alt="Logo" style="height:80px; width:auto;">
                    <h5 class="mt-2" style="color: #04387d;">Form Pengajuan Surat</h5>
                </div>

                @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

                <form action="{{ route('surat.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Jenis Surat</label>
                        <select name="jenis_surat" class="form-control" required>
                            <option value="">-- Pilih Jenis Surat --</option>
                            <option value="KK">KK</option>
                            <option value="KTP">KTP</option>
                            <option value="Domisili">Domisili</option>
                            <option value="Usaha">Usaha</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Keperluan</label>
                        <textarea name="keperluan" class="form-control" rows="3" placeholder="Tuliskan keperluan surat" required>{{ old('keperluan') }}</textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Lampiran (opsional)</label>
                        <input type="file" name="lampiran" class="form-control">
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary btn-primary-custom">Ajukan Surat</button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>
@endsection
