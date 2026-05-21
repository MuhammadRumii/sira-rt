@extends('layouts.app')

@section('title', 'Edit Pengajuan Surat - SIRA')

@section('content')
@php
    $detail = $surat->keperluan_detail;
    // Clean and extract raw omset if it exists (e.g. from "Rp 5.000.000" to "5000000")
    $omsetRaw = isset($detail['Omset Bulanan']) ? preg_replace('/[^0-9]/', '', $detail['Omset Bulanan']) : '';
@endphp

<div class="row justify-content-center">
    <div class="col-lg-8">
        
        <div class="card-modern p-4">
            
            {{-- Header --}}
            <div class="d-flex align-items-center gap-3 border-bottom pb-4 mb-4">
                <div style="width: 50px; height: 50px; border-radius: 12px; background: var(--primary-glow); display: flex; align-items: center; justify-content: center; color: var(--primary);">
                    <i class="bi bi-pencil-square fs-3"></i>
                </div>
                <div>
                    <h4 class="fw-bold mb-0 text-dark-mode">Edit Pengajuan Surat</h4>
                    <p class="mb-0 text-muted small">Perbarui parameter atau lampiran pengajuan surat Anda yang belum diproses oleh RT.</p>
                </div>
            </div>

            @if($errors->any())
            <div class="alert alert-danger border-0 rounded-3 mb-4 shadow-sm d-flex align-items-center gap-2">
                <i class="bi bi-exclamation-triangle-fill fs-4 text-danger"></i>
                <div class="small">
                    <ul class="mb-0 ps-3">
                        @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
            @endif

            <form action="{{ route('surat.update', $surat->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                {{-- JENIS SURAT --}}
                <div class="mb-4">
                    <label class="form-label" for="jenis_surat">Jenis Surat Keterangan</label>
                    <select name="jenis_surat" id="jenis_surat" class="form-select" required>
                        <option value="">-- Pilih Jenis Surat --</option>
                        <option value="KTP" {{ old('jenis_surat', $surat->jenis_surat) == 'KTP' ? 'selected' : '' }}>KTP (Keterangan Pembuatan/Perpanjangan)</option>
                        <option value="KK" {{ old('jenis_surat', $surat->jenis_surat) == 'KK' ? 'selected' : '' }}>KK (Keterangan Pengurusan Kartu Keluarga)</option>
                        <option value="Domisili" {{ old('jenis_surat', $surat->jenis_surat) == 'Domisili' ? 'selected' : '' }}>Surat Keterangan Domisili Warga</option>
                        <option value="Usaha" {{ old('jenis_surat', $surat->jenis_surat) == 'Usaha' ? 'selected' : '' }}>SKU (Surat Keterangan Usaha)</option>
                        <option value="Lainnya" {{ old('jenis_surat', $surat->jenis_surat) == 'Lainnya' ? 'selected' : '' }}>Keperluan Lainnya</option>
                    </select>
                </div>

                {{-- ==========================================
                      FORM SPESIFIK KTP
                ========================================== --}}
                <div id="form-ktp" class="dynamic-form-section d-none mb-4 p-3 border rounded-3 bg-light-mode dynamic-form-card">
                    <h6 class="fw-bold mb-3 text-primary"><i class="bi bi-card-image me-2"></i>Parameter Dokumen KTP</h6>
                    
                    <div class="mb-3">
                        <label class="form-label">NIK Pemohon</label>
                        <input type="text" name="nik_pemohon" class="form-control" placeholder="16 digit NIK sesuai KTP" max-length="16" value="{{ old('nik_pemohon', $detail['NIK Pemohon'] ?? '') }}">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Alasan Pengajuan</label>
                        <select name="alasan_ktp" class="form-select">
                            <option value="">-- Pilih Alasan --</option>
                            <option value="Baru / Pembuatan Awal" {{ old('alasan_ktp', $detail['Alasan Pengajuan'] ?? '') == 'Baru / Pembuatan Awal' ? 'selected' : '' }}>Baru / Pembuatan Awal</option>
                            <option value="Perpanjangan KTP" {{ old('alasan_ktp', $detail['Alasan Pengajuan'] ?? '') == 'Perpanjangan KTP' ? 'selected' : '' }}>Perpanjangan KTP</option>
                            <option value="KTP Hilang / Rusak" {{ old('alasan_ktp', $detail['Alasan Pengajuan'] ?? '') == 'KTP Hilang / Rusak' ? 'selected' : '' }}>KTP Hilang / Rusak</option>
                            <option value="Perubahan Elemen Data" {{ old('alasan_ktp', $detail['Alasan Pengajuan'] ?? '') == 'Perubahan Elemen Data' ? 'selected' : '' }}>Perubahan Elemen Data</option>
                        </select>
                    </div>

                    <div>
                        <label class="form-label">Alamat Lengkap Pemohon</label>
                        <textarea name="alamat_pemohon" class="form-control" rows="2" placeholder="Tuliskan alamat lengkap tempat tinggal pemohon">{{ old('alamat_pemohon', $detail['Alamat Pemohon'] ?? '') }}</textarea>
                    </div>
                </div>

                {{-- ==========================================
                      FORM SPESIFIK KK
                ========================================== --}}
                <div id="form-kk" class="dynamic-form-section d-none mb-4 p-3 border rounded-3 bg-light-mode dynamic-form-card">
                    <h6 class="fw-bold mb-3 text-primary"><i class="bi bi-people-fill me-2"></i>Parameter Dokumen KK</h6>
                    
                    <div class="mb-3">
                        <label class="form-label">Nama Kepala Keluarga</label>
                        <input type="text" name="kepala_keluarga" class="form-control" placeholder="Nama Kepala Keluarga sesuai KK" value="{{ old('kepala_keluarga', $detail['Nama Kepala Keluarga'] ?? '') }}">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Nomor KK Lama / Saat Ini</label>
                        <input type="text" name="no_kk_lama" class="form-control" placeholder="16 digit Nomor Kartu Keluarga" max-length="16" value="{{ old('no_kk_lama', $detail['No KK Lama'] ?? '') }}">
                    </div>

                    <div>
                        <label class="form-label">Alasan Pengurusan</label>
                        <select name="alasan_kk" class="form-select">
                            <option value="">-- Pilih Alasan --</option>
                            <option value="Penambahan Anggota Keluarga (Kelahiran/Pindahan)" {{ old('alasan_kk', $detail['Alasan Pengajuan'] ?? '') == 'Penambahan Anggota Keluarga (Kelahiran/Pindahan)' ? 'selected' : '' }}>Penambahan Anggota Keluarga (Kelahiran/Pindahan)</option>
                            <option value="Pengurangan Anggota Keluarga (Kematian/Pindah Keluar)" {{ old('alasan_kk', $detail['Alasan Pengajuan'] ?? '') == 'Pengurangan Anggota Keluarga (Kematian/Pindah Keluar)' ? 'selected' : '' }}>Pengurangan Anggota Keluarga (Kematian/Pindah Keluar)</option>
                            <option value="Kartu Keluarga Hilang / Rusak" {{ old('alasan_kk', $detail['Alasan Pengajuan'] ?? '') == 'Kartu Keluarga Hilang / Rusak' ? 'selected' : '' }}>Kartu Keluarga Hilang / Rusak</option>
                            <option value="Pecah Kartu Keluarga Baru" {{ old('alasan_kk', $detail['Alasan Pengajuan'] ?? '') == 'Pecah Kartu Keluarga Baru' ? 'selected' : '' }}>Pecah Kartu Keluarga Baru</option>
                        </select>
                    </div>
                </div>

                {{-- ==========================================
                      FORM SPESIFIK DOMISILI
                ========================================== --}}
                <div id="form-domisili" class="dynamic-form-section d-none mb-4 p-3 border rounded-3 bg-light-mode dynamic-form-card">
                    <h6 class="fw-bold mb-3 text-primary"><i class="bi bi-house-door-fill me-2"></i>Parameter Surat Domisili</h6>
                    
                    <div class="mb-3">
                        <label class="form-label">Alamat Asal (Sesuai KTP/Daerah Asal)</label>
                        <textarea name="alamat_asal" class="form-control" rows="2" placeholder="Tuliskan alamat asal pemohon">{{ old('alamat_asal', $detail['Alamat Asal'] ?? '') }}</textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Alamat Domisili Baru (Tempat Tinggal Sekarang)</label>
                        <textarea name="alamat_domisili" class="form-control" rows="2" placeholder="Tuliskan alamat domisili di lingkungan RT 26">{{ old('alamat_domisili', $detail['Alamat Domisili'] ?? '') }}</textarea>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Tujuan Pembuatan Domisili</label>
                            <input type="text" name="tujuan_domisili" class="form-control" placeholder="Misal: Kerja, Sekolah, Bank" value="{{ old('tujuan_domisili', $detail['Tujuan Domisili'] ?? '') }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Lama Tinggal di RT 26</label>
                            <input type="text" name="lama_tinggal" class="form-control" placeholder="Misal: 6 Bulan, 2 Tahun" value="{{ old('lama_tinggal', $detail['Lama Tinggal'] ?? '') }}">
                        </div>
                    </div>
                </div>

                {{-- ==========================================
                      FORM SPESIFIK SKU (USAHA)
                ========================================== --}}
                <div id="form-usaha" class="dynamic-form-section d-none mb-4 p-3 border rounded-3 bg-light-mode dynamic-form-card">
                    <h6 class="fw-bold mb-3 text-primary"><i class="bi bi-shop-window me-2"></i>Parameter Surat Keterangan Usaha (SKU)</h6>
                    
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Nama Usaha / Toko</label>
                            <input type="text" name="nama_usaha" class="form-control" placeholder="Tuliskan nama usaha resmi" value="{{ old('nama_usaha', $detail['Nama Usaha'] ?? '') }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Sektor / Jenis Usaha</label>
                            <input type="text" name="jenis_usaha" class="form-control" placeholder="Misal: Kuliner, Jasa Jahit, Kelontong" value="{{ old('jenis_usaha', $detail['Jenis Usaha'] ?? '') }}">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Alamat Lengkap Tempat Usaha</label>
                        <textarea name="alamat_usaha" class="form-control" rows="2" placeholder="Tuliskan lokasi tempat usaha Anda berdiri">{{ old('alamat_usaha', $detail['Alamat Usaha'] ?? '') }}</textarea>
                    </div>

                    <div>
                        <label class="form-label">Rata-rata Omset Bulanan (Rp)</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light fw-bold">Rp</span>
                            <input type="number" name="omset" class="form-control" placeholder="Contoh: 5000000 (Hanya Angka)" value="{{ $omsetRaw }}">
                        </div>
                    </div>
                </div>

                {{-- ==========================================
                      FORM LAINNYA / FALLBACK
                ========================================== --}}
                <div id="form-lainnya" class="dynamic-form-section d-none mb-4">
                    <div class="mb-3">
                        <label class="form-label" for="keperluan">Tulis Deskripsi Keperluan</label>
                        <textarea name="keperluan" id="keperluan" class="form-control" rows="4" placeholder="Tuliskan keperluan surat secara detail disini...">{{ old('keperluan', json_last_error() === JSON_ERROR_NONE ? ($detail['Keperluan'] ?? $surat->keperluan) : $surat->keperluan) }}</textarea>
                    </div>
                </div>

                {{-- ==========================================
                      REAL PHYSICAL ATTACHMENTS
                ========================================== --}}
                <div class="mb-4">
                    <label class="form-label d-flex align-items-center justify-content-between">
                        <span>Unggah Lampiran Berkas Baru</span>
                        <small class="text-muted fw-normal">(Maksimal 2MB)</small>
                    </label>
                    <div class="p-3 border rounded-3 bg-light-mode" style="border-style: dashed !important; border-color: var(--border-light) !important;">
                        <div class="d-flex align-items-center gap-3">
                            <div style="font-size: 28px; color: var(--text-light-muted);"><i class="bi bi-cloud-arrow-up"></i></div>
                            <div style="flex-grow: 1;">
                                <input type="file" name="lampiran" id="lampiran" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
                                <small class="text-muted d-block mt-1" style="font-size: 11px;">Unggah berkas baru untuk mengganti lampiran sebelumnya (format PDF/JPG/PNG).</small>
                            </div>
                        </div>
                        
                        @if($surat->lampiran)
                            <div class="mt-3 p-2 bg-white rounded-3 border d-flex align-items-center gap-2 small text-muted">
                                <i class="bi bi-file-earmark-check-fill text-success fs-5"></i>
                                <span>Lampiran saat ini: </span>
                                <a href="{{ asset('storage/' . $surat->lampiran) }}" target="_blank" class="fw-bold text-primary text-decoration-none hover-underline">
                                    Lihat Berkas Terlampir <i class="bi bi-box-arrow-up-right font-10"></i>
                                </a>
                            </div>
                        @endif
                    </div>
                </div>

                {{-- BUTTONS --}}
                <div class="d-flex justify-content-between align-items-center mt-5 pt-3 border-top">
                    <a href="{{ route('pengajuan.index') }}" class="text-decoration-none text-muted fw-semibold">
                        <i class="bi bi-arrow-left me-1"></i> Batal & Kembali
                    </a>
                    <button type="submit" class="btn btn-main px-4">
                        <i class="bi bi-save-fill me-1"></i> Simpan Perubahan
                    </button>
                </div>

            </form>

        </div>

    </div>
</div>

{{-- Dynamic Field Toggling Mechanism --}}
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const selectElement = document.getElementById('jenis_surat');
        const sections = {
            'KTP': document.getElementById('form-ktp'),
            'KK': document.getElementById('form-kk'),
            'Domisili': document.getElementById('form-domisili'),
            'Usaha': document.getElementById('form-usaha'),
            'Lainnya': document.getElementById('form-lainnya')
        };

        function toggleSections(selectedValue) {
            // Hide all sections and remove 'required' attributes from inputs inside them
            Object.keys(sections).forEach(key => {
                const sec = sections[key];
                if (sec) {
                    sec.classList.add('d-none');
                    // Remove required from inner inputs
                    const inputs = sec.querySelectorAll('input, select, textarea');
                    inputs.forEach(input => {
                        input.removeAttribute('required');
                    });
                }
            });

            // Show selected section and add 'required' to its input fields
            const activeSection = sections[selectedValue];
            if (activeSection) {
                activeSection.classList.remove('d-none');
                
                // Add required to relevant fields
                const inputs = activeSection.querySelectorAll('input, select, textarea');
                inputs.forEach(input => {
                    input.setAttribute('required', 'required');
                });
            }
        }

        // Trigger on change
        selectElement.addEventListener('change', (e) => {
            toggleSections(e.target.value);
        });

        // Trigger on load for old/existing inputs
        if (selectElement.value) {
            toggleSections(selectElement.value);
        }
    });
</script>
@endsection
