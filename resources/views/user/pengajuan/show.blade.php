@extends('layouts.app')

@section('title', 'Tanda Terima & Detail Pengajuan — SIRA')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-9">
        
        {{-- Navigation Header --}}
        <div class="d-flex align-items-center justify-content-between mb-4">
            <a href="{{ route('pengajuan.index') }}" class="btn btn-outline-secondary rounded-3 px-3 py-2 text-dark-mode d-inline-flex align-items-center gap-2">
                <i class="bi bi-arrow-left"></i> Kembali ke Riwayat
            </a>
            
            @if($surat->status == 'selesai')
                <a href="{{ route('surat.download', $surat->id) }}" class="btn btn-main rounded-3 px-4 py-2 d-inline-flex align-items-center gap-2">
                    <i class="bi bi-cloud-arrow-down-fill fs-5"></i> Unduh PDF Resmi
                </a>
            @elseif($surat->status != 'ditolak')
                <a href="{{ route('surat.edit', $surat->id) }}" class="btn btn-light border rounded-3 px-3 py-2 text-warning d-inline-flex align-items-center gap-2">
                    <i class="bi bi-pencil-square"></i> Edit Pengajuan
                </a>
            @endif
        </div>

        {{-- Main Glass Receipt Card --}}
        <div class="card-modern p-0 overflow-hidden shadow-lg border-0 mb-4">
            
            {{-- Receipt Header Banner --}}
            <div class="p-4 bg-gradient-premium text-white d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                <div class="d-flex align-items-center gap-3">
                    <div style="width: 54px; height: 54px; border-radius: 14px; background: rgba(255,255,255,0.15); backdrop-filter: blur(8px); display: flex; align-items: center; justify-content: center; color: white;">
                        <i class="bi bi-file-earmark-check-fill fs-2"></i>
                    </div>
                    <div>
                        <span class="badge bg-white bg-opacity-25 text-white mb-1 px-2.5 py-1 rounded text-uppercase font-monospace tracking-wider" style="font-size: 10px; font-weight: 700;">TANDA TERIMA DIGITAL</span>
                        <h4 class="fw-bold mb-0">Surat Keterangan {{ $surat->jenis_surat }}</h4>
                    </div>
                </div>
                
                <div class="text-md-end">
                    <span class="d-block small opacity-75 font-monospace">NOMOR DOKUMEN</span>
                    <span class="fw-bold fs-5 font-monospace text-warning">{{ $surat->nomor_surat ?? 'BELUM DITERBITKAN' }}</span>
                </div>
            </div>

            {{-- Receipt Body --}}
            <div class="p-4 p-md-5">
                
                {{-- Quick Stats Row --}}
                <div class="row g-4 mb-5">
                    <div class="col-6 col-md-3">
                        <div class="p-3 rounded-4 bg-light-mode border text-center">
                            <span class="d-block small text-muted mb-1 text-uppercase tracking-wider" style="font-size: 10px; font-weight: 700;">Status Dokumen</span>
                            @if($surat->status == 'selesai')
                                <span class="badge px-3 py-2 rounded-pill bg-success bg-opacity-10 text-success fw-semibold" style="font-size: 12px;">
                                    <i class="bi bi-check-circle-fill me-1"></i> Selesai
                                </span>
                            @elseif($surat->status == 'proses' || $surat->status == 'diproses')
                                <span class="badge px-3 py-2 rounded-pill bg-info bg-opacity-10 text-info fw-semibold" style="font-size: 12px;">
                                    <i class="bi bi-arrow-repeat spin me-1"></i> Diproses
                                </span>
                            @elseif($surat->status == 'pending')
                                <span class="badge px-3 py-2 rounded-pill bg-warning bg-opacity-10 text-warning fw-semibold" style="font-size: 12px;">
                                    <i class="bi bi-hourglass-split me-1"></i> Pending
                                </span>
                            @else
                                <span class="badge px-3 py-2 rounded-pill bg-danger bg-opacity-10 text-danger fw-semibold" style="font-size: 12px;">
                                    <i class="bi bi-x-circle-fill me-1"></i> Ditolak
                                </span>
                            @endif
                        </div>
                    </div>
                    
                    <div class="col-6 col-md-3">
                        <div class="p-3 rounded-4 bg-light-mode border text-center">
                            <span class="d-block small text-muted mb-1 text-uppercase tracking-wider" style="font-size: 10px; font-weight: 700;">Tanggal Pengajuan</span>
                            <span class="fw-bold text-dark-mode" style="font-size: 13.5px;">{{ $surat->created_at->format('d M Y') }}</span>
                        </div>
                    </div>

                    <div class="col-6 col-md-3">
                        <div class="p-3 rounded-4 bg-light-mode border text-center">
                            <span class="d-block small text-muted mb-1 text-uppercase tracking-wider" style="font-size: 10px; font-weight: 700;">Pemohon</span>
                            <span class="fw-bold text-dark-mode" style="font-size: 13.5px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; display: block;" title="{{ $surat->user->name }}">
                                {{ $surat->user->name }}
                            </span>
                        </div>
                    </div>

                    <div class="col-6 col-md-3">
                        <div class="p-3 rounded-4 bg-light-mode border text-center">
                            <span class="d-block small text-muted mb-1 text-uppercase tracking-wider" style="font-size: 10px; font-weight: 700;">Metode TTD</span>
                            <span class="fw-bold text-primary" style="font-size: 13.5px;">
                                <i class="bi bi-qr-code-scan me-1"></i> TTE Digital
                            </span>
                        </div>
                    </div>
                </div>

                {{-- Catatan RT Feedback Block (If Rejected or Processed with Note) --}}
                @if($surat->catatan_rt)
                    <div class="mb-5 p-4 rounded-4 bg-warning bg-opacity-10 border border-warning border-opacity-25 d-flex gap-3 align-items-start">
                        <div class="fs-4 text-warning" style="line-height: 1;"><i class="bi bi-chat-left-dots-fill"></i></div>
                        <div>
                            <h6 class="fw-bold text-warning mb-1">Catatan & Umpan Balik RT 26:</h6>
                            <p class="mb-0 text-dark-mode-muted small style-italic">"{{ $surat->catatan_rt }}"</p>
                        </div>
                    </div>
                @endif

                {{-- Parameter Details --}}
                <div class="mb-5">
                    <h5 class="fw-bold text-dark-mode mb-3 d-flex align-items-center gap-2">
                        <i class="bi bi-journal-text text-primary"></i> Detail Parameter Administrasi
                    </h5>
                    
                    <div class="table-responsive border rounded-4 overflow-hidden" style="border-color: var(--border-light) !important;">
                        <table class="table align-middle mb-0" style="background: transparent;">
                            <tbody>
                                @foreach($surat->keperluan_detail as $key => $value)
                                    <tr class="hover-row">
                                        <td class="fw-bold py-3 ps-4 text-dark-mode text-uppercase tracking-wider text-muted" style="width: 35%; font-size: 11px;">
                                            {{ $key }}
                                        </td>
                                        <td class="py-3 pe-4 text-dark-mode" style="font-size: 14px; font-weight: 550;">
                                            {!! nl2br(e($value)) !!}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- Attachment Details --}}
                <div class="mb-4">
                    <h5 class="fw-bold text-dark-mode mb-3 d-flex align-items-center gap-2">
                        <i class="bi bi-paperclip text-primary"></i> Dokumen Lampiran Pendukung
                    </h5>
                    
                    @if($surat->lampiran)
                        <div class="p-3.5 rounded-4 bg-light-mode border d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3">
                            <div class="d-flex align-items-center gap-3">
                                <div style="width: 44px; height: 44px; border-radius: 10px; background: var(--success-glow); display: flex; align-items: center; justify-content: center; color: var(--success);">
                                    <i class="bi bi-file-earmark-pdf-fill fs-4"></i>
                                </div>
                                <div>
                                    <p class="mb-0 fw-bold text-dark-mode" style="font-size: 14px;">Berkas Terunggah Warga</p>
                                    <small class="text-muted" style="font-size: 11.5px;">Lampiran untuk verifikasi Ketua RT 26</small>
                                </div>
                            </div>
                            <div>
                                <a href="{{ asset('storage/' . $surat->lampiran) }}" target="_blank" class="btn btn-sm btn-outline-primary rounded-3 px-3 py-2 fw-semibold d-inline-flex align-items-center gap-1.5">
                                    Lihat Lampiran <i class="bi bi-box-arrow-up-right"></i>
                                </a>
                            </div>
                        </div>
                    @else
                        <div class="p-4 rounded-4 bg-light-mode border text-center text-muted">
                            <i class="bi bi-paperclip fs-1 opacity-25 d-block mb-2"></i>
                            <span class="small">Tidak ada berkas lampiran pendukung yang disertakan saat pengajuan.</span>
                        </div>
                    @endif
                </div>

                {{-- TTE Verification Details (If Approved) --}}
                @if($surat->status == 'selesai')
                    <div class="mt-5 pt-4 border-top">
                        <div class="p-4 rounded-4 bg-primary bg-opacity-5 border border-primary border-opacity-10 row align-items-center g-4">
                            <div class="col-md-9 text-center text-md-start">
                                <h6 class="fw-bold text-primary mb-1 d-flex align-items-center justify-content-center justify-content-md-start gap-1.5">
                                    <i class="bi bi-shield-fill-check"></i> Dokumen Bersertifikat Elektronik (TTE)
                                </h6>
                                <p class="mb-0 text-muted small mt-1">
                                    Surat keterangan resmi ini diterbitkan secara legal oleh RT 26. Dokumen ini dilengkapi tanda tangan elektronik resmi (TTE) berbasis QR Code yang dienkripsi dan dapat langsung diverifikasi validitasnya secara publik menggunakan perangkat seluler.
                                </p>
                            </div>
                            <div class="col-md-3 text-center">
                                <img src="https://api.qrserver.com/v1/create-qr-code/?size=110x110&data={{ urlencode(route('surat.show', $surat->id)) }}&color=4f46e5" alt="TTE QR Verification" class="img-fluid rounded-3 border bg-white p-1" style="max-height: 100px;">
                                <small class="d-block text-muted mt-2 font-monospace" style="font-size: 9px; font-weight: 700;">SCAN VERIFIKASI</small>
                            </div>
                        </div>
                    </div>
                @endif

            </div>
            
        </div>

    </div>
</div>
@endsection
