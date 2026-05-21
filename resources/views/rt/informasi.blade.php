@extends('rt.layouts.app')

@section('title', 'Kelola Informasi RT 26 — SIRA')

@section('content')
{{-- Header --}}
<div class="d-flex align-items-center gap-3 border-bottom pb-4 mb-5">
    <div style="width: 50px; height: 50px; border-radius: 12px; background: var(--primary-glow); display: flex; align-items: center; justify-content: center; color: var(--primary);">
        <i class="bi bi-megaphone-fill fs-3"></i>
    </div>
    <div>
        <h4 class="fw-bold mb-0 text-dark-mode">Pengumuman & Informasi RT 26</h4>
        <p class="mb-0 text-muted small">Tulis pengumuman penting untuk disiarkan secara instan pada dasbor setiap warga.</p>
    </div>
</div>

<div class="row g-4">
    
    {{-- LEFT COLUMN: SUBMIT FORM --}}
    <div class="col-lg-5">
        <div class="card-modern p-4 border-0 shadow-sm">
            <h5 class="fw-bold text-dark-mode mb-3 border-bottom pb-2">
                <i class="bi bi-plus-circle text-primary me-1.5"></i> Buat Informasi Baru
            </h5>
            
            <form method="POST" action="{{ route('rt.informasi.store') }}">
                @csrf
                
                {{-- Judul --}}
                <div class="mb-3">
                    <label class="form-label text-dark-mode fw-semibold small" for="judul">Judul Pengumuman</label>
                    <input type="text" name="judul" id="judul" class="form-control" placeholder="Contoh: Jadwal Kerja Bakti Bulanan" required autocomplete="off">
                </div>

                {{-- Isi --}}
                <div class="mb-4">
                    <label class="form-label text-dark-mode fw-semibold small" for="isi">Isi Detail Informasi</label>
                    <textarea name="isi" id="isi" rows="5" class="form-control" placeholder="Tuliskan detail pengumuman secara rinci..." required></textarea>
                </div>

                {{-- Submit --}}
                <div class="d-grid">
                    <button type="submit" class="btn btn-main py-2.5 rounded-3 fw-bold">
                        <i class="bi bi-send-fill me-1.5"></i> Siarkan Pengumuman
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- RIGHT COLUMN: FEED LIST --}}
    <div class="col-lg-7">
        <div class="card-modern p-4 border-0 shadow-sm">
            <h5 class="fw-bold text-dark-mode mb-4 border-bottom pb-2">
                <i class="bi bi-list-stars text-primary me-1.5"></i> Daftar Informasi Aktif
            </h5>
            
            <div class="d-flex flex-column gap-3">
                @forelse($informasi as $info)
                    <div class="p-3.5 rounded-4 bg-light-mode border" style="border-left: 4px solid var(--primary) !important;">
                        <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                            <h6 class="fw-bold text-dark-mode mb-0" style="font-size: 15px;">{{ $info->judul }}</h6>
                            <span class="badge bg-primary bg-opacity-10 text-primary font-monospace" style="font-size: 10px; font-weight: 700;">
                                {{ $info->created_at->format('d M Y') }}
                            </span>
                        </div>
                        <p class="mb-3 text-muted small" style="line-height: 1.6; white-space: pre-line;">{!! e($info->isi) !!}</p>
                        
                        {{-- Action Buttons --}}
                        <div class="border-top pt-2.5 d-flex justify-content-end gap-2">
                            <button type="button" 
                                    class="btn btn-sm btn-outline-primary rounded-3 py-1 px-2.5 small fw-bold d-inline-flex align-items-center gap-1.5 btn-edit-announcement"
                                    data-id="{{ $info->id }}"
                                    data-judul="{{ $info->judul }}"
                                    data-isi="{{ $info->isi }}">
                                <i class="bi bi-pencil-square"></i> Edit
                            </button>
                            <form action="{{ route('rt.informasi.destroy', $info->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus pengumuman ini? Tindakan ini tidak dapat dibatalkan.')" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger rounded-3 py-1 px-2.5 small fw-bold d-inline-flex align-items-center gap-1.5">
                                    <i class="bi bi-trash3-fill"></i> Hapus
                                </button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-5 text-muted">
                        <i class="bi bi-megaphone fs-1 opacity-25 d-block mb-2"></i>
                        <span class="small fw-semibold">Belum ada informasi/pengumuman yang disiarkan Ketua RT.</span>
                    </div>
                @endforelse
            </div>
        </div>
    </div>

</div>

{{-- MODAL EDIT PENGUMUMAN --}}
<div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content card-modern p-0 border-0 overflow-hidden shadow-lg" style="background: var(--card-light) !important;">
            
            <div class="modal-header border-bottom p-4">
                <h5 class="modal-title fw-bold text-dark-mode d-flex align-items-center gap-2" id="editModalLabel">
                    <i class="bi bi-pencil-square text-primary"></i> Edit Pengumuman RT
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            
            <form id="edit-form" method="POST" action="">
                @csrf
                @method('PUT')
                
                <div class="modal-body p-4">
                    {{-- Judul --}}
                    <div class="mb-3">
                        <label class="form-label text-dark-mode fw-semibold small" for="edit-judul">Judul Pengumuman</label>
                        <input type="text" name="judul" id="edit-judul" class="form-control" placeholder="Judul..." required autocomplete="off">
                    </div>

                    {{-- Isi --}}
                    <div class="mb-3">
                        <label class="form-label text-dark-mode fw-semibold small" for="edit-isi">Isi Detail Informasi</label>
                        <textarea name="isi" id="edit-isi" rows="5" class="form-control" placeholder="Tuliskan detail pengumuman..." required></textarea>
                    </div>
                </div>
                
                <div class="modal-footer border-top p-4 d-flex gap-2 justify-content-end">
                    <button type="button" class="btn btn-outline-secondary rounded-3 px-4 py-2 fw-bold text-dark-mode" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-main rounded-3 px-4 py-2 fw-bold">
                        <i class="bi bi-save me-1.5"></i> Simpan Perubahan
                    </button>
                </div>
            </form>
            
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        document.querySelectorAll('.btn-edit-announcement').forEach(button => {
            button.addEventListener('click', function() {
                const id = this.getAttribute('data-id');
                const judul = this.getAttribute('data-judul');
                const isi = this.getAttribute('data-isi');
                
                const form = document.getElementById('edit-form');
                form.action = `{{ url('/rt/informasi') }}/${id}`;
                
                document.getElementById('edit-judul').value = judul;
                document.getElementById('edit-isi').value = isi;
                
                const editModal = new bootstrap.Modal(document.getElementById('editModal'));
                editModal.show();
            });
        });
    });
</script>
@endsection
