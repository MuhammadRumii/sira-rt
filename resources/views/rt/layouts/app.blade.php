<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Panel RT')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #f4f6f9;
        }
        .sidebar {
            width: 250px;
            min-height: 100vh;
            background: #1f2937;
            color: #fff;
            position: fixed;
        }
        .sidebar a {
            color: #cbd5e1;
            text-decoration: none;
            display: block;
            padding: 12px 20px;
        }
        .sidebar a:hover, .sidebar a.active {
            background: #374151;
            color: #fff;
        }
        .content {
            margin-left: 250px;
            padding: 30px;
        }
        .sidebar h5 {
            padding: 20px;
            margin: 0;
            border-bottom: 1px solid #374151;
        }
    </style>
</head>
<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <h5>🏠 Panel RT</h5>

    <a href="{{ route('rt.dashboard') }}">📊 Dashboard</a>
    <a href="{{ route('rt.surat') }}">📄 Proses Surat</a>
    <a href="{{ route('rt.informasi') }}">📢 Informasi RT</a>

    <hr class="text-secondary">

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button class="btn btn-link text-danger w-100 text-start px-4">
            🚪 Logout
        </button>
    </form>
</div>

<!-- CONTENT -->
<div class="content">
    @yield('content')
</div>

</body>
</html>
