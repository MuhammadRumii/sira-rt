@extends('layouts.landing')

@section('content')

{{-- ================= HERO ================= --}}
{{-- ================= HERO ================= --}}
<section class="hero position-relative">
    <div class="container">
        <div class="row align-items-center">
            
            {{-- LEFT --}}
            <div class="col-md-6 reveal reveal-left">
                <span class="badge mb-3" style="background:#21bf9d;">
                    Sistem Digital RT
                </span>

                <h1 class="hero-title fw-bold mb-3">
                    Selamat Datang di <br>
                    <span style="color:var(--primary)">SIRA</span>
                </h1>

                <p class="text-muted fs-5 mb-4">
                    Sistem Informasi Administrasi RT Online yang membantu warga
                    mengurus surat secara cepat, rapi, dan transparan.
                </p>

                <a href="{{ route('login') }}" class="btn btn-main me-3">
                    Mulai Sekarang
                </a>

                <span class="text-muted small">
                    Tanpa ribet • Aman • Digital
                </span>
            </div>

            {{-- RIGHT --}}
            <div class="col-md-6 text-center position-relative reveal reveal-right">
                <div class="glow"></div>
                <img src="{{ asset('images/logo.png') }}"
                     class="hero-logo"
                     alt="SIRA">
            </div>

        </div>
    </div>
</section>


{{-- ================= ABOUT ================= --}}
<section class="section reveal" id="about">
    <div class="container">
        <div class="row align-items-center">

            {{-- TEXT --}}
            <div class="col-md-6 reveal-left">
                <h2 class="fw-bold mb-4">
                    Mengapa <span style="color:var(--primary)">SIRA</span> Dibuat?
                </h2>

                <p class="fs-5 text-muted mb-3">
                    Proses administrasi di tingkat RT sering kali masih dilakukan secara manual:
                    warga harus datang langsung, data tercecer, dan status surat sulit dipantau.
                </p>

                <p class="fs-5 text-muted mb-3">
                    <strong>SIRA</strong> hadir sebagai solusi digital untuk menjawab
                    permasalahan tersebut dengan sistem yang sederhana,
                    terstruktur, dan mudah digunakan oleh semua kalangan.
                </p>

                <p class="fs-5 text-muted">
                    Melalui SIRA, warga dapat mengajukan surat kapan saja,
                    memantau proses secara transparan,
                    dan menerima dokumen resmi dalam bentuk digital.
                </p>
            </div>

            {{-- VISUAL --}}
            <div class="col-md-6 text-center reveal-right">
                <div class="position-relative">
                    <div class="glow"></div>
                    <img src="{{ asset('images/logo.png') }}"
                         style="width:260px; opacity:.9;">
                </div>
            </div>

        </div>
    </div>
</section>


{{-- ================= FEATURES ================= --}}
<section class="section" id="features">
    <div class="container">

        <h2 class="fw-bold text-center mb-5 reveal reveal-up">
            Fitur Utama SIRA
        </h2>

        <div class="row g-4">

            <div class="col-md-4 reveal reveal-up delay-1">
                <div class="feature-card text-center">
                    <div class="icon">📄</div>
                    <h5>Pengajuan Surat</h5>
                    <p class="text-muted">
                        Ajukan surat secara online tanpa harus datang ke rumah RT.
                    </p>
                </div>
            </div>

            <div class="col-md-4 reveal reveal-up delay-2">
                <div class="feature-card text-center">
                    <div class="icon">📊</div>
                    <h5>Tracking Status</h5>
                    <p class="text-muted">
                        Pantau proses surat Anda secara real-time.
                    </p>
                </div>
            </div>

            <div class="col-md-4 reveal reveal-up delay-3">
                <div class="feature-card text-center">
                    <div class="icon">⬇️</div>
                    <h5>Unduh Surat</h5>
                    <p class="text-muted">
                        Surat selesai dapat langsung diunduh dalam bentuk PDF.
                    </p>
                </div>
            </div>

        </div>
    </div>
</section>


{{-- ================= CTA ================= --}}
<section class="section text-center">
    <div class="container">
        <h2 class="fw-bold mb-3">
            Siap Menggunakan SIRA?
        </h2>
        <p class="text-muted fs-5 mb-4">
            Mari wujudkan pelayanan RT yang modern dan efisien.
        </p>
        <a href="{{ route('login') }}" class="btn btn-main">
            Masuk ke Sistem
        </a>
    </div>
</section>

{{-- ================= FOOTER ================= --}}
<footer class="footer py-4 text-center">
    <small>
        © {{ date('Y') }} SIRA — Sistem Informasi Administrasi RT Online
    </small>
</footer>

@endsection
