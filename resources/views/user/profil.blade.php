@extends('layouts.app')

@section('title', 'Profil Warga - SIRA')

@section('content')

<div class="row g-4 align-items-stretch justify-content-center">
    
    {{-- LEFT: HOLOGRAPHIC DIGITAL CITIZEN CARD (FULL-SIZED) --}}
    <div class="col-lg-5">
        <div class="warga-card h-100 d-flex flex-column justify-content-between p-4" style="min-height: 380px;">
            <div>
                {{-- Card Header --}}
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <span class="text-white-50 d-block font-monospace" style="font-size: 10px; letter-spacing: 0.15em;">KARTU IDENTITAS VIRTUAL</span>
                        <h5 class="fw-bold mb-0 text-white" style="letter-spacing: 0.02em;">WARGA DIGITAL RT 26</h5>
                    </div>
                    <span class="warga-card-badge px-3 py-1 font-monospace" style="font-size: 11px;">VERIFIED</span>
                </div>

                {{-- Card Body --}}
                <div class="mb-4">
                    <small class="text-white-50 d-block font-monospace" style="font-size: 10px; letter-spacing: 0.05em; margin-bottom: 2px;">NAMA LENGKAP WARGA</small>
                    <h5 class="fw-bold text-white mb-0" style="letter-spacing: 0.03em;">{{ strtoupper($user->name) }}</h5>
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-7">
                        <small class="text-white-50 d-block font-monospace" style="font-size: 9px; letter-spacing: 0.05em; margin-bottom: 2px;">NOMOR INDUK KEPENDUDUKAN</small>
                        <p class="fw-bold text-white font-monospace mb-0" style="font-size: 14px; letter-spacing: 0.05em;">{{ $user->nik }}</p>
                    </div>
                    <div class="col-5 text-end">
                        <small class="text-white-50 d-block font-monospace" style="font-size: 9px; letter-spacing: 0.05em; margin-bottom: 2px;">NO. TELEPON</small>
                        <p class="fw-bold text-white font-monospace mb-0" style="font-size: 13px;">{{ $user->phone ?? '-' }}</p>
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
                    <span class="text-dark font-monospace fw-bold mt-1" style="font-size: 11px; letter-spacing: 0.25em;">*{{ $user->nik }}*</span>
                </div>
            </div>
        </div>
    </div>

    {{-- RIGHT: PROFILE FORM --}}
    <div class="col-lg-7">
        <div class="card-modern p-4 h-100 d-flex flex-column justify-content-between">
            <div>
                <h4 class="fw-bold mb-2 text-dark-mode">Pengaturan Akun</h4>
                <p class="text-muted small border-bottom pb-3 mb-4">Kelola nama profil Anda, alamat email aktif, dan setel kata sandi baru secara aman.</p>

                <form method="POST" action="{{ route('profil.update') }}">
                    @csrf

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Nama Lengkap</label>
                            <input type="text" name="name"
                                   class="form-control"
                                   value="{{ old('name', $user->name) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Alamat Email</label>
                            <input type="email" name="email"
                                   class="form-control"
                                   value="{{ old('email', $user->email) }}" required>
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Nomor Induk Kependudukan (NIK)</label>
                            <input type="text" class="form-control bg-light text-muted" value="{{ $user->nik }}" readonly style="cursor: not-allowed;">
                            <small class="text-muted" style="font-size: 11px;"><i class="bi bi-info-circle me-1"></i>NIK dikunci demi integritas data warga.</small>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Nomor Handphone (WA)</label>
                            <input type="text" class="form-control bg-light text-muted" value="{{ $user->phone ?? 'Belum Diisi' }}" readonly style="cursor: not-allowed;">
                            <small class="text-muted" style="font-size: 11px;"><i class="bi bi-info-circle me-1"></i>Hubungi RT jika ingin mengubah No. HP.</small>
                        </div>
                    </div>

                    <hr class="my-4" style="border-color: var(--border-light);">

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label">Password Baru (Opsional)</label>
                            <input type="password" name="password" class="form-control" placeholder="Kosongkan jika tidak diubah">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Konfirmasi Password Baru</label>
                            <input type="password" name="password_confirmation" class="form-control" placeholder="Tulis ulang password baru">
                        </div>
                    </div>

                    <button class="btn btn-main w-100 mt-2">
                        <i class="bi bi-save2-fill me-1"></i> Simpan Konfigurasi Profil
                    </button>
                </form>
            </div>
        </div>
    </div>

</div>

@endsection
