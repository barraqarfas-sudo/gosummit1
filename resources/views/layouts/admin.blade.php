<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - GOSUMMIT</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body {
            background: #f4f7f6;
        }

        .sidebar {
            min-width: 250px;
            min-height: 100vh;
            background: #2c3e50;
            color: white;
        }

        .sidebar .nav-link {
            color: rgba(255, 255, 255, 0.8);
        }

        .sidebar .nav-link.active {
            background: #34495e;
            color: white;
        }
    </style>
</head>

<body class="d-flex">

    <div class="sidebar p-3 d-flex flex-column">
        <h4 class="fw-bold mb-4 px-3">GOSUMMIT ADMIN</h4>
        <ul class="nav nav-pills flex-column mb-auto">
            <li class="nav-item">
                <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->is('admin/dashboard') ? 'active' : '' }}">
                    <i class="bi bi-speedometer2 me-2"></i> Dashboard
                </a>
            </li>
            <li>
                <a href="{{ route('admin.gunung.index') }}" class="nav-link {{ request()->is('admin/gunung*') ? 'active' : '' }}">
                    <i class="bi bi-mountain me-2"></i> Kelola Gunung
                </a>
            </li>
            <li>
                <a href="{{ route('admin.harga.index') }}" class="nav-link {{ request()->is('admin/harga*') ? 'active' : '' }}">
                    <i class="bi bi-dolar me-2"></i> Kelola Harga
                </a>
            </li>
            <li>
                <a href="{{ route('admin.jalur.index') }}" class="nav-link {{ request()->is('admin/jalur*') ? 'active' : '' }}">
                    <i class="bi bi-mountain me-2"></i> Kelola Jalur
                </a>
            </li>
            <li>
                <a href="{{ route('admin.pemesanan.index') }}" class="nav-link {{ request()->is('admin/pemesanan*') ? 'active' : '' }}">
                    <i class="bi bi-ticket-perforated me-2"></i> Verifikasi Tiket
                </a>
            </li>
        </ul>
        <hr>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn btn-danger w-100">Logout</button>
        </form>
    </div>

    <div class="flex-grow-1 p-4">
        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>