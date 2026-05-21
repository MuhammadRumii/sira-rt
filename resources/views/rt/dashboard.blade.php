@extends('rt.layouts.app')

@section('title', 'Dashboard RT — SIRA')

@section('content')
{{-- Welcoming Header --}}
<div class="mb-5 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
    <div>
        <h4 class="fw-bold mb-1 text-dark-mode">Dashboard Ketua RT 26</h4>
        <p class="text-muted small mb-0">Ringkasan aktivitas warga, pengelolaan berkas masuk, dan pengumuman tingkat RT.</p>
    </div>
    <div>
        <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill fw-bold" style="font-size: 12.5px;">
            <i class="bi bi-calendar-event me-1.5"></i> {{ date('d M Y') }}
        </span>
    </div>
</div>

{{-- METRICS SECTION --}}
<div class="row g-4 mb-5">
    
    {{-- TOTAL SURAT --}}
    <div class="col-md-3 col-sm-6">
        <div class="card-modern p-3.5 border-0 shadow-sm" style="border-left: 4px solid var(--primary) !important;">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <small class="text-muted small text-uppercase tracking-wider fw-bold" style="font-size: 10px;">Total Pengajuan</small>
                <div style="width: 32px; height: 32px; border-radius: 8px; background: var(--primary-glow); color: var(--primary); display: flex; align-items: center; justify-content: center; font-size: 15px;">
                    <i class="bi bi-file-earmark-stack"></i>
                </div>
            </div>
            <h3 class="fw-bold mb-1 text-dark-mode">{{ $total }}</h3>
            <span class="text-muted small" style="font-size: 11.5px;">Seluruh riwayat surat</span>
        </div>
    </div>

    {{-- PENDING --}}
    <div class="col-md-3 col-sm-6">
        <div class="card-modern p-3.5 border-0 shadow-sm" style="border-left: 4px solid var(--warning) !important;">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <small class="text-muted small text-uppercase tracking-wider fw-bold" style="font-size: 10px;">Surat Pending</small>
                <div style="width: 32px; height: 32px; border-radius: 8px; background: var(--warning-glow); color: var(--warning); display: flex; align-items: center; justify-content: center; font-size: 15px;">
                    <i class="bi bi-hourglass-split"></i>
                </div>
            </div>
            <h3 class="fw-bold mb-1 text-warning">{{ $pending }}</h3>
            <span class="text-muted small" style="font-size: 11.5px;">Butuh verifikasi awal</span>
        </div>
    </div>

    {{-- DIPROSES --}}
    <div class="col-md-3 col-sm-6">
        <div class="card-modern p-3.5 border-0 shadow-sm" style="border-left: 4px solid var(--info) !important;">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <small class="text-muted small text-uppercase tracking-wider fw-bold" style="font-size: 10px;">Surat Diproses</small>
                <div style="width: 32px; height: 32px; border-radius: 8px; background: var(--info-glow); color: var(--info); display: flex; align-items: center; justify-content: center; font-size: 15px;">
                    <i class="bi bi-arrow-repeat spin"></i>
                </div>
            </div>
            <h3 class="fw-bold mb-1 text-info">{{ $diproses }}</h3>
            <span class="text-muted small" style="font-size: 11.5px;">Sedang diteliti aktif</span>
        </div>
    </div>

    {{-- SELESAI --}}
    <div class="col-md-3 col-sm-6">
        <div class="card-modern p-3.5 border-0 shadow-sm" style="border-left: 4px solid var(--success) !important;">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <small class="text-muted small text-uppercase tracking-wider fw-bold" style="font-size: 10px;">Selesai & TTE</small>
                <div style="width: 32px; height: 32px; border-radius: 8px; background: var(--success-glow); color: var(--success); display: flex; align-items: center; justify-content: center; font-size: 15px;">
                    <i class="bi bi-shield-fill-check"></i>
                </div>
            </div>
            <h3 class="fw-bold mb-1 text-success">{{ $selesai }}</h3>
            <span class="text-muted small" style="font-size: 11.5px;">Selesai ditandatangani</span>
        </div>
    </div>

</div>

{{-- BODY CONTENT --}}
<style>
    /* Conic Gradient SLA Radial Progress */
    .radial-progress-wrapper {
        width: 130px;
        height: 130px;
        border-radius: 50%;
        background: conic-gradient(var(--success) calc(var(--value) * 1%), rgba(var(--primary-hue), var(--primary-sat), var(--primary-light), 0.1) 0);
        display: flex;
        align-items: center;
        justify-content: center;
        position: relative;
        box-shadow: inset 0 2px 5px rgba(0,0,0,0.05);
        transition: var(--transition-smooth);
    }
    .radial-progress-wrapper::before {
        content: '';
        position: absolute;
        inset: 10px;
        border-radius: 50%;
        background: var(--card-light);
        z-index: 1;
        box-shadow: 0 4px 10px rgba(0,0,0,0.05);
    }
    .radial-progress-ring {
        position: relative;
        z-index: 2;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
    }
    .radial-progress-value {
        font-size: 24px;
        font-weight: 800;
        color: var(--text-light-main);
        letter-spacing: -0.03em;
        line-height: 1;
    }
    
    /* Distribution progress bars */
    .dist-bar-wrapper {
        margin-bottom: 15px;
    }
    .dist-bar-wrapper:last-child {
        margin-bottom: 0;
    }
    .dist-bar-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 6px;
        font-size: 13px;
        font-weight: 600;
    }
    .dist-bar-progress {
        height: 8px;
        border-radius: 10px;
        background: rgba(0, 0, 0, 0.05);
        overflow: hidden;
        position: relative;
    }
    [data-theme="dark"] .dist-bar-progress {
        background: rgba(255, 255, 255, 0.05);
    }
    .dist-bar-fill {
        height: 100%;
        border-radius: 10px;
        transition: width 1.2s cubic-bezier(0.16, 1, 0.3, 1);
        position: relative;
    }
    .dist-bar-fill::after {
        content: '';
        position: absolute;
        top: 0; left: 0; right: 0; bottom: 0;
        background: linear-gradient(90deg, rgba(255,255,255,0.15) 0%, rgba(255,255,255,0) 100%);
    }
    
    /* Glowing card decorations */
    .glow-overlay {
        position: absolute;
        top: 0;
        right: 0;
        width: 150px;
        height: 150px;
        background: radial-gradient(circle, var(--primary-glow) 0%, transparent 70%);
        pointer-events: none;
        z-index: 0;
        border-radius: 16px;
    }

    @media (max-width: 767.98px) {
        .custom-border-end {
            border-right: none !important;
            border-bottom: 1px solid var(--border-light) !important;
            padding-bottom: 25px;
            margin-bottom: 15px;
            width: 100%;
        }
    }
</style>

<div class="row g-4">
    
    {{-- LEFT COLUMN: ANALYTICS & TABLE --}}
    <div class="col-lg-8">
        
        {{-- VISUAL ANALYTICS CARD --}}
        <div class="card-modern p-4 mb-4 border-0 position-relative overflow-hidden">
            <div class="glow-overlay"></div>
            <div class="position-relative" style="z-index: 1;">
                <h5 class="fw-bold text-dark-mode mb-1 d-flex align-items-center gap-2">
                    <i class="bi bi-bar-chart-line-fill text-primary"></i> Kinerja Pelayanan & Distribusi Berkas
                </h5>
                <p class="text-muted small mb-4">Analisis real-time persentase surat masuk tingkat RT 26 dan rasio respon SLA.</p>
                
                <div class="row g-4 align-items-center">
                    {{-- Circular SLA --}}
                    <div class="col-md-5 d-flex flex-column align-items-center justify-content-center custom-border-end" style="border-right: 1px solid var(--border-light);">
                        <div class="radial-progress-wrapper mb-3" style="--value: {{ $slaRate }};">
                            <div class="radial-progress-ring">
                                <span class="radial-progress-value font-monospace">{{ $slaRate }}%</span>
                                <small class="text-muted text-uppercase tracking-wider font-monospace mt-1" style="font-size: 8px; font-weight: 700;">SLA RATE</small>
                            </div>
                        </div>
                        <div class="text-center">
                            <span class="fw-bold text-dark-mode" style="font-size: 13.5px;"><i class="bi bi-shield-fill-check text-success me-1"></i>Kinerja Penyelesaian</span>
                            <p class="text-muted small mb-0 mt-1" style="font-size: 11.5px; max-width: 200px;">{{ $selesai }} dari {{ $total }} surat berhasil diselesaikan secara digital.</p>
                        </div>
                    </div>
                    
                    {{-- Bar Breakdown --}}
                    <div class="col-md-7">
                        @php
                            $ktpPercent = $total > 0 ? round(($ktpCount / $total) * 100) : 0;
                            $kkPercent = $total > 0 ? round(($kkCount / $total) * 100) : 0;
                            $domisiliPercent = $total > 0 ? round(($domisiliCount / $total) * 100) : 0;
                            $usahaPercent = $total > 0 ? round(($usahaCount / $total) * 100) : 0;
                        @endphp
                        
                        {{-- KTP --}}
                        <div class="dist-bar-wrapper">
                            <div class="dist-bar-header text-dark-mode">
                                <span><i class="bi bi-card-heading text-primary me-2"></i>KTP (Kartu Tanda Penduduk)</span>
                                <span class="font-monospace text-muted">{{ $ktpCount }} berkas <span class="fw-bold text-primary">({{ $ktpPercent }}%)</span></span>
                            </div>
                            <div class="dist-bar-progress">
                                <div class="dist-bar-fill" style="width: {{ $ktpPercent }}%; background: var(--primary); box-shadow: 0 0 8px var(--primary-glow);"></div>
                            </div>
                        </div>
                        
                        {{-- KK --}}
                        <div class="dist-bar-wrapper">
                            <div class="dist-bar-header text-dark-mode">
                                <span><i class="bi bi-people text-accent me-2"></i>KK (Kartu Keluarga)</span>
                                <span class="font-monospace text-muted">{{ $kkCount }} berkas <span class="fw-bold text-accent">({{ $kkPercent }}%)</span></span>
                            </div>
                            <div class="dist-bar-progress">
                                <div class="dist-bar-fill" style="width: {{ $kkPercent }}%; background: var(--accent); box-shadow: 0 0 8px var(--accent-glow);"></div>
                            </div>
                        </div>
                        
                        {{-- Domisili --}}
                        <div class="dist-bar-wrapper">
                            <div class="dist-bar-header text-dark-mode">
                                <span><i class="bi bi-geo-alt text-warning me-2"></i>Keterangan Domisili</span>
                                <span class="font-monospace text-muted">{{ $domisiliCount }} berkas <span class="fw-bold text-warning">({{ $domisiliPercent }}%)</span></span>
                            </div>
                            <div class="dist-bar-progress">
                                <div class="dist-bar-fill" style="width: {{ $domisiliPercent }}%; background: #f59e0b; box-shadow: 0 0 8px rgba(245, 158, 11, 0.2);"></div>
                            </div>
                        </div>
                        
                        {{-- Usaha --}}
                        <div class="dist-bar-wrapper">
                            <div class="dist-bar-header text-dark-mode">
                                <span><i class="bi bi-shop text-info me-2"></i>SKU (Keterangan Usaha)</span>
                                <span class="font-monospace text-muted">{{ $usahaCount }} berkas <span class="fw-bold text-info">({{ $usahaPercent }}%)</span></span>
                            </div>
                            <div class="dist-bar-progress">
                                <div class="dist-bar-fill" style="width: {{ $usahaPercent }}%; background: #0ea5e9; box-shadow: 0 0 8px rgba(14, 165, 233, 0.2);"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- RECENT LETTERS TABLE --}}
        <div class="card-modern p-4">
            
            <div class="d-flex justify-content-between align-items-center mb-4 pb-2 border-bottom">
                <h5 class="fw-bold text-dark-mode mb-0 d-flex align-items-center gap-2">
                    <i class="bi bi-file-earmark-text text-primary"></i> 5 Surat Masuk Terbaru
                </h5>
                <a href="{{ route('rt.surat') }}" class="btn btn-sm btn-outline-primary rounded-3 small fw-bold">
                    Kelola Semua <i class="bi bi-chevron-right fs-10"></i>
                </a>
            </div>

            <div class="table-responsive rounded-4 border overflow-hidden" style="border-color: var(--border-light) !important;">
                <table class="table align-middle mb-0" style="background: transparent;">
                    <thead class="bg-light-mode border-bottom" style="border-color: var(--border-light) !important;">
                        <tr>
                            <th class="ps-4 py-3 text-muted small fw-bold text-uppercase" style="letter-spacing: 0.05em;">Nama Pemohon</th>
                            <th class="py-3 text-muted small fw-bold text-uppercase" style="letter-spacing: 0.05em;">Jenis Surat</th>
                            <th class="py-3 text-muted small fw-bold text-uppercase" style="letter-spacing: 0.05em;">Status</th>
                            <th class="pe-4 py-3 text-muted small fw-bold text-uppercase" style="letter-spacing: 0.05em;">Tanggal Masuk</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($suratTerbaru as $s)
                            <tr class="hover-row">
                                <td class="ps-4 py-3 fw-bold text-dark-mode" style="font-size: 14px;">
                                    {{ $s->user->name ?? '-' }}
                                    <small class="d-block text-muted font-monospace" style="font-size: 11px;">NIK: {{ $s->user->nik ?? '-' }}</small>
                                </td>
                                <td class="py-3 text-dark-mode fw-semibold" style="font-size: 14px;">
                                    Surat {{ $s->jenis_surat }}
                                </td>
                                <td class="py-3">
                                    @if($s->status == 'selesai')
                                        <span class="badge px-2.5 py-1.5 rounded-pill bg-success bg-opacity-10 text-success fw-bold" style="font-size: 11px;">
                                            Selesai
                                        </span>
                                    @elseif($s->status == 'proses' || $s->status == 'diproses')
                                        <span class="badge px-2.5 py-1.5 rounded-pill bg-info bg-opacity-10 text-info fw-bold" style="font-size: 11px;">
                                            Diproses
                                        </span>
                                    @elseif($s->status == 'pending')
                                        <span class="badge px-2.5 py-1.5 rounded-pill bg-warning bg-opacity-10 text-warning fw-bold" style="font-size: 11px;">
                                            Pending
                                        </span>
                                    @else
                                        <span class="badge px-2.5 py-1.5 rounded-pill bg-danger bg-opacity-10 text-danger fw-bold" style="font-size: 11px;">
                                            Ditolak
                                        </span>
                                    @endif
                                </td>
                                <td class="pe-4 py-3 text-muted small">
                                    {{ $s->created_at->format('d M Y') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted py-5">
                                    <i class="bi bi-file-earmark-x fs-1 opacity-25 d-block mb-3"></i>
                                    <span class="small fw-semibold">Belum ada pengajuan surat keterangan dari warga.</span>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>

    {{-- RIGHT COLUMN: QUICK GUIDE & ACTIONS --}}
    <div class="col-lg-4">
        
        {{-- GUIDE --}}
        <div class="card-modern p-4 mb-4 border-0">
            <h6 class="fw-bold text-dark-mode mb-3 d-flex align-items-center gap-1.5">
                <i class="bi bi-info-circle text-primary"></i> Panduan Layanan (SLA)
            </h6>
            <ul class="mb-0 ps-3 small text-muted d-flex flex-column gap-2" style="font-weight: 500;">
                <li>Tinjau dan proses pengajuan surat pengantar warga maksimal <strong>1x24 jam</strong> sejak diajukan.</li>
                <li>Periksa kelengkapan file lampiran pendukung warga pada kolom aksi detail.</li>
                <li>Berikan status <strong>"Selesai"</strong> untuk menerbitkan surat resmi dengan TTE dan QR Code secara otomatis.</li>
                <li>Berikan feedback atau <strong>catatan RT</strong> jika berkas pendukung warga ditolak atau ditunda.</li>
            </ul>
        </div>

        {{-- QUICK ACTION --}}
        <div class="card-modern p-4 border-0">
            <h6 class="fw-bold text-dark-mode mb-3">⚡ Akses Cepat</h6>
            
            <div class="d-flex flex-column gap-2">
                <a href="{{ route('rt.surat') }}" class="btn btn-main py-2.5 rounded-3 fw-bold text-center w-100 d-inline-flex align-items-center justify-content-center gap-2">
                    <i class="bi bi-file-earmark-check fs-5"></i> Kelola Surat Masuk
                </a>
                
                <a href="{{ route('rt.informasi') }}" class="btn btn-outline-secondary py-2.5 rounded-3 fw-bold text-center text-dark-mode w-100 d-inline-flex align-items-center justify-content-center gap-2">
                    <i class="bi bi-megaphone fs-5"></i> Kelola Informasi RT
                </a>
            </div>
        </div>

    </div>

</div>
@endsection
