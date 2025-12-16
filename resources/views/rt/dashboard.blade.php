@extends('rt.layouts.app')

@section('title', 'Dashboard RT')

@section('content')
<h4 class="mb-1">Dashboard RT</h4>
<p class="text-muted mb-4">Ringkasan aktivitas dan pengajuan surat warga</p>

{{-- STATISTIK --}}
<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="card shadow-sm border-0">
            <div class="card-body text-center">
                <small class="text-muted">Total Surat</small>
                <h3 class="fw-bold">{{ $total }}</h3>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow-sm border-0">
            <div class="card-body text-center">
                <small class="text-muted">Pending</small>
                <h3 class="fw-bold text-warning">{{ $pending }}</h3>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow-sm border-0">
            <div class="card-body text-center">
                <small class="text-muted">Diproses</small>
                <h3 class="fw-bold text-info">{{ $diproses }}</h3>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow-sm border-0">
            <div class="card-body text-center">
                <small class="text-muted">Selesai</small>
                <h3 class="fw-bold text-success">{{ $selesai }}</h3>
            </div>
        </div>
    </div>
</div>

{{-- KONTEN TAMBAHAN --}}
<div class="row g-4">

    {{-- SURAT TERBARU --}}
    <div class="col-md-8">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white fw-semibold">
                🧾 Surat Terbaru
            </div>

            <div class="card-body p-0">
                <table class="table table-striped mb-0">
                    <thead>
                        <tr>
                            <th>Nama Warga</th>
                            <th>Jenis Surat</th>
                            <th>Status</th>
                            <th>Tanggal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($suratTerbaru as $s)
                        <tr>
                            <td>{{ $s->user->name ?? '-' }}</td>
                            <td>{{ ucfirst($s->jenis_surat) }}</td>
                            <td>
                                <span class="badge bg-{{ 
                                    $s->status == 'pending' ? 'warning' :
                                    ($s->status == 'diproses' ? 'info' : 'success')
                                }}">
                                    {{ ucfirst($s->status) }}
                                </span>
                            </td>
                            <td>{{ $s->created_at->format('d M Y') }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted py-3">
                                Belum ada pengajuan surat
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- INFO & QUICK ACTION --}}
    <div class="col-md-4">
        <div class="card shadow-sm border-0 mb-3">
            <div class="card-body">
                <h6 class="fw-bold mb-2">📌 Informasi</h6>
                <p class="mb-1">• Pastikan surat diproses maksimal 1x24 jam</p>
                <p class="mb-0">• Status “Selesai” otomatis membuat PDF</p>
            </div>
        </div>

        <div class="card shadow-sm border-0">
            <div class="card-body">
                <h6 class="fw-bold mb-3">⚡ Aksi Cepat</h6>
                <a href="{{ route('rt.surat') }}" class="btn btn-sm btn-primary w-100 mb-2">
                    Kelola Surat Masuk
                </a>
            </div>
        </div>
    </div>

</div>
@endsection
