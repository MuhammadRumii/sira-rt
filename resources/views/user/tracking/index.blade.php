@extends('layouts.app')

@section('title', 'Lacak Pengajuan Surat — SIRA')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        
        <div class="card-modern p-4">
            
            {{-- Header --}}
            <div class="d-flex align-items-center gap-3 border-bottom pb-4 mb-4">
                <div style="width: 50px; height: 50px; border-radius: 12px; background: var(--primary-glow); display: flex; align-items: center; justify-content: center; color: var(--primary);">
                    <i class="bi bi-compass-fill fs-3"></i>
                </div>
                <div>
                    <h4 class="fw-bold mb-0 text-dark-mode">Lacak Pengajuan Surat</h4>
                    <p class="mb-0 text-muted small">Status pelacakan real-time untuk pengajuan surat keterangan aktif Anda.</p>
                </div>
            </div>

            @if(!$surat)
                <div class="text-center py-5">
                    <div class="py-4">
                        <div class="mb-3 d-inline-flex align-items-center justify-content-center" style="width: 80px; height: 80px; border-radius: 50%; background: var(--primary-glow); color: var(--primary);">
                            <i class="bi bi-file-earmark-excel fs-1"></i>
                        </div>
                        <h5 class="fw-bold text-dark-mode mb-2">Tidak Ada Pelacakan Aktif</h5>
                        <p class="text-muted small mx-auto" style="max-width: 360px;">Saat ini Anda tidak memiliki pengajuan surat aktif yang sedang diproses oleh RT 26.</p>
                        <div class="mt-4">
                            <a href="{{ route('surat.pengajuan') }}" class="btn btn-main px-4 py-2">
                                <i class="bi bi-file-earmark-plus-fill me-1"></i> Ajukan Surat Sekarang
                            </a>
                        </div>
                    </div>
                </div>
            @else

                {{-- Info Summary --}}
                <div class="p-3.5 rounded-4 bg-light-mode border mb-5 d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3">
                    <div>
                        <span class="badge bg-primary bg-opacity-10 text-primary mb-1 fw-bold" style="font-size: 11px;">SEDANG DILACAK</span>
                        <h6 class="fw-bold text-dark-mode mb-0" style="font-size: 15.5px;">Surat Keterangan {{ $surat->jenis_surat }}</h6>
                        <small class="text-muted">Diajukan pada {{ $surat->created_at->format('d M Y, H:i') }} WIB</small>
                    </div>
                    <div>
                        <a href="{{ route('surat.show', $surat->id) }}" class="btn btn-sm btn-outline-secondary rounded-3 px-3 py-2 text-dark-mode d-inline-flex align-items-center gap-1.5">
                            Lihat Tanda Terima <i class="bi bi-chevron-right font-10"></i>
                        </a>
                    </div>
                </div>

                {{-- Glowing Modern Timeline --}}
                <div class="timeline-modern mb-5">

                    {{-- STEP 1: SUBMITTED --}}
                    @php
                        $isStep1Done = in_array($surat->status, ['pending', 'proses', 'diproses', 'selesai']);
                        $isStep1Active = $surat->status == 'pending';
                    @endphp
                    <div class="timeline-item-modern {{ $isStep1Done ? 'done' : '' }} {{ $isStep1Active ? 'active' : '' }}">
                        <div class="timeline-dot"></div>
                        <div class="ps-2">
                            <h6 class="fw-bold text-dark-mode mb-1" style="font-size: 14.5px;">Pengajuan Resmi Diterima</h6>
                            <p class="mb-0 text-muted small">Berkas dan data parameter administrasi berhasil didaftarkan di sistem SIRA.</p>
                            <span class="d-inline-block mt-2 font-monospace small text-primary" style="font-size: 11px;">
                                <i class="bi bi-clock me-1"></i>{{ $surat->created_at->format('d M Y, H:i') }} WIB
                            </span>
                        </div>
                    </div>

                    {{-- STEP 2: VERIFICATION --}}
                    @php
                        $isStep2Done = in_array($surat->status, ['proses', 'diproses', 'selesai']);
                        $isStep2Active = in_array($surat->status, ['proses', 'diproses']);
                    @endphp
                    <div class="timeline-item-modern {{ $isStep2Done ? 'done' : '' }} {{ $isStep2Active ? 'active' : '' }}">
                        <div class="timeline-dot"></div>
                        <div class="ps-2">
                            <h6 class="fw-bold text-dark-mode mb-1" style="font-size: 14.5px;">Proses Verifikasi Ketua RT</h6>
                            <p class="mb-0 text-muted small">Ketua RT 26 sedang memeriksa parameter data, validitas informasi, serta kelayakan dokumen pendukung.</p>
                            
                            @if($surat->status == 'pending')
                                <span class="badge bg-secondary bg-opacity-10 text-muted mt-2 fw-semibold" style="font-size: 11px;">
                                    <i class="bi bi-hourglass-split me-1"></i> Menunggu antrean...
                                </span>
                            @elseif(in_array($surat->status, ['proses', 'diproses']))
                                <span class="badge bg-info bg-opacity-10 text-info mt-2 fw-semibold" style="font-size: 11px;">
                                    <i class="bi bi-arrow-repeat spin me-1"></i> Sedang ditinjau aktif oleh RT...
                                </span>
                            @else
                                <span class="badge bg-success bg-opacity-10 text-success mt-2 fw-semibold" style="font-size: 11px;">
                                    <i class="bi bi-check-circle-fill me-1"></i> Data Terverifikasi
                                </span>
                            @endif
                        </div>
                    </div>

                    {{-- STEP 3: ISSUED / COMPLETED --}}
                    @php
                        $isStep3Done = $surat->status == 'selesai';
                        $isStep3Active = $surat->status == 'selesai';
                    @endphp
                    <div class="timeline-item-modern {{ $isStep3Done ? 'done' : '' }} {{ $isStep3Active ? 'active' : '' }}" style="margin-bottom: 0;">
                        <div class="timeline-dot"></div>
                        <div class="ps-2">
                            <h6 class="fw-bold text-dark-mode mb-1" style="font-size: 14.5px;">Surat Selesai & TTE Diterbitkan</h6>
                            <p class="mb-0 text-muted small">Surat keterangan pengantar resmi telah disetujui secara digital dengan tanda tangan elektronik bersertifikat (TTE QR).</p>
                            
                            @if($surat->status != 'selesai')
                                <span class="badge bg-secondary bg-opacity-10 text-muted mt-2 fw-semibold" style="font-size: 11px;">
                                    <i class="bi bi-lock-fill me-1"></i> Menunggu persetujuan...
                                </span>
                            @else
                                <span class="badge bg-success bg-opacity-10 text-success mt-2 fw-semibold" style="font-size: 11px;">
                                    <i class="bi bi-shield-fill-check me-1"></i> Dokumen Siap & Sah
                                </span>
                            @endif
                        </div>
                    </div>

                </div>

                {{-- Catatan RT Feedback Box --}}
                @if($surat->catatan_rt)
                    <div class="p-3.5 rounded-4 bg-warning bg-opacity-10 border border-warning border-opacity-25 d-flex gap-3 align-items-start mb-5">
                        <div class="fs-4 text-warning" style="line-height: 1;"><i class="bi bi-chat-left-dots-fill"></i></div>
                        <div>
                            <h6 class="fw-bold text-warning mb-1" style="font-size: 13.5px;">Catatan Tambahan dari RT 26:</h6>
                            <p class="mb-0 text-dark-mode-muted small style-italic">"{{ $surat->catatan_rt }}"</p>
                        </div>
                    </div>
                @endif

                {{-- Action Box --}}
                <div class="border-top pt-4 mt-4 d-flex justify-content-between align-items-center">
                    <a href="{{ route('pengajuan.index') }}" class="text-decoration-none text-muted fw-semibold small">
                        <i class="bi bi-arrow-left me-1"></i> Lihat Semua Riwayat
                    </a>
                    
                    @if($surat->status == 'selesai')
                        <a href="{{ route('surat.download', $surat->id) }}" class="btn btn-main px-4 py-2 d-inline-flex align-items-center gap-1.5">
                            <i class="bi bi-cloud-arrow-down-fill fs-5"></i> Unduh Surat Selesai (PDF)
                        </a>
                    @else
                        <div class="d-flex align-items-center gap-2">
                            <div class="spinner-border spinner-border-sm text-primary" role="status">
                                <span class="visually-hidden">Loading...</span>
                            </div>
                            <span class="text-primary fw-semibold small">Permohonan Sedang Diproses</span>
                        </div>
                    @endif
                </div>

            @endif

        </div>

    </div>
</div>
@endsection
