@extends('rt.layouts.app')

@section('title', 'Database Kependudukan — SIRA')

@section('content')
{{-- Header --}}
<div class="d-flex align-items-center gap-3 border-bottom pb-4 mb-4">
    <div style="width: 50px; height: 50px; border-radius: 12px; background: var(--primary-glow); display: flex; align-items: center; justify-content: center; color: var(--primary);">
        <i class="bi bi-people-fill fs-3"></i>
    </div>
    <div>
        <h4 class="fw-bold mb-0 text-dark-mode">Database Kependudukan RT 26</h4>
        <p class="mb-0 text-muted small">Kelola data warga terdaftar, pantau total pengajuan surat, dan verifikasi Kartu Warga Digital.</p>
    </div>
</div>

{{-- METRIC CARDS --}}
<div class="row g-4 mb-4">
    <div class="col-md-4">
        <div class="card-modern p-3.5 border-0 shadow-sm d-flex align-items-center gap-3">
            <div style="width: 45px; height: 45px; border-radius: 10px; background: var(--primary-glow); color: var(--primary); display: flex; align-items: center; justify-content: center; font-size: 22px;">
                <i class="bi bi-people"></i>
            </div>
            <div>
                <small class="text-muted d-block font-monospace text-uppercase" style="font-size: 9.5px; letter-spacing: 0.05em;">TOTAL WARGA TERDAFTAR</small>
                <h4 class="fw-bold mb-0 text-dark-mode">{{ count($wargaList) }}</h4>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card-modern p-3.5 border-0 shadow-sm d-flex align-items-center gap-3">
            <div style="width: 45px; height: 45px; border-radius: 10px; background: var(--success-glow); color: var(--success); display: flex; align-items: center; justify-content: center; font-size: 22px;">
                <i class="bi bi-card-checklist"></i>
            </div>
            <div>
                <small class="text-muted d-block font-monospace text-uppercase" style="font-size: 9.5px; letter-spacing: 0.05em;">TOTAL PENGAJUAN SURAT</small>
                <h4 class="fw-bold mb-0 text-dark-mode">{{ $wargaList->sum('surats_count') }}</h4>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card-modern p-3.5 border-0 shadow-sm d-flex align-items-center gap-3">
            <div style="width: 45px; height: 45px; border-radius: 10px; background: var(--accent-glow); color: var(--accent); display: flex; align-items: center; justify-content: center; font-size: 22px;">
                <i class="bi bi-patch-check"></i>
            </div>
            <div>
                <small class="text-muted d-block font-monospace text-uppercase" style="font-size: 9.5px; letter-spacing: 0.05em;">STATUS LAYANAN VIRTUAL</small>
                <h4 class="fw-bold mb-0 text-success" style="font-size: 17px;"><i class="bi bi-shield-fill-check me-1"></i> AKTIF & AMAN</h4>
            </div>
        </div>
    </div>
</div>

{{-- SEARCH & FILTER BAR --}}
<div class="card-modern p-3.5 mb-4 border-0">
    <form method="GET" action="{{ route('rt.warga') }}" class="row g-3 align-items-center">
        <div class="col-md-9">
            <div class="input-group">
                <span class="input-group-text bg-transparent border-end-0 text-muted" style="border-color: var(--border-light);"><i class="bi bi-search"></i></span>
                <input type="text" name="search" class="form-control border-start-0" value="{{ request('search') }}" placeholder="Cari nama warga, nomor NIK, email, atau no. telepon..." style="border-color: var(--border-light);">
            </div>
        </div>
        <div class="col-md-3 d-grid">
            <button type="submit" class="btn btn-main py-2 fw-bold"><i class="bi bi-filter me-1.5"></i> Saring Data</button>
        </div>
    </form>
</div>

{{-- CITIZENS DATABASE TABLE --}}
<div class="card-modern p-4 border-0">
    <div class="table-responsive rounded-4 border overflow-hidden" style="border-color: var(--border-light) !important;">
        <table class="table align-middle mb-0" style="background: transparent;">
            <thead class="bg-light-mode border-bottom" style="border-color: var(--border-light) !important;">
                <tr>
                    <th class="ps-4 py-3 text-muted small fw-bold text-uppercase" style="letter-spacing: 0.05em; width: 60px;">Profil</th>
                    <th class="py-3 text-muted small fw-bold text-uppercase" style="letter-spacing: 0.05em;">Nama / NIK</th>
                    <th class="py-3 text-muted small fw-bold text-uppercase" style="letter-spacing: 0.05em;">Kontak Warga</th>
                    <th class="py-3 text-center text-muted small fw-bold text-uppercase" style="letter-spacing: 0.05em; width: 120px;">Total Surat</th>
                    <th class="py-3 text-center text-muted small fw-bold text-uppercase" style="letter-spacing: 0.05em; width: 150px;">Kartu Digital</th>
                    <th class="pe-4 py-3 text-center text-muted small fw-bold text-uppercase" style="letter-spacing: 0.05em; width: 150px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($wargaList as $w)
                    <tr class="hover-row">
                        <td class="ps-4 py-3">
                            {{-- Initial Avatar --}}
                            <div class="d-flex align-items-center justify-content-center fw-bold text-white rounded-circle" style="width: 38px; height: 38px; background: linear-gradient(135deg, var(--primary) 0%, #312e81 100%); font-size: 14.5px; border: 2px solid var(--border-light);">
                                {{ strtoupper(substr($w->name, 0, 1)) }}
                            </div>
                        </td>
                        <td class="py-3 fw-bold text-dark-mode" style="font-size: 14.5px;">
                            {{ $w->name }}
                            <small class="d-block text-muted font-monospace" style="font-size: 11.5px; font-weight: normal;">NIK: {{ $w->nik }}</small>
                        </td>
                        <td class="py-3" style="font-size: 13.5px;">
                            <div class="text-dark-mode"><i class="bi bi-envelope text-muted me-1.5"></i>{{ $w->email ?? '-' }}</div>
                            <div class="text-muted mt-0.5"><i class="bi bi-telephone text-muted me-1.5"></i>{{ $w->phone ?? '-' }}</div>
                        </td>
                        <td class="py-3 text-center fw-bold text-primary" style="font-size: 15px;">
                            {{ $w->surats_count }}
                        </td>
                        <td class="py-3 text-center">
                            <span class="badge bg-success bg-opacity-10 text-success fw-bold px-2.5 py-1.5 rounded-pill" style="font-size: 11px;">
                                <i class="bi bi-patch-check-fill me-1"></i> Terverifikasi
                            </span>
                        </td>
                        <td class="pe-4 py-3 text-center">
                            <button class="btn btn-sm btn-outline-primary rounded-3 px-2.5 py-1.5 fw-bold d-inline-flex align-items-center gap-1.5 text-dark-mode" type="button" data-bs-toggle="modal" data-bs-target="#cardModal-{{ $w->id }}">
                                <i class="bi bi-card-image"></i> Lihat Kartu
                            </button>
                        </td>
                    </tr>

                    {{-- HOLOGRAPHIC CARD POPUP MODAL --}}
                    <div class="modal fade" id="cardModal-{{ $w->id }}" tabindex="-1" aria-labelledby="cardModalLabel-{{ $w->id }}" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered" style="max-width: 480px;">
                            <div class="modal-content border-0" style="background: transparent; box-shadow: none;">
                                <div class="modal-body p-0">
                                    {{-- Full Styled Virtual Citizen Card --}}
                                    <div class="warga-card d-flex flex-column justify-content-between p-4" style="min-height: 380px; width: 100%; box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);">
                                        <div>
                                            {{-- Card Header --}}
                                            <div class="d-flex justify-content-between align-items-center mb-4">
                                                <div>
                                                    <span class="text-white-50 d-block font-monospace" style="font-size: 10px; letter-spacing: 0.15em;">KARTU IDENTITAS VIRTUAL</span>
                                                    <h5 class="fw-bold mb-0 text-white" style="letter-spacing: 0.02em;">WARGA DIGITAL RT 26</h5>
                                                </div>
                                                <span class="warga-card-badge px-3 py-1 font-monospace" style="font-size: 11px; background: rgba(20, 184, 166, 0.2); border: 1px solid var(--accent); color: var(--accent);">VERIFIED</span>
                                            </div>

                                            {{-- Card Body --}}
                                            <div class="mb-4">
                                                <small class="text-white-50 d-block font-monospace" style="font-size: 10px; letter-spacing: 0.05em; margin-bottom: 2px;">NAMA LENGKAP WARGA</small>
                                                <h5 class="fw-bold text-white mb-0" style="letter-spacing: 0.03em;">{{ strtoupper($w->name) }}</h5>
                                            </div>

                                            <div class="row g-3 mb-4">
                                                <div class="col-7">
                                                    <small class="text-white-50 d-block font-monospace" style="font-size: 9px; letter-spacing: 0.05em; margin-bottom: 2px;">NOMOR INDUK KEPENDUDUKAN</small>
                                                    <p class="fw-bold text-white font-monospace mb-0" style="font-size: 14px; letter-spacing: 0.05em;">{{ $w->nik }}</p>
                                                </div>
                                                <div class="col-5 text-end">
                                                    <small class="text-white-50 d-block font-monospace" style="font-size: 9px; letter-spacing: 0.05em; margin-bottom: 2px;">NO. TELEPON</small>
                                                    <p class="fw-bold text-white font-monospace mb-0" style="font-size: 13px;">{{ $w->phone ?? '-' }}</p>
                                                </div>
                                            </div>

                                            <div class="row g-3">
                                                <div class="col-6">
                                                    <small class="text-white-50 d-block font-monospace" style="font-size: 9px; letter-spacing: 0.05em; margin-bottom: 2px;">WILAYAH KEPENGURUSAN</small>
                                                    <p class="fw-bold text-accent mb-0" style="font-size: 12px;">RT 26 / RW 00 Kel. SIRA</p>
                                                </div>
                                                <div class="col-6 text-end">
                                                    <small class="text-white-50 d-block font-monospace" style="font-size: 9px; letter-spacing: 0.05em; margin-bottom: 2px;">STATUS DOMISILI</small>
                                                    <p class="fw-bold text-white mb-0" style="font-size: 12px;"><i class="bi bi-patch-check-fill text-info me-1"></i>Warga Tetap</p>
                                                </div>
                                            </div>
                                        </div>

                                        {{-- SVG Barcode section --}}
                                        <div class="mt-4 pt-3 border-top border-secondary border-opacity-25">
                                            <div class="p-2 bg-white rounded-3 d-flex flex-column justify-content-center align-items-center" style="opacity: 0.9;">
                                                <svg style="width: 100%; height: 50px;">
                                                    <rect x="10" y="2" width="2" height="46" fill="black"/>
                                                    <rect x="14" y="2" width="4" height="46" fill="black"/>
                                                    <rect x="20" y="2" width="1" height="46" fill="black"/>
                                                    <rect x="23" y="2" width="3" height="46" fill="black"/>
                                                    <rect x="28" y="2" width="1" height="46" fill="black"/>
                                                    <rect x="32" y="2" width="4" height="46" fill="black"/>
                                                    <rect x="38" y="2" width="2" height="46" fill="black"/>
                                                    <rect x="42" y="2" width="1" height="46" fill="black"/>
                                                    <rect x="45" y="2" width="3" height="46" fill="black"/>
                                                    <rect x="50" y="2" width="2" height="46" fill="black"/>
                                                    <rect x="54" y="2" width="4" height="46" fill="black"/>
                                                    <rect x="60" y="2" width="1" height="46" fill="black"/>
                                                    <rect x="64" y="2" width="3" height="46" fill="black"/>
                                                    <rect x="69" y="2" width="2" height="46" fill="black"/>
                                                    <rect x="73" y="2" width="4" height="46" fill="black"/>
                                                    <rect x="79" y="2" width="1" height="46" fill="black"/>
                                                    <rect x="82" y="2" width="2" height="46" fill="black"/>
                                                    <rect x="86" y="2" width="3" height="46" fill="black"/>
                                                    <rect x="91" y="2" width="1" height="46" fill="black"/>
                                                    <rect x="94" y="2" width="4" height="46" fill="black"/>
                                                    <rect x="100" y="2" width="2" height="46" fill="black"/>
                                                    <rect x="104" y="2" width="1" height="46" fill="black"/>
                                                    <rect x="108" y="2" width="3" height="46" fill="black"/>
                                                    <rect x="113" y="2" width="2" height="46" fill="black"/>
                                                    <rect x="117" y="2" width="4" height="46" fill="black"/>
                                                    <rect x="123" y="2" width="1" height="46" fill="black"/>
                                                    <rect x="126" y="2" width="3" height="46" fill="black"/>
                                                    <rect x="131" y="2" width="2" height="46" fill="black"/>
                                                    <rect x="135" y="2" width="4" height="46" fill="black"/>
                                                    <rect x="141" y="2" width="1" height="46" fill="black"/>
                                                    <rect x="144" y="2" width="2" height="46" fill="black"/>
                                                    <rect x="148" y="2" width="3" height="46" fill="black"/>
                                                    <rect x="153" y="2" width="1" height="46" fill="black"/>
                                                    <rect x="156" y="2" width="4" height="46" fill="black"/>
                                                    <rect x="162" y="2" width="2" height="46" fill="black"/>
                                                    <rect x="166" y="2" width="1" height="46" fill="black"/>
                                                    <rect x="170" y="2" width="3" height="46" fill="black"/>
                                                    <rect x="175" y="2" width="2" height="46" fill="black"/>
                                                    <rect x="179" y="2" width="4" height="46" fill="black"/>
                                                    <rect x="185" y="2" width="1" height="46" fill="black"/>
                                                    <rect x="188" y="2" width="3" height="46" fill="black"/>
                                                    <rect x="193" y="2" width="2" height="46" fill="black"/>
                                                    <rect x="197" y="2" width="4" height="46" fill="black"/>
                                                    <rect x="203" y="2" width="1" height="46" fill="black"/>
                                                    <rect x="206" y="2" width="2" height="46" fill="black"/>
                                                    <rect x="210" y="2" width="3" height="46" fill="black"/>
                                                    <rect x="215" y="2" width="1" height="46" fill="black"/>
                                                    <rect x="218" y="2" width="4" height="46" fill="black"/>
                                                    <rect x="224" y="2" width="2" height="46" fill="black"/>
                                                    <rect x="228" y="2" width="1" height="46" fill="black"/>
                                                    <rect x="232" y="2" width="3" height="46" fill="black"/>
                                                    <rect x="237" y="2" width="2" height="46" fill="black"/>
                                                    <rect x="241" y="2" width="4" height="46" fill="black"/>
                                                    <rect x="247" y="2" width="1" height="46" fill="black"/>
                                                    <rect x="252" y="2" width="3" height="46" fill="black"/>
                                                    <rect x="257" y="2" width="2" height="46" fill="black"/>
                                                    <rect x="261" y="2" width="4" height="46" fill="black"/>
                                                    <rect x="267" y="2" width="1" height="46" fill="black"/>
                                                    <rect x="270" y="2" width="3" height="46" fill="black"/>
                                                    <rect x="275" y="2" width="2" height="46" fill="black"/>
                                                    <rect x="279" y="2" width="4" height="46" fill="black"/>
                                                    <rect x="285" y="2" width="1" height="46" fill="black"/>
                                                    <rect x="288" y="2" width="3" height="46" fill="black"/>
                                                    <rect x="293" y="2" width="2" height="46" fill="black"/>
                                                    <rect x="297" y="2" width="4" height="46" fill="black"/>
                                                    <rect x="303" y="2" width="1" height="46" fill="black"/>
                                                </svg>
                                                <span class="text-dark font-monospace fw-bold mt-1" style="font-size: 11px; letter-spacing: 0.25em;">*{{ $w->nik }}*</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-5">
                            <i class="bi bi-people fs-1 opacity-25 d-block mb-3"></i>
                            <span class="small fw-semibold">Tidak ditemukan data warga yang sesuai dengan pencarian.</span>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
