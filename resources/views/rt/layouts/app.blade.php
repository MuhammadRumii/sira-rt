<!DOCTYPE html>
<html lang="id" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Panel Admin RT 26 — SIRA')</title>

    <!-- Google Fonts -->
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

    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: var(--bg-light) !important;
            min-height: 100vh;
            display: flex;
            position: relative;
            overflow-x: hidden;
        }

        /* ===== SIDEBAR ===== */
        .sidebar-rt {
            width: 270px;
            background: linear-gradient(180deg, #090d16 0%, #131b2e 100%);
            color: #fff;
            position: fixed;
            top: 0;
            bottom: 0;
            left: 0;
            z-index: 100;
            display: flex;
            flex-direction: column;
            border-right: 1px solid rgba(255, 255, 255, 0.05);
            box-shadow: 10px 0 30px -15px rgba(0, 0, 0, 0.3);
            transition: var(--transition-smooth);
        }

        .sidebar-brand {
            padding: 24px;
            display: flex;
            align-items: center;
            gap: 12px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        }

        .sidebar-brand span {
            background: linear-gradient(135deg, #6366f1, #14b8a6);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 800;
            font-size: 20px;
            letter-spacing: -0.5px;
        }

        .sidebar-menu {
            padding: 24px 16px;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 16px;
            color: #94a3b8;
            text-decoration: none;
            border-radius: 12px;
            font-weight: 600;
            font-size: 14.5px;
            transition: var(--transition-fast);
        }

        .sidebar-link i {
            font-size: 18px;
            transition: var(--transition-fast);
        }

        .sidebar-link:hover {
            color: #fff;
            background: rgba(255, 255, 255, 0.04);
            transform: translateX(4px);
        }

        .sidebar-link.active {
            color: #fff;
            background: linear-gradient(135deg, var(--primary) 0%, #312e81 100%);
            box-shadow: 0 8px 20px -6px rgba(79, 70, 229, 0.4);
        }

        .sidebar-link.active i {
            color: var(--accent);
        }

        .sidebar-profile {
            padding: 20px;
            border-top: 1px solid rgba(255, 255, 255, 0.05);
            background: rgba(0, 0, 0, 0.15);
        }

        .sidebar-profile img {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            border: 2px solid var(--primary);
            object-fit: cover;
        }

        /* ===== MAIN CONTENT ===== */
        .content-rt {
            margin-left: 270px;
            flex-grow: 1;
            padding: 40px;
            min-height: 100vh;
            z-index: 10;
            position: relative;
        }

        @media (max-width: 991px) {
            .sidebar-rt {
                transform: translateX(-100%);
            }
            .sidebar-rt.open {
                transform: translateX(0);
            }
            .content-rt {
                margin-left: 0;
                padding: 24px;
            }
            .sidebar-toggle-btn {
                display: flex !important;
            }
        }

        .sidebar-toggle-btn {
            display: none;
            position: fixed;
            bottom: 20px;
            right: 20px;
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: var(--primary);
            color: white;
            align-items: center;
            justify-content: center;
            box-shadow: 0 10px 25px rgba(79, 70, 229, 0.3);
            border: none;
            z-index: 999;
            cursor: pointer;
        }
    </style>
</head>
<body>

    <!-- Animated Blob Backgrounds -->
    <div class="bg-blobs-container">
        <div class="blob blob-1"></div>
        <div class="blob blob-2"></div>
    </div>

    <!-- Floating Toaster Container -->
    <div class="toast-container-sira" id="toast-container"></div>

    <!-- SIDEBAR -->
    <div class="sidebar-rt" id="sidebar-rt">
        <div class="sidebar-brand">
            <img src="{{ asset('images/logo.png') }}" alt="Logo" style="height: 34px; width: auto;">
            <span>SIRA ADMIN</span>
        </div>

        <div class="sidebar-menu">
            <a href="{{ route('rt.dashboard') }}" class="sidebar-link {{ Route::is('rt.dashboard') ? 'active' : '' }}">
                <i class="bi bi-grid-1x2-fill"></i>
                <span>Dashboard</span>
            </a>
            
            <a href="{{ route('rt.warga') }}" class="sidebar-link {{ Route::is('rt.warga') ? 'active' : '' }}">
                <i class="bi bi-people-fill"></i>
                <span>Daftar Warga</span>
            </a>
            
            <a href="{{ route('rt.surat') }}" class="sidebar-link {{ Route::is('rt.surat') ? 'active' : '' }}">
                <i class="bi bi-file-earmark-text-fill"></i>
                <span>Proses Surat</span>
            </a>
            
            <a href="{{ route('rt.informasi') }}" class="sidebar-link {{ Route::is('rt.informasi') ? 'active' : '' }}">
                <i class="bi bi-megaphone-fill"></i>
                <span>Informasi RT</span>
            </a>
            
            <div class="mt-auto pt-3">
                <div class="d-flex align-items-center justify-content-between p-2 rounded-3" style="background: rgba(255,255,255,0.03); border: 1px solid rgba(255,255,255,0.05);">
                    <span class="small text-muted fw-bold ps-2">MODE TEMA</span>
                    <button class="btn btn-sm btn-dark rounded-circle" onclick="toggleTheme()" style="width: 32px; height: 32px; display: flex; align-items: center; justify-content: center; background: rgba(255,255,255,0.05); border: none; color: #fff;">
                        <i class="bi bi-moon-fill" id="theme-toggle-icon" style="font-size: 13px;"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- PROFILE AND LOGOUT -->
        <div class="sidebar-profile d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center gap-2">
                <img src="{{ asset('images/avatar.png') }}" alt="Avatar RT">
                <div style="max-width: 130px;">
                    <p class="mb-0 fw-bold text-white small text-truncate" title="{{ Auth::user()->name }}">{{ Auth::user()->name }}</p>
                    <small class="text-muted d-block" style="font-size: 10px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; color: var(--accent) !important;">Ketua RT 26</small>
                </div>
            </div>
            
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn btn-sm btn-outline-danger border-0 rounded-3 p-1.5" title="Keluar">
                    <i class="bi bi-box-arrow-right fs-5"></i>
                </button>
            </form>
        </div>
    </div>

    <!-- MOBILE TOGGLE BUTTON -->
    <button class="sidebar-toggle-btn" onclick="toggleMobileSidebar()">
        <i class="bi bi-list fs-4"></i>
    </button>

    <!-- CONTENT -->
    <div class="content-rt">
        @yield('content')
    </div>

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
                    <p style="margin: 0; font-size: 11px; font-weight: 700; color: var(--text-light-muted); text-transform: uppercase; letter-spacing: 0.05em;">Sistem Admin</p>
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

        function toggleMobileSidebar() {
            const sidebar = document.getElementById('sidebar-rt');
            sidebar.classList.toggle('open');
        }

        document.addEventListener('DOMContentLoaded', () => {
            const currentTheme = document.documentElement.dataset.theme || 'light';
            updateThemeIcon(currentTheme);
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
