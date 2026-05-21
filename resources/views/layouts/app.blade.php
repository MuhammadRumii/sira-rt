<!doctype html>
<html lang="id" data-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'SIRA — Administrasi RT Online')</title>

    <!-- Font -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <!-- Premium Custom Stylesheet -->
    <link rel="stylesheet" href="{{ asset('css/premium-sira.css') }}">

    <script>
        // Apply theme before page rendering to prevent screen flashing
        (function() {
            const savedTheme = localStorage.getItem('sira-theme') || 'light';
            document.documentElement.dataset.theme = savedTheme;
        })();
    </script>
</head>

<body>

    <!-- Animated Blob Backgrounds -->
    <div class="bg-blobs-container">
        <div class="blob blob-1"></div>
        <div class="blob blob-2"></div>
    </div>

    <!-- Floating Toaster Container -->
    <div class="toast-container-sira" id="toast-container"></div>

    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg navbar-custom sticky-top px-4">
        <div class="container-fluid">
            <a class="navbar-brand d-flex align-items-center" href="{{ route('user.dashboard') }}">
                <img src="{{ asset('images/logo.png') }}" alt="Logo" style="height: 38px; width: auto;" class="me-2">
                <span style="background: linear-gradient(135deg, var(--primary), var(--accent)); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">SIRA</span>
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent" aria-controls="navbarContent" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarContent">
                <ul class="navbar-nav mx-auto mb-2 mb-lg-0 gap-1 gap-lg-3">
                    <li class="nav-item">
                        <a href="{{ route('user.dashboard') }}" class="nav-link {{ Route::is('user.dashboard') ? 'active' : '' }}">
                            <i class="bi bi-grid-1x2-fill me-1"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('pengajuan.index') }}" class="nav-link {{ Route::is('pengajuan.*') || Route::is('surat.pengajuan') || Route::is('surat.show') || Route::is('surat.edit') ? 'active' : '' }}">
                            <i class="bi bi-file-earmark-text-fill me-1"></i> Pengajuan Surat
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('surat.tracking') }}" class="nav-link {{ Route::is('surat.tracking') ? 'active' : '' }}">
                            <i class="bi bi-compass-fill me-1"></i> Status Surat
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('profil.index') }}" class="nav-link {{ Route::is('profil.index') ? 'active' : '' }}">
                            <i class="bi bi-person-badge-fill me-1"></i> Profil
                        </a>
                    </li>
                </ul>

                <!-- Right Action Bar -->
                <div class="d-flex align-items-center gap-3">
                    <!-- Elegant Theme Toggle Button -->
                    <span class="btn-toggle d-flex align-items-center justify-content-center" onclick="toggleTheme()" id="theme-toggle" style="width: 40px; height: 40px; border-radius: 50%; background: var(--primary-glow); color: var(--primary); cursor: pointer; transition: var(--transition-fast);">
                        <i class="bi bi-moon-fill" id="theme-toggle-icon" style="font-size: 16px;"></i>
                    </span>

                    <!-- Citizen Profile Dropdown -->
                    <div class="dropdown">
                        <a href="#" class="d-flex align-items-center text-decoration-none dropdown-toggle gap-2" data-bs-toggle="dropdown" aria-expanded="false">
                            <img src="{{ asset('images/avatar.png') }}" class="avatar" style="width: 36px; height: 36px; border-radius: 50%; border: 2px solid var(--primary); object-fit: cover;" alt="Avatar">
                            <span class="d-none d-md-inline fw-semibold text-dark-mode" style="font-size: 14px; color: var(--text-light-main);">{{ Auth::user()->name }}</span>
                        </a>

                        <ul class="dropdown-menu dropdown-menu-end shadow border-0 rounded-4 p-2 mt-2" style="background: var(--card-light);">
                            <li class="px-3 py-2">
                                <p class="mb-0 fw-bold" style="color: var(--text-light-main); font-size: 14px;">{{ Auth::user()->name }}</p>
                                <small class="text-muted" style="font-size: 12px;">{{ Auth::user()->email ?? Auth::user()->nik }}</small>
                            </li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <a class="dropdown-item rounded-3 d-flex align-items-center gap-2" href="{{ route('profil.index') }}">
                                    <i class="bi bi-person text-primary"></i> <span>Profil Saya</span>
                                </a>
                            </li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item rounded-3 d-flex align-items-center gap-2 text-danger">
                                        <i class="bi bi-box-arrow-right"></i> <span>Keluar</span>
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <!-- CONTENT -->
    <main class="container py-5" style="position: relative; z-index: 1;">
        @yield('content')
    </main>

    <!-- FOOTER -->
    <footer class="footer py-4 text-center mt-auto" style="background: transparent; border-top: 1px solid var(--border-light); z-index: 1; position: relative;">
        <div class="container">
            <small class="text-muted">
                © {{ date('Y') }} SIRA — Sistem Informasi Administrasi RT 26 Online. All rights reserved.
            </small>
        </div>
    </footer>

    <!-- Bootstrap Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Premium Toast Engine -->
    <script>
        function showToast(message, type = 'success') {
            const container = document.getElementById('toast-container');
            if (!container) return;
            
            const toast = document.createElement('div');
            toast.className = `sira-toast toast-${type}`;
            
            let icon = 'bi-info-circle-fill';
            if (type === 'success') icon = 'bi-check-circle-fill';
            else if (type === 'error') icon = 'bi-x-circle-fill';
            else if (type === 'warning') icon = 'bi-exclamation-triangle-fill';
            
            toast.innerHTML = `
                <div style="font-size: 22px;" class="text-${type === 'success' ? 'success' : (type === 'error' ? 'danger' : 'warning')}">
                    <i class="bi ${icon}"></i>
                </div>
                <div style="flex-grow: 1;">
                    <p style="margin: 0; font-size: 11px; font-weight: 700; color: var(--text-light-muted); text-transform: uppercase; letter-spacing: 0.05em;">Pemberitahuan</p>
                    <p style="margin: 0; font-size: 13.5px; font-weight: 600; color: var(--text-light-main);">${message}</p>
                </div>
                <button onclick="this.parentElement.remove()" style="background: none; border: none; font-size: 16px; color: var(--text-light-muted); cursor: pointer; padding: 0 4px;">&times;</button>
            `;
            
            container.appendChild(toast);
            
            // Auto remove toast
            setTimeout(() => {
                toast.classList.add('hide');
                setTimeout(() => toast.remove(), 400);
            }, 4000);
        }

        // Theme switching mechanism
        function toggleTheme() {
            let html = document.documentElement;
            let currentTheme = html.dataset.theme || 'light';
            let newTheme = (currentTheme === 'light') ? 'dark' : 'light';
            
            html.dataset.theme = newTheme;
            localStorage.setItem('sira-theme', newTheme);
            
            updateThemeIcon(newTheme);
            showToast(`Tema berhasil diubah ke mode ${newTheme === 'light' ? 'terang' : 'gelap'}!`, 'success');
        }

        function updateThemeIcon(theme) {
            const icon = document.getElementById('theme-toggle-icon');
            if (icon) {
                if (theme === 'light') {
                    icon.className = 'bi bi-moon-fill';
                } else {
                    icon.className = 'bi bi-sun-fill';
                }
            }
        }

        document.addEventListener('DOMContentLoaded', () => {
            const currentTheme = document.documentElement.dataset.theme || 'light';
            updateThemeIcon(currentTheme);

            // Dynamic nav scroll effect
            window.addEventListener('scroll', () => {
                const nav = document.querySelector('.navbar-custom');
                if (window.scrollY > 10) {
                    nav.classList.add('scrolled');
                } else {
                    nav.classList.remove('scrolled');
                }
            });
        });
    </script>

    <!-- Session Toasts trigger -->
    @if(session('success'))
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                showToast("{{ session('success') }}", 'success');
            });
        </script>
    @endif
    @if(session('error'))
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                showToast("{{ session('error') }}", 'error');
            });
        </script>
    @endif

</body>
</html>
