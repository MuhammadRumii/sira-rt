@extends('layouts.app')

@section('title', 'Dashboard - SIRA')

@section('content')

{{-- ==========================================
      INSTANT DOWNLOAD BANNER FOR FINISHED LETTERS
========================================== --}}
@php
    $latestCompleted = $surats->where('status', 'selesai')->first();
@endphp

@if($latestCompleted)
<div class="download-banner mb-4">
    <div class="d-flex align-items-center gap-3">
        <div style="font-size: 32px;" class="text-accent animate-bounce">
            <i class="bi bi-file-earmark-pdf-fill text-warning"></i>
        </div>
        <div>
            <h6 class="fw-bold mb-1 text-white">Surat Anda Telah Selesai!</h6>
            <p class="mb-0 small text-white-50">
                Surat keterangan <strong>{{ $latestCompleted->jenis_surat }}</strong> (No: {{ $latestCompleted->nomor_surat }}) telah disetujui RT 26 dan ditandatangani secara digital.
            </p>
        </div>
    </div>
    <a href="{{ route('surat.download', $latestCompleted->id) }}" class="btn btn-light fw-bold rounded-3 px-4 shadow-sm text-dark hover-scale">
        <i class="bi bi-cloud-arrow-down-fill me-1"></i> Unduh PDF
    </a>
</div>
@endif

{{-- ==========================================
      WELCOME HERO + DIGITAL CITIZEN CARD ROW
========================================== --}}
<div class="row g-4 mb-4 align-items-stretch">
    
    {{-- WELCOME HERO SECTION --}}
    <div class="col-lg-8">
        <div class="welcome-section h-100 p-4 rounded shadow-sm d-flex flex-column justify-content-between">
            <div class="d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center">
                    <div class="me-3">
                        <div style="
                            width: 60px; height: 60px; border-radius: 14px;
                            background: rgba(255,255,255,0.2);
                            display: flex; align-items: center; justify-content: center;
                            backdrop-filter: blur(8px);
                            box-shadow: 0 8px 20px rgba(0,0,0,0.15);
                        ">
                            <i class="bi bi-person-workspace fs-2 text-white"></i>
                        </div>
                    </div>
                    <div>
                        <h3 class="fw-bold mb-1 text-white">Halo, {{ Auth::user()->name }} 👋</h3>
                        <p class="mb-0 text-white-50" style="font-size: 14px;">
                            Selamat datang di portal administrasi mandiri warga RT 26 Kelurahan SIRA.
                        </p>
                    </div>
                </div>
            </div>

            <div class="mt-4 p-3 rounded" style="background: rgba(255, 255, 255, 0.1); backdrop-filter: blur(6px); border-left: 4px solid rgba(255, 255, 255, 0.6);">
                <h6 class="fw-bold text-white mb-2" style="font-size: 14px;">Layanan Administrasi Digital</h6>
                <p class="mb-0 text-white-50 small" style="line-height: 1.6;">
                    Ajukan surat pengantar (KTP, KK, Domisili, SKU) secara praktis, pantau progresnya secara instan, dan unduh dokumen sah ber-barcode Anda secara langsung. Seluruh alur bersifat digital, transparan, dan efisien.
                </p>
            </div>
        </div>
    </div>

    {{-- MINIATURE DIGITAL CITIZEN CARD --}}
    <div class="col-lg-4">
        <div class="warga-card h-100 d-flex flex-column justify-content-between">
            <div>
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <small class="text-white-50 d-block font-monospace" style="font-size: 9px; letter-spacing: 0.1em;">REPUBLIK INDONESIA</small>
                        <h6 class="fw-bold mb-0 text-white" style="font-size: 13px;">WARGA DIGITAL RT 26</h6>
                    </div>
                    <span class="warga-card-badge">AKTIF</span>
                </div>

                <div class="mb-3">
                    <p class="mb-0 text-white-50" style="font-size: 10px;">NAMA LENGKAP</p>
                    <p class="fw-bold mb-0 text-white" style="font-size: 14px; letter-spacing: 0.02em;">{{ strtoupper(Auth::user()->name) }}</p>
                </div>

                <div class="row g-2">
                    <div class="col-7">
                        <p class="mb-0 text-white-50" style="font-size: 10px;">NOMOR INDUK KEPENDUDUKAN</p>
                        <p class="fw-bold mb-0 text-white font-monospace" style="font-size: 12px;">{{ Auth::user()->nik }}</p>
                    </div>
                    <div class="col-5 text-end">
                        <p class="mb-0 text-white-50" style="font-size: 10px;">STATUS HUKUM</p>
                        <p class="fw-bold mb-0 text-accent" style="font-size: 11px;">TERVERIFIKASI</p>
                    </div>
                </div>
            </div>

            <div class="mt-3">
                <div class="p-2 bg-white rounded-3 d-flex justify-content-center align-items-center" style="opacity: 0.85; height: 38px;">
                    <svg style="width: 100%; height: 26px;">
                        <rect x="10" y="2" width="2" height="22" fill="black"/>
                        <rect x="14" y="2" width="4" height="22" fill="black"/>
                        <rect x="20" y="2" width="1" height="22" fill="black"/>
                        <rect x="23" y="2" width="3" height="22" fill="black"/>
                        <rect x="28" y="2" width="1" height="22" fill="black"/>
                        <rect x="32" y="2" width="4" height="22" fill="black"/>
                        <rect x="38" y="2" width="2" height="22" fill="black"/>
                        <rect x="42" y="2" width="1" height="22" fill="black"/>
                        <rect x="45" y="2" width="3" height="22" fill="black"/>
                        <rect x="50" y="2" width="2" height="22" fill="black"/>
                        <rect x="54" y="2" width="4" height="22" fill="black"/>
                        <rect x="60" y="2" width="1" height="22" fill="black"/>
                        <rect x="64" y="2" width="3" height="22" fill="black"/>
                        <rect x="69" y="2" width="2" height="22" fill="black"/>
                        <rect x="73" y="2" width="4" height="22" fill="black"/>
                        <rect x="79" y="2" width="1" height="22" fill="black"/>
                        <rect x="82" y="2" width="2" height="22" fill="black"/>
                        <rect x="86" y="2" width="3" height="22" fill="black"/>
                        <rect x="91" y="2" width="1" height="22" fill="black"/>
                        <rect x="94" y="2" width="4" height="22" fill="black"/>
                        <rect x="100" y="2" width="2" height="22" fill="black"/>
                        <rect x="104" y="2" width="1" height="22" fill="black"/>
                        <rect x="108" y="2" width="3" height="22" fill="black"/>
                        <rect x="113" y="2" width="2" height="22" fill="black"/>
                        <rect x="117" y="2" width="4" height="22" fill="black"/>
                        <rect x="123" y="2" width="1" height="22" fill="black"/>
                        <rect x="126" y="2" width="3" height="22" fill="black"/>
                        <rect x="131" y="2" width="2" height="22" fill="black"/>
                        <rect x="135" y="2" width="4" height="22" fill="black"/>
                        <rect x="141" y="2" width="1" height="22" fill="black"/>
                        <rect x="144" y="2" width="2" height="22" fill="black"/>
                        <rect x="148" y="2" width="3" height="22" fill="black"/>
                        <rect x="153" y="2" width="1" height="22" fill="black"/>
                        <rect x="156" y="2" width="4" height="22" fill="black"/>
                        <rect x="162" y="2" width="2" height="22" fill="black"/>
                        <rect x="166" y="2" width="1" height="22" fill="black"/>
                        <rect x="170" y="2" width="3" height="22" fill="black"/>
                        <rect x="175" y="2" width="2" height="22" fill="black"/>
                        <rect x="179" y="2" width="4" height="22" fill="black"/>
                        <rect x="185" y="2" width="1" height="22" fill="black"/>
                        <rect x="188" y="2" width="3" height="22" fill="black"/>
                        <rect x="193" y="2" width="2" height="22" fill="black"/>
                        <rect x="197" y="2" width="4" height="22" fill="black"/>
                        <rect x="203" y="2" width="1" height="22" fill="black"/>
                        <rect x="206" y="2" width="2" height="22" fill="black"/>
                        <rect x="210" y="2" width="3" height="22" fill="black"/>
                        <rect x="215" y="2" width="1" height="22" fill="black"/>
                        <rect x="218" y="2" width="4" height="22" fill="black"/>
                        <rect x="224" y="2" width="2" height="22" fill="black"/>
                        <rect x="228" y="2" width="1" height="22" fill="black"/>
                        <rect x="232" y="2" width="3" height="22" fill="black"/>
                        <rect x="237" y="2" width="2" height="22" fill="black"/>
                        <rect x="241" y="2" width="4" height="22" fill="black"/>
                        <rect x="247" y="2" width="1" height="22" fill="black"/>
                    </svg>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- ==========================================
      HSL STATE STATS CARDS
========================================== --}}
<div class="row g-4 mb-4">
    <div class="col-md-4">
        <div class="stat-card stat-primary">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <span class="text-muted d-block small mb-1 fw-bold text-uppercase" style="letter-spacing: 0.05em;">Total Pengajuan</span>
                    <h2 class="fw-bold mb-0 text-dark-mode" style="font-size: 32px;">{{ $totalPengajuan }}</h2>
                </div>
                <div class="stat-icon-wrapper">
                    <i class="bi bi-file-earmark-stack-fill"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="stat-card stat-success">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <span class="text-muted d-block small mb-1 fw-bold text-uppercase" style="letter-spacing: 0.05em;">Sedang Diproses</span>
                    <h2 class="fw-bold mb-0 text-dark-mode" style="font-size: 32px;">{{ $sedangDiproses }}</h2>
                </div>
                <div class="stat-icon-wrapper">
                    <i class="bi bi-arrow-repeat text-accent"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="stat-card stat-warning">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <span class="text-muted d-block small mb-1 fw-bold text-uppercase" style="letter-spacing: 0.05em;">Surat Selesai</span>
                    <h2 class="fw-bold mb-0 text-dark-mode" style="font-size: 32px;">{{ $selesai }}</h2>
                </div>
                <div class="stat-icon-wrapper">
                    <i class="bi bi-check-circle-fill text-warning"></i>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- ==========================================
       QUICK ACTIONS + COMMUNITY ANNOUNCEMENTS
========================================== --}}
<div class="row g-4 mb-4">

    {{-- QUICK ACTIONS --}}
    <div class="col-lg-7">
        <div class="card-modern h-100">
            <h5 class="fw-bold mb-4 d-flex align-items-center gap-2">
                <i class="bi bi-lightning-charge-fill text-primary" style="font-size: 18px;"></i>
                <span>Aksi Cepat Layanan</span>
            </h5>

            <div class="row g-3">
                <div class="col-md-6">
                    <a href="{{ route('surat.pengajuan') }}" class="text-decoration-none">
                        <div class="quick-box text-center p-4 border rounded-4 d-flex flex-column align-items-center justify-content-center h-100" style="cursor: pointer; border-color: var(--border-light) !important;">
                            <div class="quick-icon mb-2">📄</div>
                            <h6 class="fw-bold mb-1 text-dark-mode">Ajukan Surat</h6>
                            <p class="small text-muted mb-0">Buat permohonan surat keterangan baru</p>
                        </div>
                    </a>
                </div>

                <div class="col-md-6">
                    <a href="{{ route('surat.tracking') }}" class="text-decoration-none">
                        <div class="quick-box text-center p-4 border rounded-4 d-flex flex-column align-items-center justify-content-center h-100" style="cursor: pointer; border-color: var(--border-light) !important;">
                            <div class="quick-icon mb-2">📌</div>
                            <h6 class="fw-bold mb-1 text-dark-mode">Status Pelacakan</h6>
                            <p class="small text-muted mb-0">Pantau linimasa surat pengajuan Anda</p>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- ANNOUNCEMENTS --}}
    <div class="col-lg-5">
        <div class="card-modern h-100 d-flex flex-column justify-content-between">
            <h5 class="fw-bold mb-3 d-flex align-items-center gap-2">
                <i class="bi bi-megaphone-fill text-accent" style="font-size: 18px;"></i>
                <span>📢 Informasi & Pengumuman RT</span>
            </h5>

            <div class="flex-grow-1 overflow-auto pe-1" style="max-height: 220px;">
                <ul class="list-group list-group-flush">
                    @forelse($informasi as $info)
                        <li class="list-group-item px-0 py-3 bg-transparent border-bottom" style="border-color: var(--border-light) !important;">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <strong class="text-dark-mode" style="font-size: 14.5px;">{{ $info->judul }}</strong>
                                <span class="badge bg-light text-muted border" style="font-size: 10px;">{{ $info->created_at->format('d M Y') }}</span>
                            </div>
                            <p class="mb-0 text-muted small" style="line-height: 1.5;">{{ $info->isi }}</p>
                        </li>
                    @empty
                        <li class="list-group-item px-0 py-4 text-center text-muted bg-transparent border-0">
                            <i class="bi bi-info-circle d-block fs-3 mb-2 opacity-50"></i>
                            <span class="small">Belum ada pengumuman terbaru dari RT 26.</span>
                        </li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>

</div>

@endsection



@endsection
