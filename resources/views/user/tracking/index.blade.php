@extends('layouts.app')

@section('title','Status Surat - SIRA')

@section('content')

<div class="container">

    <h4 class="fw-bold mb-4">📌 Status Surat</h4>

    @if(!$surat)
        <div class="alert alert-info rounded-3">
            Belum ada pengajuan surat saat ini.
        </div>
    @else

    {{-- CARD UTAMA --}}
    <div class="card p-4 shadow-sm rounded-4">

        <div class="mb-3">
            <h5 class="fw-bold mb-1">{{ $surat->jenis_surat }}</h5>
            <small class="text-muted">
                Diajukan pada {{ $surat->created_at->format('d M Y') }}
            </small>
        </div>

        {{-- TIMELINE --}}
        <div class="timeline mt-4">

            {{-- STEP 1 --}}
            <div class="step {{ in_array($surat->status,['pending','proses','selesai']) ? 'done' : '' }}">
                <div class="circle"></div>
                <div class="label">
                    <strong>Diajukan</strong>
                    <p>Pengajuan diterima sistem</p>
                </div>
            </div>

            {{-- STEP 2 --}}
            <div class="step {{ in_array($surat->status,['proses','selesai']) ? 'done' : '' }}">
                <div class="circle"></div>
                <div class="label">
                    <strong>Diproses RT</strong>
                    <p>Sedang diverifikasi RT</p>
                </div>
            </div>

            {{-- STEP 3 --}}
            <div class="step {{ $surat->status=='selesai' ? 'done' : '' }}">
                <div class="circle"></div>
                <div class="label">
                    <strong>Selesai</strong>
                    <p>Surat siap diunduh</p>
                </div>
            </div>

        </div>

        {{-- ACTION --}}
        <div class="mt-4">
            @if($surat->status=='selesai')
                <a href="{{ route('surat.download',$surat->id) }}"
                   class="btn btn-success rounded-pill px-4">
                    ⬇ Download Surat
                </a>
            @else
                <span class="badge bg-warning text-dark px-3 py-2">
                    ⏳ Sedang diproses
                </span>
            @endif
        </div>

    </div>
    @endif

</div>

{{-- STYLE KHUSUS --}}
<style>
.timeline{
    display:flex;
    flex-direction:column;
    gap:28px;
    position:relative;
    margin-left:14px;
}

.timeline::before{
    content:'';
    position:absolute;
    left:6px;
    top:0;
    bottom:0;
    width:2px;
    background:#e5e7eb;
}

.step{
    display:flex;
    gap:20px;
    position:relative;
}

.circle{
    width:14px;
    height:14px;
    border-radius:50%;
    background:#cbd5e1;
    margin-top:6px;
    z-index:1;
}

.step.done .circle{
    background:#21bf9d;
}

.label p{
    margin:0;
    font-size:14px;
    color:#6b7280;
}
</style>

@endsection
