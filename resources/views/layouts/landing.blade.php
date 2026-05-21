<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'SIRA — Sistem Informasi Administrasi RT 26 Online')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Bootstrap & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <style>
        :root {
            --primary: #4f46e5;
            --primary-glow: rgba(79, 70, 229, 0.15);
            --accent: #14b8a6;
            --accent-glow: rgba(20, 184, 166, 0.15);
            --bg-light: #f8fafc;
            --text-dark: #0f172a;
            --text-muted: #64748b;
            --border-light: rgba(226, 232, 240, 0.8);
            --card-light: rgba(255, 255, 255, 0.85);
            --shadow-premium: 0 20px 40px -15px rgba(15, 23, 42, 0.05);
        }

        body {
            font-family: 'Inter', sans-serif;
            background: 
                radial-gradient(circle at 80% 10%, var(--primary-glow), transparent 45%),
                radial-gradient(circle at 10% 90%, var(--accent-glow), transparent 45%),
                var(--bg-light);
            color: var(--text-dark);
            overflow-x: hidden;
        }

        h1, h2, h3, h4, h5, h6 {
            font-family: 'Plus Jakarta Sans', sans-serif;
            letter-spacing: -0.02em;
        }

        /* ===== HERO SECTION ===== */
        .hero {
            min-height: 100vh;
            display: flex;
            align-items: center;
            position: relative;
            overflow: hidden;
            padding-top: 100px;
        }

        /* Grid Pattern Overlay */
        .hero::before {
            content: "";
            position: absolute;
            inset: 0;
            background-image:
                linear-gradient(rgba(79, 70, 229, 0.03) 1px, transparent 1px),
                linear-gradient(90deg, rgba(79, 70, 229, 0.03) 1px, transparent 1px);
            background-size: 50px 50px;
            z-index: 0;
            pointer-events: none;
        }

        .hero > .container {
            position: relative;
            z-index: 2;
        }

        /* Hero Glow */
        .glow {
            position: absolute;
            width: 400px;
            height: 400px;
            background: radial-gradient(circle, var(--accent-glow), transparent 70%);
            filter: blur(80px);
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            z-index: -1;
            opacity: 0.8;
        }

        /* Hero Logo Float */
        .hero-logo {
            width: 280px;
            max-width: 100%;
            animation: float 6s ease-in-out infinite;
            filter: drop-shadow(0 20px 30px rgba(79, 70, 229, 0.15));
        }

        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-15px); }
        }

        /* ===== GLASS NAVBAR ===== */
        .navbar-landing {
            background: rgba(248, 250, 252, 0.7);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border-bottom: 1px solid var(--border-light);
            transition: all 0.4s ease;
            z-index: 999;
        }

        .navbar-landing.scrolled {
            background: rgba(255, 255, 255, 0.95);
            box-shadow: 0 10px 30px -10px rgba(15, 23, 42, 0.08);
            border-bottom-color: transparent;
        }

        .navbar-landing .navbar-brand {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 800;
            background: linear-gradient(135deg, var(--primary), var(--accent));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            font-size: 22px;
            letter-spacing: -0.5px;
        }

        .navbar-landing .nav-link {
            color: var(--text-dark) !important;
            font-weight: 600;
            font-size: 14.5px;
            transition: all 0.2s ease;
            position: relative;
        }

        .navbar-landing .nav-link:hover {
            color: var(--primary) !important;
        }

        .navbar-landing .nav-link::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            width: 0;
            height: 2px;
            background: var(--primary);
            transition: all 0.3s ease;
            transform: translateX(-50%);
        }

        .navbar-landing .nav-link:hover::after {
            width: 70%;
        }

        /* ===== BUTTONS ===== */
        .btn-main {
            background: linear-gradient(135deg, var(--primary) 0%, #312e81 100%);
            padding: 12px 30px;
            border-radius: 30px;
            color: white !important;
            font-weight: 700;
            border: none;
            box-shadow: 0 10px 20px -5px rgba(79, 70, 229, 0.3);
            transition: all 0.3s ease;
            font-size: 15px;
        }

        .btn-main:hover {
            transform: translateY(-2px);
            box-shadow: 0 15px 25px -5px rgba(79, 70, 229, 0.4);
            filter: brightness(1.1);
        }

        .btn-outline-custom {
            border: 2px solid var(--primary);
            color: var(--primary) !important;
            padding: 10px 28px;
            border-radius: 30px;
            font-weight: 700;
            transition: all 0.3s ease;
            font-size: 15px;
            background: transparent;
        }

        .btn-outline-custom:hover {
            background: var(--primary);
            color: white !important;
            transform: translateY(-2px);
            box-shadow: 0 10px 20px -5px rgba(79, 70, 229, 0.2);
        }

        /* ===== REVEAL SYSTEM ===== */
        .reveal {
            opacity: 0;
            transform: translateY(30px);
            transition: all 0.8s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .reveal.active {
            opacity: 1;
            transform: translateY(0);
        }

        .reveal-left { transform: translateX(-50px); }
        .reveal-right { transform: translateX(50px); }
        .reveal.active.reveal-left,
        .reveal.active.reveal-right { transform: translateX(0); }

        .delay-1 { transition-delay: 0.1s; }
        .delay-2 { transition-delay: 0.2s; }
        .delay-3 { transition-delay: 0.3s; }

        /* ===== SECTIONS ===== */
        .section {
            padding: 120px 0;
            position: relative;
        }

        /* ===== FEATURE CARDS ===== */
        .feature-card {
            border: 1px solid var(--border-light);
            border-radius: 24px;
            padding: 36px 28px;
            background: var(--card-light);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            box-shadow: var(--shadow-premium);
            transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
            position: relative;
            overflow: hidden;
            height: 100%;
        }

        .feature-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 4px;
            height: 100%;
            background: linear-gradient(to bottom, var(--primary), var(--accent));
            opacity: 0;
            transition: all 0.3s ease;
        }

        .feature-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 30px 60px -20px rgba(15, 23, 42, 0.12);
            border-color: rgba(79, 70, 229, 0.15);
        }

        .feature-card:hover::before {
            opacity: 1;
        }

        .feature-card .icon-box {
            width: 60px;
            height: 60px;
            border-radius: 16px;
            background: var(--primary-glow);
            color: var(--primary);
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 24px auto;
            font-size: 26px;
            transition: all 0.3s ease;
        }

        .feature-card:hover .icon-box {
            background: var(--primary);
            color: white;
            transform: scale(1.1);
        }

        /* ===== FOOTER ===== */
        .footer-landing {
            background: #090d16;
            color: #94a3b8;
            border-top: 1px solid rgba(255, 255, 255, 0.05);
            padding: 40px 0;
        }
    </style>
</head>
<body>

    <!-- Transparent Navbar -->
    <nav class="navbar navbar-expand-lg fixed-top navbar-landing px-4">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="#">
                <img src="{{ asset('images/logo.png') }}" height="36" class="me-2" alt="Logo">
                <span>SIRA</span>
            </a>
            
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarLandingContent">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse justify-content-end" id="navbarLandingContent">
                <ul class="navbar-nav gap-2 gap-lg-4 align-items-center mt-3 mt-lg-0">
                    <li class="nav-item"><a href="#about" class="nav-link">Tentang</a></li>
                    <li class="nav-item"><a href="#features" class="nav-link">Fitur</a></li>
                    <li class="nav-item">
                        <a href="{{ route('login') }}" class="btn-outline-custom d-inline-flex align-items-center px-4 py-2" style="font-size: 13.5px; border-radius: 20px;">
                            <i class="bi bi-box-arrow-in-right me-1.5"></i> Portal Warga
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    @yield('content')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const reveals = document.querySelectorAll('.reveal');

        function revealOnScroll() {
            const windowHeight = window.innerHeight;
            reveals.forEach(el => {
                const top = el.getBoundingClientRect().top;
                if (top < windowHeight - 80) {
                    el.classList.add('active');
                }
            });
        }

        window.addEventListener('scroll', revealOnScroll);
        window.addEventListener('load', revealOnScroll);

        // Navbar scrolled state
        window.addEventListener('scroll', () => {
            const nav = document.querySelector('.navbar-landing');
            if (window.scrollY > 20) {
                nav.classList.add('scrolled');
            } else {
                nav.classList.remove('scrolled');
            }
        });
    </script>
</body>
</html>
