<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>{{ $title ?? 'MPPSI - SI RT' }}</title>

  <!-- Google font minimal: Inter -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

  <!-- Bootstrap CDN -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    :root{
      --primary: #04387d;
      --accent: #21bf9d;
      --muted: #ccc1be;
    }

    body{
      font-family: 'Inter', system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial;
      background: linear-gradient(180deg, #f8f9fb 0%, #ffffff 100%);
      color: #222;
      height:100vh;
      display:flex;
      align-items:center;
      justify-content:center;
    }

    .card-auth{
      border: none;
      border-radius: 12px;
      box-shadow: 0 6px 20px rgba(4,56,125,0.08);
      max-width: 420px;
      width:100%;
      padding: 24px;
    }

    .brand {
      display:flex;
      align-items:center;
      gap:12px;
      margin-bottom:16px;
    }

    .brand img{
      height:48px;
      width:48px;
      object-fit:contain;
    }

    .brand h1{
      font-size:18px;
      margin:0;
      color:var(--primary);
      font-weight:600;
    }

    .btn-primary-custom{
      background: linear-gradient(90deg, var(--primary), var(--accent));
      border: none;
      box-shadow: none;
    }

    .form-control:focus{
      box-shadow: 0 0 0 3px rgba(33,191,157,0.12);
      border-color: var(--primary);
    }

    .small-muted{
      color: #6b6b6b;
      font-size: 13px;
    }

    .footer-note{
      text-align:center;
      color:#777;
      font-size:13px;
      margin-top:12px;
    }

    


  </style>

  @stack('head')
</head>
<body>
  <div class="container">
    <div class="d-flex align-items-center justify-content-center" style="min-height:80vh">
      {{ $slot }}
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  @stack('scripts')
</body>
</html>
