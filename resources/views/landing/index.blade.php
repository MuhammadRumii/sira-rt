@extends('layouts.landing')

@section('content')

{{-- ================= HERO ================= --}}
<section class="hero">
    <div class="container">
        <div class="row align-items-center g-5">
            
            {{-- LEFT COLUMN: TEXT --}}
            <div class="col-lg-6 reveal reveal-left active text-center text-lg-start">
                <span class="badge mb-3 bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill fw-bold" style="font-size: 12.5px; letter-spacing: 0.05em;">
                    <i class="bi bi-shield-fill-check me-1"></i> PORTAL DIGITAL WARGA RT 26
                </span>

                <h1 class="hero-title fw-extrabold mb-3 text-dark-mode" style="font-size: calc(1.8rem + 2vw); line-height: 1.15; font-weight: 800;">
                    Selamat Datang di <br class="d-none d-lg-inline">
                    <span style="background: linear-gradient(135deg, var(--primary), var(--accent)); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">SIRA ONLINE</span>
                </h1>

                <p class="text-muted fs-5 mb-4 mt-3" style="font-weight: 450; line-height: 1.6;">
                    Sistem Informasi Administrasi RT 26 Online. Mengurus dokumen surat pengantar kependudukan warga kini lebih cepat, transparan, terverifikasi TTE digital, dan dapat diakses dari mana saja.
                </p>

                <div class="d-flex flex-column flex-sm-row justify-content-center justify-content-lg-start align-items-center gap-3">
                    <a href="{{ route('login') }}" class="btn btn-main px-4 py-3 d-inline-flex align-items-center gap-2">
                        Mulai Sekarang <i class="bi bi-arrow-right fs-5"></i>
                    </a>
                    <a href="#about" class="btn btn-link fw-bold text-dark text-decoration-none hover-underline">
                        Pelajari Selengkapnya
                    </a>
                </div>

                <div class="mt-4 pt-2 d-flex flex-wrap justify-content-center justify-content-lg-start gap-3 text-muted small" style="font-weight: 500;">
                    <span><i class="bi bi-check-circle-fill text-success me-1"></i> TTE Digital QR</span>
                    <span>•</span>
                    <span><i class="bi bi-check-circle-fill text-success me-1"></i> Keperluan Terstruktur</span>
                    <span>•</span>
                    <span><i class="bi bi-check-circle-fill text-success me-1"></i> Lampiran Riil</span>
                </div>
            </div>

            {{-- RIGHT COLUMN: FLOATING LOGO --}}
            <div class="col-lg-6 text-center position-relative reveal reveal-right active">
                <div class="glow"></div>
                <img src="{{ asset('images/logo.png') }}" class="hero-logo" alt="SIRA Logo RT 26" style="max-height: 380px;">
            </div>

        </div>
    </div>
</section>


{{-- ================= ABOUT ================= --}}
<section class="section" id="about" style="background: white; border-top: 1px solid var(--border-light); border-bottom: 1px solid var(--border-light);">
    <div class="container">
        <div class="row align-items-center g-5">

            {{-- LEFT COLUMN: TEXT --}}
            <div class="col-lg-6 reveal reveal-left">
                <span class="badge mb-3 bg-accent bg-opacity-10 text-accent px-3 py-2 rounded-pill fw-bold" style="font-size: 12px; letter-spacing: 0.05em;">
                    TENTANG APLIKASI
                </span>
                
                <h2 class="fw-bold mb-4 text-dark-mode" style="font-size: 34px; font-weight: 800;">
                    Mengapa <span style="background: linear-gradient(135deg, var(--primary), var(--accent)); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">SIRA</span> Dibuat?
                </h2>

                <p class="fs-6 text-muted mb-3.5" style="line-height: 1.7;">
                    Proses administrasi konvensional di tingkat Rukun Tetangga (RT) seringkali memakan waktu. Warga harus datang langsung membawa berkas fisik, pencatatan manual berisiko tercecer, dan warga kesulitan memantau status persetujuan surat mereka.
                </p>

                <p class="fs-6 text-muted mb-3.5" style="line-height: 1.7;">
                    <strong>SIRA</strong> hadir sebagai transformasi digital tingkat RT yang solid. Menyederhanakan alur kerja pengajuan surat pengantar secara <strong>Paperless</strong> (tanpa kertas) dengan sistem pengisian formulir pintar yang terstruktur, aman, dan mudah digunakan oleh seluruh warga.
                </p>

                <p class="fs-6 text-muted" style="line-height: 1.7;">
                    Dengan SIRA, warga dapat mengajukan surat kapan saja dari rumah, melacak status verifikasi RT secara real-time, serta langsung mengunduh hasil surat berformat PDF resmi yang telah dilengkapi tanda tangan elektronik.
                </p>
            </div>

            {{-- RIGHT COLUMN: VISUAL EMBLEM --}}
            <div class="col-lg-6 text-center reveal reveal-right">
                <div class="position-relative d-inline-block">
                    <div style="position: absolute; inset: 0; background: radial-gradient(circle, var(--primary-glow), transparent 70%); filter: blur(50px); z-index: -1;"></div>
                    <img src="{{ asset('images/logo.png') }}" class="img-fluid" style="width: 240px; filter: grayscale(10%) drop-shadow(0 20px 40px rgba(0,0,0,0.06));" alt="SIRA Emblem">
                </div>
            </div>

        </div>
    </div>
</section>


{{-- ================= FEATURES ================= --}}
<section class="section" id="features">
    <div class="container">

        <div class="text-center mb-5 pb-2">
            <span class="badge mb-3 bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill fw-bold" style="font-size: 12px; letter-spacing: 0.05em;">
                FITUR LAYANAN UTAMA
            </span>
            <h2 class="fw-bold text-dark-mode" style="font-size: 34px; font-weight: 800;">
                Fitur Unggulan SIRA RT 26
            </h2>
            <p class="text-muted mx-auto mt-2" style="max-width: 500px; font-size: 15px;">Didesain khusus untuk memberikan kepuasan administrasi tingkat tinggi.</p>
        </div>

        <div class="row g-4 justify-content-center">

            {{-- FEATURE 1: PENGAJUAN DINAMIS --}}
            <div class="col-md-4 reveal reveal-up delay-1">
                <div class="feature-card text-center">
                    <div class="icon-box">
                        <i class="bi bi-file-earmark-text-fill"></i>
                    </div>
                    <h5 class="fw-bold mb-3 text-dark-mode" style="font-size: 18px;">Formulir Dinamis</h5>
                    <p class="text-muted small mb-0" style="line-height: 1.6;">
                        Input field otomatis menyesuaikan dengan jenis surat (KTP, KK, SKU, Domisili) untuk menghasilkan data parameter yang valid dan rapi.
                    </p>
                </div>
            </div>

            {{-- FEATURE 2: TIMELINE TRACKING --}}
            <div class="col-md-4 reveal reveal-up delay-2">
                <div class="feature-card text-center">
                    <div class="icon-box">
                        <i class="bi bi-compass-fill"></i>
                    </div>
                    <h5 class="fw-bold mb-3 text-dark-mode" style="font-size: 18px;">Lacak Real-Time</h5>
                    <p class="text-muted small mb-0" style="line-height: 1.6;">
                        Pantau status pengajuan Anda melalui linimasa tracking interaktif lengkap dengan feedback catatan perbaikan langsung dari Ketua RT.
                    </p>
                </div>
            </div>

            {{-- FEATURE 3: TTE DIGITAL QR CODE --}}
            <div class="col-md-4 reveal reveal-up delay-3">
                <div class="feature-card text-center">
                    <div class="icon-box">
                        <i class="bi bi-qr-code-scan"></i>
                    </div>
                    <h5 class="fw-bold mb-3 text-dark-mode" style="font-size: 18px;">TTE QR Verification</h5>
                    <p class="text-muted small mb-0" style="line-height: 1.6;">
                        Surat disahkan dengan tanda tangan elektronik bermertifikat. Dilengkapi QR Code dinamis untuk scan verifikasi keabsahan secara instan.
                    </p>
                </div>
            </div>

        </div>
    </div>
</section>


{{-- ================= CTA ================= --}}
<section class="section text-center position-relative overflow-hidden" style="background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 100%); color: white; border-top: 1px solid rgba(255,255,255,0.03);">
    <div class="glow" style="background: radial-gradient(circle, var(--primary), transparent 60%); opacity: 0.15; top: 0; left: 50%;"></div>
    
    <div class="container position-relative" style="z-index: 2;">
        <span class="badge mb-3 bg-white bg-opacity-10 text-white px-3 py-2 rounded-pill fw-bold" style="font-size: 11px; letter-spacing: 0.05em;">
            MEMULAI LAYANAN
        </span>
        <h2 class="fw-bold mb-3 text-white" style="font-size: 38px; font-weight: 800;">
            Siap Menggunakan SIRA RT 26?
        </h2>
        <p class="text-muted fs-6 mb-5 mx-auto" style="max-width: 500px; color: #94a3b8 !important;">
            Mari wujudkan sistem layanan masyarakat tingkat RT yang modern, cepat, transparan, dan teratur bersama SIRA.
        </p>
        <a href="{{ route('login') }}" class="btn btn-main px-4 py-3 btn-lg d-inline-flex align-items-center gap-2">
            Masuk Portal Warga <i class="bi bi-box-arrow-in-right fs-5"></i>
        </a>
    </div>
</section>


{{-- ================= FOOTER ================= --}}
<footer class="footer-landing text-center">
    <div class="container">
        <img src="{{ asset('images/logo.png') }}" alt="SIRA Logo" height="38" class="mb-3" style="filter: drop-shadow(0 2px 4px rgba(0,0,0,0.1));">
        <p class="mb-2 fw-semibold text-white" style="font-family: 'Plus Jakarta Sans', sans-serif;">Sistem Informasi Administrasi RT 26 Online</p>
        <small class="d-block mt-3" style="color: #64748b; font-size: 12px; font-weight: 500;">
            © {{ date('Y') }} SIRA. Dikelola secara mandiri oleh Pengurus Rukun Tetangga (RT) 26. All rights reserved.
        </small>
    </div>
</footer>

@endsection
