@extends('rt.layouts.app')

@section('title', 'Kelola Pengajuan Surat — SIRA')

@section('content')
{{-- Header --}}
<div class="d-flex align-items-center gap-3 border-bottom pb-4 mb-4">
    <div style="width: 50px; height: 50px; border-radius: 12px; background: var(--primary-glow); display: flex; align-items: center; justify-content: center; color: var(--primary);">
        <i class="bi bi-file-earmark-text-fill fs-3"></i>
    </div>
    <div>
        <h4 class="fw-bold mb-0 text-dark-mode">Kelola Pengajuan Surat Warga</h4>
        <p class="mb-0 text-muted small">Tinjau parameter berkas terstruktur, kelengkapan lampiran, dan perbarui status surat warga.</p>
    </div>
</div>

{{-- Main Table Card --}}
<div class="card-modern p-4">
    
    {{-- Filter & Export Bar --}}
    <form action="{{ route('rt.surat') }}" method="GET" class="row g-3 align-items-end mb-4 p-3 rounded-4 bg-light-mode border" style="background: rgba(var(--primary-rgb), 0.02); border-color: var(--border-light) !important;">
        <div class="col-md-3">
            <label class="form-label small fw-bold text-muted text-uppercase tracking-wider mb-1.5" style="font-size: 10px; letter-spacing: 0.05em;">Tanggal Mulai</label>
            <input type="date" name="start_date" class="form-control text-dark-mode" value="{{ request('start_date') }}" style="border-radius: 10px; border-color: var(--border-light); font-size: 13.5px;">
        </div>
        <div class="col-md-3">
            <label class="form-label small fw-bold text-muted text-uppercase tracking-wider mb-1.5" style="font-size: 10px; letter-spacing: 0.05em;">Tanggal Selesai</label>
            <input type="date" name="end_date" class="form-control text-dark-mode" value="{{ request('end_date') }}" style="border-radius: 10px; border-color: var(--border-light); font-size: 13.5px;">
        </div>
        <div class="col-md-3">
            <label class="form-label small fw-bold text-muted text-uppercase tracking-wider mb-1.5" style="font-size: 10px; letter-spacing: 0.05em;">Status Pelacakan</label>
            <select name="status" class="form-select text-dark-mode" style="border-radius: 10px; border-color: var(--border-light); font-size: 13.5px;">
                <option value="all" {{ request('status') == 'all' ? 'selected' : '' }}>Semua Status</option>
                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="diproses" {{ request('status') == 'diproses' ? 'selected' : '' }}>Diproses</option>
                <option value="selesai" {{ request('status') == 'selesai' ? 'selected' : '' }}>Selesai</option>
                <option value="ditolak" {{ request('status') == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
            </select>
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button type="submit" class="btn btn-outline-primary rounded-3 px-3 py-2 fw-bold flex-grow-1 text-dark-mode d-inline-flex align-items-center justify-content-center gap-1.5" style="border-radius: 10px !important; font-size: 13.5px; height: 38px;">
                <i class="bi bi-funnel-fill"></i> Saring
            </button>
            <a href="{{ route('rt.surat.ekspor', request()->query()) }}" class="btn btn-main rounded-3 px-3 py-2 fw-bold flex-grow-1 d-inline-flex align-items-center justify-content-center gap-1.5" style="border-radius: 10px !important; font-size: 13.5px; height: 38px;">
                <i class="bi bi-file-earmark-spreadsheet"></i> Ekspor CSV
            </a>
        </div>
    </form>
    
    <div class="table-responsive rounded-4 border overflow-hidden" style="border-color: var(--border-light) !important;">
        <table class="table align-middle mb-0" style="background: transparent;">
            <thead class="bg-light-mode border-bottom" style="border-color: var(--border-light) !important;">
                <tr>
                    <th class="ps-4 py-3 text-muted small fw-bold text-uppercase" style="letter-spacing: 0.05em;">Nama Warga</th>
                    <th class="py-3 text-muted small fw-bold text-uppercase" style="letter-spacing: 0.05em;">Jenis Surat</th>
                    <th class="py-3 text-muted small fw-bold text-uppercase" style="letter-spacing: 0.05em;">Tanggal Masuk</th>
                    <th class="py-3 text-muted small fw-bold text-uppercase" style="letter-spacing: 0.05em;">Status Pelacakan</th>
                    <th class="pe-4 py-3 text-center text-muted small fw-bold text-uppercase" style="letter-spacing: 0.05em; width: 160px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($surats as $s)
                    {{-- Row Utama --}}
                    <tr class="hover-row">
                        <td class="ps-4 py-3 fw-bold text-dark-mode" style="font-size: 14.5px;">
                            {{ $s->user->name }}
                            <small class="d-block text-muted font-monospace" style="font-size: 11.5px; font-weight: normal;">NIK: {{ $s->user->nik }}</small>
                        </td>
                        <td class="py-3 fw-bold text-dark-mode" style="font-size: 14.5px;">
                            <i class="bi bi-file-earmark-text-fill text-primary me-1.5"></i> Surat {{ $s->jenis_surat }}
                        </td>
                        <td class="py-3 text-muted small">
                            {{ $s->created_at->format('d M Y, H:i') }} WIB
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
                            <button class="btn btn-sm btn-outline-primary rounded-3 px-3 py-1.5 fw-bold d-inline-flex align-items-center gap-1.5 text-dark-mode" type="button" data-bs-toggle="collapse" data-bs-target="#details-{{ $s->id }}" aria-expanded="false" aria-controls="details-{{ $s->id }}">
                                <i class="bi bi-folder2-open"></i> Tinjau Berkas
                            </button>
                        </td>
                    </tr>
                    
                    {{-- Row Collapse Detail --}}
                    <tr class="collapse-row">
                        <td colspan="5" class="p-0 border-0">
                            <div class="collapse" id="details-{{ $s->id }}">
                                <div class="p-4 p-md-5 bg-light-mode border-bottom" style="background: rgba(var(--primary-rgb), 0.01);">
                                    <div class="row g-4">
                                        
                                        {{-- Kolom Kiri: Parameter Data JSON --}}
                                        <div class="col-md-7">
                                            <h6 class="fw-bold text-dark-mode mb-3 d-flex align-items-center gap-1.5">
                                                <i class="bi bi-journal-text text-primary"></i> Parameter Administrasi
                                            </h6>
                                            
                                            <div class="table-responsive border rounded-4 bg-white overflow-hidden">
                                                <table class="table align-middle mb-0" style="font-size: 13.5px;">
                                                    <tbody>
                                                        @foreach($s->keperluan_detail as $key => $value)
                                                            <tr>
                                                                <td class="fw-bold py-2.5 ps-3 text-muted text-uppercase tracking-wider" style="width: 35%; font-size: 10.5px;">{{ $key }}</td>
                                                                <td class="py-2.5 pe-3 text-dark-mode fw-semibold">{!! nl2br(e($value)) !!}</td>
                                                            </tr>
                                                        @endforeach
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                        
                                        {{-- Kolom Kanan: Lampiran & Update Status --}}
                                        <div class="col-md-5">
                                            
                                            {{-- Lampiran --}}
                                            <div class="mb-4">
                                                <h6 class="fw-bold text-dark-mode mb-2.5 d-flex align-items-center gap-1.5">
                                                    <i class="bi bi-paperclip text-primary"></i> Berkas Lampiran Warga
                                                </h6>
                                                @if($s->lampiran)
                                                    <div class="p-3 rounded-4 bg-white border d-flex justify-content-between align-items-center gap-2">
                                                        <div class="d-flex align-items-center gap-2.5">
                                                            <div style="width: 38px; height: 38px; border-radius: 8px; background: var(--success-glow); color: var(--success); display: flex; align-items: center; justify-content: center; font-size: 18px;">
                                                                <i class="bi bi-file-earmark-pdf-fill"></i>
                                                            </div>
                                                            <div>
                                                                <p class="mb-0 fw-bold small text-dark-mode" style="line-height: 1.2;">Dokumen Lampiran</p>
                                                                <small class="text-muted" style="font-size: 11px;">Maksimal 2MB</small>
                                                            </div>
                                                        </div>
                                                        <button type="button" 
                                                                class="btn btn-sm btn-outline-primary rounded-3 fw-bold btn-preview-attachment"
                                                                data-url="{{ asset('storage/' . $s->lampiran) }}"
                                                                data-filename="{{ basename($s->lampiran) }}">
                                                            Lihat <i class="bi bi-eye-fill"></i>
                                                        </button>
                                                    </div>
                                                @else
                                                    <div class="p-3.5 rounded-4 bg-white border text-center text-muted small">
                                                        <i class="bi bi-paperclip fs-4 opacity-25 d-block mb-1"></i>
                                                        Tidak ada berkas lampiran pendukung.
                                                    </div>
                                                @endif
                                            </div>

                                            {{-- Form Pembaruan Status --}}
                                            <div>
                                                <h6 class="fw-bold text-dark-mode mb-2.5 d-flex align-items-center gap-1.5">
                                                    <i class="bi bi-shield-fill-check text-primary"></i> Tindakan Administrasi RT
                                                </h6>
                                                
                                                <form action="{{ route('rt.surat.status', $s->id) }}" method="POST" class="p-3.5 rounded-4 bg-white border">
                                                    @csrf
                                                    @method('PATCH')
                                                    
                                                    {{-- Select Status --}}
                                                    <div class="mb-3">
                                                        <label class="form-label small fw-bold text-muted text-uppercase tracking-wider" style="font-size: 10px;">Pilih Status Layanan</label>
                                                        <select name="status" class="form-select" required>
                                                            <option value="pending" {{ $s->status == 'pending' ? 'selected' : '' }}>Pending (Menunggu Antrean)</option>
                                                            <option value="diproses" {{ in_array($s->status, ['proses', 'diproses']) ? 'selected' : '' }}>Diproses (Sedang Ditinjau)</option>
                                                            <option value="selesai" {{ $s->status == 'selesai' ? 'selected' : '' }}>Selesai (Terbitkan TTE PDF)</option>
                                                            <option value="ditolak" {{ $s->status == 'ditolak' ? 'selected' : '' }}>Ditolak (Kembalikan ke Warga)</option>
                                                        </select>
                                                    </div>

                                                    {{-- Feedback Catatan --}}
                                                    <div class="mb-4">
                                                        <label class="form-label small fw-bold text-muted text-uppercase tracking-wider d-flex justify-content-between align-items-center" style="font-size: 10px;">
                                                            <span>Catatan Umpan Balik RT</span>
                                                            <span class="text-lowercase fw-normal text-muted">(opsional)</span>
                                                        </label>
                                                        <textarea name="catatan_rt" class="form-control small" rows="2" placeholder="Contoh: Lampiran kurang jelas, mohon unggah ulang..." style="font-size: 13px;">{{ $s->catatan_rt }}</textarea>
                                                    </div>

                                                    {{-- Submit Buttons --}}
                                                    <div class="d-flex gap-2">
                                                        <button type="submit" class="btn btn-main btn-sm py-2 rounded-3 fw-bold flex-grow-1">
                                                            <i class="bi bi-save me-1"></i> Perbarui Status
                                                        </button>
                                                        @if($s->status == 'selesai' && $s->file_pdf)
                                                            <a href="{{ route('surat.download', $s->id) }}" class="btn btn-outline-success btn-sm py-2 rounded-3 fw-bold" title="Unduh Hasil PDF">
                                                                <i class="bi bi-file-earmark-pdf"></i>
                                                            </a>
                                                        @endif
                                                    </div>

                                                </form>
                                            </div>

                                        </div>

                                    </div>
                                </div>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-5">
                            <i class="bi bi-file-earmark-x fs-1 opacity-25 d-block mb-3"></i>
                            <span class="small fw-semibold">Belum ada warga yang mengajukan permohonan surat keterangan.</span>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>

{{-- MODAL PREVIEW DOKUMEN LAMPIRAN --}}
<div class="modal fade" id="previewModal" tabindex="-1" aria-labelledby="previewModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content card-modern p-0 border-0 overflow-hidden shadow-lg" style="background: var(--card-light) !important;">
            
            <div class="modal-header border-bottom p-4">
                <div>
                    <h5 class="modal-title fw-bold text-dark-mode d-flex align-items-center gap-2" id="previewModalLabel">
                        <i class="bi bi-file-earmark-medical text-primary"></i> Preview Lampiran Warga
                    </h5>
                    <p class="text-muted small mb-0 mt-0.5" id="preview-filename" style="font-size: 11.5px;"></p>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            
            <div class="modal-body p-0 text-center" style="background: var(--bg-light); min-height: 400px; display: flex; align-items: center; justify-content: center; position: relative;">
                {{-- Spinner/Loading indicator --}}
                <div id="preview-loading" class="position-absolute top-50 start-50 translate-middle d-none">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                </div>

                {{-- Iframe for PDF --}}
                <iframe id="preview-iframe" src="" style="width: 100%; height: 550px; border: none;" class="d-none"></iframe>

                {{-- Image element --}}
                <img id="preview-image" src="" alt="Lampiran Image" style="max-width: 100%; max-height: 550px; object-fit: contain;" class="d-none p-3 rounded-4">

                {{-- Fallback text if format not supported --}}
                <div id="preview-fallback" class="d-none p-5 text-muted">
                    <i class="bi bi-exclamation-triangle-fill fs-2 text-warning d-block mb-3"></i>
                    <p class="mb-3 small fw-bold">Preview tidak dapat dimuat secara langsung di browser ini.</p>
                </div>
            </div>
            
            <div class="modal-footer border-top p-4 d-flex justify-content-between align-items-center">
                <a id="preview-external-link" href="" target="_blank" class="btn btn-sm btn-outline-primary rounded-3 px-3 py-2 fw-bold d-inline-flex align-items-center gap-1.5 text-dark-mode">
                    <i class="bi bi-box-arrow-up-right"></i> Buka di Tab Baru
                </a>
                <button type="button" class="btn btn-main rounded-3 px-4 py-2 fw-bold" data-bs-dismiss="modal">Tutup Preview</button>
            </div>
            
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const previewModalEl = document.getElementById('previewModal');
        if (!previewModalEl) return;

        const previewModal = new bootstrap.Modal(previewModalEl);
        const iframe = document.getElementById('preview-iframe');
        const image = document.getElementById('preview-image');
        const fallback = document.getElementById('preview-fallback');
        const loading = document.getElementById('preview-loading');
        const filenameText = document.getElementById('preview-filename');
        const externalLink = document.getElementById('preview-external-link');

        document.querySelectorAll('.btn-preview-attachment').forEach(button => {
            button.addEventListener('click', function() {
                const url = this.getAttribute('data-url');
                const filename = this.getAttribute('data-filename');

                // Reset elements
                iframe.classList.add('d-none');
                image.classList.add('d-none');
                fallback.classList.add('d-none');
                loading.classList.remove('d-none');

                filenameText.textContent = filename;
                externalLink.href = url;

                const isPDF = filename.toLowerCase().endsWith('.pdf');
                const isImage = /\.(png|jpe?g|gif|webp|bmp)$/i.test(filename);

                if (isPDF) {
                    iframe.src = url;
                    iframe.onload = () => {
                        loading.classList.add('d-none');
                        iframe.classList.remove('d-none');
                    };
                } else if (isImage) {
                    image.src = url;
                    image.onload = () => {
                        loading.classList.add('d-none');
                        image.classList.remove('d-none');
                    };
                } else {
                    loading.classList.add('d-none');
                    fallback.classList.remove('d-none');
                }

                previewModal.show();
            });
        });

        // Reset source when modal is hidden
        previewModalEl.addEventListener('hidden.bs.modal', function () {
            iframe.src = '';
            image.src = '';
        });
    });
</script>
@endsection
