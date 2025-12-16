@extends('layouts.app')

@section('title', 'Dashboard - SIRA')

@section('content')

<style>
    /* Animasi global */
.fade {
    opacity: 0;
    transform: translateX(-40px);
    animation: swipeIn 1.5s ease forwards;
}

@keyframes swipeIn {
    to {
        opacity: 1;
        transform: translateX(0);
    }
}
    /* Global card */
    .card-modern {
        background: white;
        border-radius: 16px;
        padding: 20px;
        box-shadow: 0 8px 20px rgba(0,0,0,0.06);
        transition: .25s;
    }

    .card-modern:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 26px rgba(78,115,223,0.25);
    }

    /* Dark mode compatibility */
    [data-theme="dark"] .card-modern {
        background: var(--dark-card);
    }

    /* Statistik card */
    .stat-card {
        border-radius: 16px;
        padding: 20px;
        color: white;
        box-shadow: 0 6px 20px rgba(0,0,0,0.15);
        transition: .25s;
    }

    .stat-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 10px 28px rgba(0,0,0,0.25);
    }

    .bg-main { background: linear-gradient(135deg, #4e73df, #1b4edb); }
    .bg-process { background: linear-gradient(135deg, #1cc88a, #0fae7b); }
    .bg-done { background: linear-gradient(135deg, #6f42c1, #55309e); }

    /* Quick action buttons */
    .quick-box {
        border-radius: 16px;
        padding: 20px;
        background: linear-gradient(135deg, rgba(78,115,223,0.1), rgba(33,191,157,0.2));
        transition: .25s;
    }

    .quick-box:hover {
        background: linear-gradient(135deg, #4e73df, #21bf9d);
        transform: translateY(-6px);
        color: white !important;
    }

    .quick-icon {
        font-size: 40px;
        opacity: .85;
    }

    /* Table */
    .table-wrap {
        border-radius: 16px;
        overflow: hidden;
        background: white;
        box-shadow: 0 8px 20px rgba(0,0,0,0.06);
    }

    thead {
        background: #eef1f7;
    }
</style>

{{-- =========================
      WELCOME HEADER (COLORFUL)
========================= --}}
<div class="welcome-section fade mb-4 p-4 rounded shadow-sm position-relative overflow-hidden"
     style="background: linear-gradient(135deg, #4e73df, #21bf9d, #6a5acd);
            color: white; border-radius: 16px;">

    {{-- Decorative wave --}}
    <svg style="position:absolute; bottom:-1px; left:0; width:100%; opacity:0.25;"
         viewBox="0 0 1440 320">
        <path fill="#ffffff" d="M0,224L48,197.3C96,171,192,117,288,122.7C384,128,480,192,576,208C672,224,768,192,864,160C960,128,1056,96,1152,90.7C1248,85,1344,107,1392,117.3L1440,128L1440,320L0,320Z"></path>
    </svg>

    <div class="d-flex align-items-center justify-content-between position-relative" style="z-index: 2;">

        {{-- LEFT: ICON + TEXT --}}
        <div class="d-flex align-items-center">
            <div class="me-3">
                <div style="
                    width:70px; height:70px; border-radius:14px;
                    background:rgba(255,255,255,0.30);
                    display:flex; align-items:center; justify-content:center;
                    backdrop-filter:blur(8px);
                    box-shadow:0 8px 20px rgba(0,0,0,0.25);
                ">
                    {{-- Icon diganti menjadi dokumen resmi --}}
                    <i class="bi bi-file-earmark-text-fill fs-1" style="color:white;"></i>
                </div>
            </div>

            <div>
                <h3 class="fw-bold mb-1">Halo, {{ Auth::user()->name }} 👋</h3>
                <p class="mb-0" style="opacity: 0.9; font-size: 15px;">
                    Selamat datang di <strong>SIRA</strong> — Sistem Informasi Administrasi RT Online.
                </p>
            </div>
        </div>

        {{-- RIGHT: LOGO SIRA DIPERJELAS --}}
        <div class="d-none d-md-block">
            <div style="
                width: 110px; height: 110px;
                border-radius: 16px;
                background: rgba(255,255,255,0.85);
                padding:10px;
                display:flex; align-items:center; justify-content:center;
                box-shadow:0 10px 22px rgba(0,0,0,0.28);
            ">
                <img src="{{ asset('images/logo.png') }}"
                     alt="logo sira"
                     style="width: 90px; height: auto; filter: brightness(1.2); opacity: 1;">
            </div>
        </div>

    </div>

    {{-- DESCRIPTION BOX --}}
    <div class="mt-4 p-3 rounded"
         style="background: rgba(255, 255, 255, 0.15);
                backdrop-filter: blur(6px);
                border-left: 4px solid #ffffffaa;
                z-index: 2; position: relative;">
        <h6 class="fw-bold text-white mb-2">Apa itu SIRA?</h6>
        <p class="mb-2" style="opacity: 0.95;">
            <strong>SIRA</strong> adalah sistem layanan administrasi digital tingkat RT yang dirancang untuk memudahkan warga dalam:
        </p>
        <ul class="mt-1 mb-1" style="opacity: 0.95;">
            <li>Mengajukan berbagai surat (Domisili, KK, KTP, Usaha, dll)</li>
            <li>Melacak status pengajuan secara real-time</li>
            <li>Mengunduh surat yang telah selesai diproses</li>
        </ul>
        <p class="mb-0" style="opacity: 0.95;">
            Dengan SIRA, semua proses menjadi lebih cepat, rapi, dan transparan.
        </p>
    </div>

</div>



{{-- =========================
        STATISTIK BARU
========================= --}}
<div class="row g-3 fade mb-4">
    <div class="col-md-4">
        <div class="stat-card bg-main">
            <h6 class="mb-1 text-white">Total Pengajuan</h6>
            <h2 class="fw-bold">{{ $totalPengajuan }}</h2>
        </div>
    </div>

    <div class="col-md-4">
        <div class="stat-card bg-process">
            <h6 class="mb-1 text-white">Sedang Diproses</h6>
            <h2 class="fw-bold">{{ $sedangDiproses }}</h2>
        </div>
    </div>

    <div class="col-md-4">
        <div class="stat-card bg-done">
            <h6 class="mb-1 text-white">Selesai</h6>
            <h2 class="fw-bold">{{ $selesai }}</h2>
        </div>
    </div>
</div>


{{-- =========================
       2 MAIN SECTIONS
========================= --}}
<div class="row g-4 fade mb-4">

    {{-- AKSI CEPAT --}}
    <div class="col-md-7">
        <div class="card-modern h-100">
            <h5 class="fw-bold mb-3">Aksi Cepat</h5>

            <div class="row g-3">
                <div class="col-md-6">
                    <a href="{{ route('surat.pengajuan') }}" class="text-decoration-none text-dark">
                        <div class="quick-box text-center h-100">
                            <div class="quick-icon">📄</div>
                            <h6 class="fw-bold mt-2">Ajukan Surat</h6>
                            <p class="small mb-0">Buat pengajuan baru</p>
                        </div>
                    </a>
                </div>

                <div class="col-md-6">
                    <a href="{{ route('surat.tracking') }}" class="text-decoration-none text-dark">
                        <div class="quick-box text-center h-100">
                            <div class="quick-icon">📌</div>
                            <h6 class="fw-bold mt-2">Status Surat</h6>
                            <p class="small mb-0">Lihat perkembangan pengajuan</p>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- INFORMASI RT --}}
    <div class="col-md-5">
        <div class="card-modern h-100">
            <h5 class="fw-bold mb-3">📢 Informasi RT</h5>

            <ul class="list-group list-group-flush">
                @forelse($informasi as $info)
                    <li class="list-group-item">
                        <strong>{{ $info->judul }}</strong><br>
                        <small class="text-muted">
                            {{ $info->created_at->format('d M Y') }}
                        </small>
                        <p class="mb-0 mt-1">{{ $info->isi }}</p>
                    </li>
                @empty
                    <li class="list-group-item text-muted">
                        Tidak ada informasi terbaru
                    </li>
                @endforelse
            </ul>
        </div>
    </div>

</div>



@endsection
