<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GOSUMMIT - Tiket Pendakian Online</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .hero-section {
            background: #1a1a1a;
            color: white;
            padding: 100px 0;
        }

        footer {
            background: #f8f9fa;
            padding: 40px 0;
            border-top: 1px solid #dee2e6;
        }
    </style>
</head>

<body>

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ route('home') }}">GOSUMMIT</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="{{ route('home') }}">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('cari') }}">Cari Gunung</a></li>

                    @auth
                    <li class="nav-item"><a class="nav-link" href="{{ route('user.dashboard') }}">Riwayat</a></li>
                    <li class="nav-item">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="btn btn-outline-danger ms-lg-3">Logout ({{ Auth::user()->name }})</button>
                        </form>
                    </li>
                    @else
                    <li class="nav-item"><a class="btn btn-primary ms-lg-3" href="{{ route('login') }}">Login</a></li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <main>
        @yield('content')
    </main>

    <footer class="mt-5">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <h5 class="fw-bold">GOSUMMIT</h5>
                    <p class="text-muted">Platform booking tiket pendakian online termudah dan terpercaya di Indonesia.</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <p>&copy; 2026 GOSUMMIT. Semua Hak Dilindungi.</p>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>