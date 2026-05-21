@extends('layouts.app')

@section('title', 'Riwayat Pengajuan - SIRA')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-10">
        
        <div class="card-modern p-4">
            
            {{-- Header --}}
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 border-bottom pb-4 mb-4">
                <div class="d-flex align-items-center gap-3">
                    <div style="width: 50px; height: 50px; border-radius: 12px; background: var(--primary-glow); display: flex; align-items: center; justify-content: center; color: var(--primary);">
                        <i class="bi bi-clock-history fs-3"></i>
                    </div>
                    <div>
                        <h4 class="fw-bold mb-0 text-dark-mode">Riwayat Pengajuan Surat</h4>
                        <p class="mb-0 text-muted small">Daftar lengkap dan status real-time surat pengantar Anda yang diajukan ke RT 26.</p>
                    </div>
                </div>
                <div>
                    <a href="{{ route('user.dashboard') }}" class="btn btn-outline-secondary rounded-3 px-3 py-2 text-dark-mode">
                        <i class="bi bi-grid-fill me-1"></i> Dashboard Warga
                    </a>
                </div>
            </div>

            {{-- Table Wrapper --}}
            <div class="table-responsive rounded-4 border overflow-hidden" style="border-color: var(--border-light) !important;">
                <table class="table align-middle mb-0" style="background: transparent;">
                    <thead class="bg-light-mode border-bottom" style="border-color: var(--border-light) !important;">
                        <tr>
                            <th class="ps-4 py-3 text-muted small fw-bold text-uppercase" style="letter-spacing: 0.05em;">Jenis Surat</th>
                            <th class="py-3 text-muted small fw-bold text-uppercase" style="letter-spacing: 0.05em;">Nomor Surat</th>
                            <th class="py-3 text-muted small fw-bold text-uppercase" style="letter-spacing: 0.05em;">Tanggal Pengajuan</th>
                            <th class="py-3 text-muted small fw-bold text-uppercase" style="letter-spacing: 0.05em;">Status Pelacakan</th>
                            <th class="pe-4 py-3 text-center text-muted small fw-bold text-uppercase" style="letter-spacing: 0.05em; width: 180px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($surats as $s)
                            <tr class="hover-row">
                                <td class="ps-4 py-3 fw-bold text-dark-mode" style="font-size: 14.5px;">
                                    <i class="bi bi-file-earmark-text-fill text-primary me-2"></i> Surat {{ $s->jenis_surat }}
                                </td>
                                <td class="py-3 font-monospace small text-muted">
                                    {{ $s->nomor_surat ?? 'Belum Diterbitkan' }}
                                </td>
                                <td class="py-3 text-muted small">
                                    {{ $s->created_at->format('d M Y') }}
                                </td>
                                <td class="py-3">
                                    @if($s->status == 'selesai')
                                        <span class="badge px-3 py-2 rounded-pill bg-success bg-opacity-10 text-success fw-semibold" style="font-size: 11.5px;">
                                            <i class="bi bi-check-circle-fill me-1"></i> Selesai
                                        </span>
                                    @elseif($s->status == 'proses' || $s->status == 'diproses')
                                        <span class="badge px-3 py-2 rounded-pill bg-info bg-opacity-10 text-info fw-semibold" style="font-size: 11.5px;">
                                            <i class="bi bi-arrow-repeat spin me-1"></i> Diproses
                                        </span>
                                    @elseif($s->status == 'pending')
                                        <span class="badge px-3 py-2 rounded-pill bg-warning bg-opacity-10 text-warning fw-semibold" style="font-size: 11.5px;">
                                            <i class="bi bi-hourglass-split me-1"></i> Pending
                                        </span>
                                    @else
                                        <span class="badge px-3 py-2 rounded-pill bg-danger bg-opacity-10 text-danger fw-semibold" style="font-size: 11.5px;">
                                            <i class="bi bi-x-circle-fill me-1"></i> Ditolak
                                        </span>
                                    @endif
                                </td>
                                <td class="pe-4 py-3 text-center">
                                    <div class="d-flex justify-content-center gap-2">
                                        <a href="{{ route('surat.show', $s->id) }}" class="btn btn-sm btn-light border rounded-3 px-2 py-1 text-dark-mode" title="Detail Surat">
                                            <i class="bi bi-eye-fill"></i>
                                        </a>

                                        @if($s->status != 'selesai')
                                            <a href="{{ route('surat.edit', $s->id) }}" class="btn btn-sm btn-light border rounded-3 px-2 py-1 text-warning" title="Edit Data">
                                                <i class="bi bi-pencil-fill"></i>
                                            </a>
                                        @endif

                                        @if($s->status == 'selesai')
                                            <a href="{{ route('surat.download', $s->id) }}" class="btn btn-sm btn-main rounded-3 px-2 py-1" title="Unduh PDF Resmi">
                                                <i class="bi bi-cloud-arrow-down-fill"></i>
                                            </a>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-5">
                                    <div class="py-4">
                                        <i class="bi bi-file-earmark-x d-block fs-1 opacity-25 mb-3"></i>
                                        <span class="small fw-semibold">Anda belum memiliki riwayat pengajuan surat keterangan.</span>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            @if($surats->hasPages())
                <div class="mt-4 d-flex justify-content-center">
                    {{ $surats->links() }}
                </div>
            @endif

        </div>

    </div>
</div>
@endsection
