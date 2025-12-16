@extends('layouts.app')

@section('content')
<div class="container mt-4">

    <h4 class="fw-bold mb-3">✏️ Edit Pengajuan Surat</h4>

    <div class="card shadow-sm">
        <div class="card-body">

            <form action="{{ route('surat.update', $surat->id) }}" method="POST">
                @csrf
                @method('PUT')

                {{-- JENIS SURAT --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">Jenis Surat</label>
                    <select name="jenis_surat" class="form-select" required>
                        <option value="">-- Pilih Jenis Surat --</option>
                        @foreach (['Domisili','KTP','KK','Usaha'] as $jenis)
                            <option value="{{ $jenis }}"
                                {{ $surat->jenis_surat == $jenis ? 'selected' : '' }}>
                                {{ $jenis }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- KEPERLUAN --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">Keperluan</label>
                    <textarea name="keperluan"
                              class="form-control"
                              rows="3"
                              required>{{ $surat->keperluan }}</textarea>
                </div>

                {{-- BUTTON --}}
                <div class="d-flex justify-content-between">
                    <a href="{{ route('pengajuan.index') }}" class="btn btn-secondary">
                        Kembali
                    </a>

                    <button type="submit" class="btn btn-primary">
                        💾 Simpan Perubahan
                    </button>
                </div>

            </form>

        </div>
    </div>

</div>
@endsection
