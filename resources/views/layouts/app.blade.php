<!doctype html>
<html lang="id" data-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title', 'Dashboard - SIRA')</title>

    <!-- Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">


<style>
    :root{
        --primary: #04387d;
        --accent: #21bf9d;
        --muted: #ccc1be;
        --dark-bg:#0e1726;
        --dark-card:#1a2332;
        --dark-text:#d1d5db;
    }

    /* ============= BACKGROUND UTAMA + LOGO WATERMARK ============= */
    body {
        background: 
            linear-gradient(135deg, #f5f8ff, #eef4ff);
        background-attachment: fixed;
        position: relative;
        overflow-x: hidden;
    }

    /* WATERMARK LOGO BESAR */
    body::before {
        content: "";
        position: fixed;
        top: 48%;
        left: 50%;
        width: 600px;          /* ✔ DIBESARKAN */
        height: 600px;         /* ✔ DIBESARKAN */
        transform: translate(-50%, -50%);
        background-image: url('/images/logo.png');
        background-size: contain;
        background-repeat: no-repeat;
        opacity: 0.09;         /* ✔ soft premium */
        filter: grayscale(100%);
        pointer-events: none;
        z-index: -1;
    }

    /* ============= DARK MODE FIX (hilangkan watermark agar tidak mengganggu) ============= */
    [data-theme="dark"] body::before {
        opacity: 0; /* ✔ watermark dimatikan */
    }

    [data-theme="dark"] body{
        background: var(--dark-bg);
        color: var(--dark-text);
    }

    [data-theme="dark"] .card,
    [data-theme="dark"] .welcome-box,
    [data-theme="dark"] .feature-card{
        background: var(--dark-card);
        color: var(--dark-text);
    }

    .navbar-custom{
        background: var(--primary);
    }

    .navbar-brand img{
        height: 36px;
    }

    .avatar{
        height: 36px;
        width: 36px;
        border-radius: 50%;
        object-fit: cover;
        border:2px solid white;
    }

    .btn-toggle{
        cursor:pointer;
        font-size:16px;
        color:white;
        padding:4px 14px;
        border-radius:30px;
        background: rgba(255,255,255,0.18);
        transition:0.2s;
    }

    .btn-toggle:hover{
        background: rgba(255,255,255,0.32);
    }

    .welcome-box{
        margin-top: 20px;
        padding: 20px;
        background:white;
        border-radius: 12px;
        box-shadow: 0 6px 20px rgba(4,56,125,0.05);
    }

    .about-box{
        background:white;
        border-radius:12px;
        box-shadow:0 4px 14px rgba(4,56,125,0.08);
        padding:20px;
        border-left:6px solid var(--accent);
    }

    [data-theme="dark"] .about-box{
        background:var(--dark-card);
        color:var(--dark-text);
        border-left:6px solid var(--accent);
    }

    /* PREMIUM CARD */
    .feature-card, .stat-card{
        border: none;
        border-radius: 14px;
        box-shadow: 0 4px 12px rgba(4,56,125,0.06);
        padding: 22px;
        background:white;
        transition: 0.3s ease;
    }

    .feature-card:hover, .stat-card:hover{
        transform: translateY(-6px);
        box-shadow: 0 12px 26px rgba(33,191,157,0.25);
    }

    .feature-icon{
        font-size: 36px;
        margin-bottom: 12px;
        color: var(--accent);
    }

    .feature-card a {
        text-decoration: none;
        color: inherit;
        display: block;
        height: 100%;
    }

    .feature-card a:hover {
        text-decoration: none;
    }

    .footer{
        background:#0e1726;
        color:#cbd5e1;
    }
</style>

</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark navbar-custom px-4">
    <a class="navbar-brand flex align-items-center" href="#">
        <img src="{{ asset('images/logo.png') }}" alt="">
    </a>

    <div class="collapse navbar-collapse justify-content-center">
        <ul class="navbar-nav gap-4">
            <li class="nav-item">
                <a href="{{ route('user.dashboard') }}" class="nav-link">Dashboard</a>
            </li>

            <li class="nav-item">
                <a href="{{ route('pengajuan.index') }}" class="nav-link">
                    Pengajuan Surat
                </a>
            </li>

            <li class="nav-item">
                <a href="{{ route('surat.tracking') }}" class="nav-link">Status Surat</a>
            </li>

            {{-- (Opsional) bisa dihapus karena sudah ada dropdown --}}
            <li class="nav-item">
                <a href="{{ route('profil.index') }}" class="nav-link">Profil</a>
            </li>
        </ul>
    </div>

    <!-- Right: Dark mode + Profile Dropdown -->
    <div class="d-flex align-items-center gap-3">

        <span class="btn-toggle" onclick="toggleTheme()">☾</span>

        <div class="dropdown">
            <a href="#" class="d-flex align-items-center text-decoration-none dropdown-toggle"
               data-bs-toggle="dropdown" aria-expanded="false">
                <img src="{{ asset('images/avatar.png') }}" class="avatar" alt="">
            </a>

            <ul class="dropdown-menu dropdown-menu-end shadow">
                <li class="px-3 py-2">
                    <strong>{{ Auth::user()->name }}</strong><br>
                    <small class="text-muted">{{ Auth::user()->email }}</small>
                </li>

                <li><hr class="dropdown-divider"></li>

                <li>
                    <a class="dropdown-item" href="{{ route('profil.index') }}">
                        👤 Profil Saya
                    </a>
                </li>

                <li>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="dropdown-item text-danger">
                            🚪 Logout
                        </button>
                    </form>
                </li>
            </ul>
        </div>

    </div>
</nav>


<main class="container py-4">
    @yield('content')
</main>


{{-- ================= FOOTER ================= --}}
<footer class="footer py-4 text-center">
    <small>
        © {{ date('Y') }} SIRA — Sistem Informasi Administrasi RT Online
    </small>
</footer>

<script>
function toggleTheme(){
    let html = document.documentElement;
    html.dataset.theme = (html.dataset.theme === "light") ? "dark" : "light";
}
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>


</body>
</html>
