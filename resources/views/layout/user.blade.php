<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SoundWave Studio - Sistem Reservasi Studio Musik')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    @stack('styles')
</head>
<body class="d-flex flex-column min-vh-100">
<nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('user.beranda') }}">
            <i class="bi bi-soundwave text-warning"></i> SoundWave Studio
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navUser">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navUser">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('user.beranda') ? 'active' : '' }}" href="{{ route('user.beranda') }}">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('user.katalog-studio') ? 'active' : '' }}" href="{{ route('user.katalog-studio') }}">Katalog Studio</a>
                </li>
                @auth
                    @if (!Auth::user()->isAdmin())
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('user.reservasi') ? 'active' : '' }}" href="{{ route('user.reservasi') }}">Reservasi Saya</a>
                        </li>
                    @endif
                @endauth
            </ul>

            <div class="d-flex align-items-center gap-2">
                @php $jumlahItem = count(session('keranjang', [])); @endphp
                <a href="{{ route('keranjang.index') }}" class="btn btn-outline-warning btn-sm">
                    <i class="bi bi-cart3"></i> Keranjang
                    @if ($jumlahItem > 0)
                        <span class="badge bg-danger rounded-pill">{{ $jumlahItem }}</span>
                    @endif
                </a>

                @guest
                    <a href="{{ route('login') }}" class="btn btn-outline-light btn-sm">Sign In</a>
                    <a href="{{ route('register') }}" class="btn btn-warning btn-sm fw-semibold">Sign Up</a>
                @endguest

                @auth
                    <a href="{{ route('profile.edit') }}" class="btn btn-outline-light btn-sm">
                        <i class="bi bi-person-circle me-1"></i> Halo, {{ \Illuminate\Support\Str::before(Auth::user()->name, ' ') }}
                    </a>
                    <form action="{{ route('logout') }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-danger btn-sm">Logout</button>
                    </form>
                @endauth
            </div>
        </div>
    </div>
</nav>

<main class="flex-grow-1">
    <div class="container mt-3">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
    </div>

    @yield('content')
</main>

<footer class="bg-dark text-light py-4 mt-5">
    <div class="container text-center">
        <p class="mb-0">&copy; 2026 SoundWave Studio — Sistem Reservasi Studio Musik.</p>
    </div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>