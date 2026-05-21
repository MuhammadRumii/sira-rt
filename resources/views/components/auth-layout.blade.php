<!doctype html>
<html lang="id" data-theme="light">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>{{ $title ?? 'SIRA — Sistem Informasi Administrasi RT 26' }}</title>

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

  <!-- Bootstrap & Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

  <!-- Premium Custom Stylesheet -->
  <link rel="stylesheet" href="{{ asset('css/premium-sira.css') }}">

  <script>
    // Apply theme before page rendering to prevent flashing
    (function() {
        const savedTheme = localStorage.getItem('sira-theme') || 'light';
        document.documentElement.dataset.theme = savedTheme;
    })();
  </script>

  <style>
    body {
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      background: var(--bg-light) !important;
      font-family: 'Inter', sans-serif;
      position: relative;
      overflow-x: hidden;
    }
    
    .auth-logo-header img {
      transition: var(--transition-smooth);
    }
    .auth-logo-header img:hover {
      transform: scale(1.05) rotate(2deg);
    }
  </style>

  @stack('head')
</head>
<body>

  <!-- Animated Blob Backgrounds -->
  <div class="bg-blobs-container">
      <div class="blob blob-1" style="width: 400px; height: 400px; opacity: 0.15;"></div>
      <div class="blob blob-2" style="width: 500px; height: 500px; opacity: 0.15;"></div>
  </div>

  <div class="container py-5" style="position: relative; z-index: 10;">
    <div class="d-flex align-items-center justify-content-center">
      {{ $slot }}
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  @stack('scripts')
</body>
</html>
