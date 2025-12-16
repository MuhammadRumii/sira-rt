@extends('layouts.app')

@section('title','Detail Pengajuan')

@section('content')
<div class="card p-3 mb-3">
    <h5>Surat #{{ $surat->id }} - {{ $surat->jenis_surat }}</h5>
    <p><strong>Pemohon:</strong> {{ $surat->user->name }} ({{ $surat->user->nik }})</p>
    <p><strong>Keperluan:</strong> {{ $surat->keperluan }}</p>
    <p><strong>Status:</strong> {{ $surat->status }}</p>
    <p><strong>Nomor:</strong> {{ $surat->nomor_surat ?? '-' }}</p>
</div>

<div class="card p-3">
    <form action="{{ route('rt.surat.status', $surat->id) }}" method="POST">
        @csrf
        @method('PATCH')

        <div class="mb-3">
            <label class="form-label">Ubah Status</label>
            <select name="status" class="form-select" required>
                <option value="pending" @selected($surat->status=='pending')>Pending</option>
                <option value="diproses" @selected($surat->status=='diproses')>Diproses</option>
                <option value="ditolak" @selected($surat->status=='ditolak')>Ditolak</option>
                <option value="selesai" @selected($surat->status=='selesai')>Selesai</option>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Catatan (opsional)</label>
            <textarea name="catatan" class="form-control" rows="3">{{ old('catatan', $surat->catatan_rt) }}</textarea>
        </div>

        <div class="d-flex gap-2">
            <button class="btn btn-primary" type="submit">Update Status</button>
            <a href="{{ route('rt.surat.index') }}" class="btn btn-secondary">Kembali</a>
        </div>
    </form>
</div>
@endsection
