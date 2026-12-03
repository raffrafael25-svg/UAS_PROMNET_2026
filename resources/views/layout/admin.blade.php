<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin') - SoundWave Studio</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="d-flex">
    @include('layout.sidebar-admin')

    <div class="flex-grow-1 d-flex flex-column min-vh-100">
        <header class="bg-white border-bottom px-4 py-3 d-flex justify-content-between align-items-center">
            <div>
                <h5 class="mb-0 fw-bold">@yield('title')</h5>
                <small class="text-muted">@yield('subtitle')</small>
            </div>
            <span class="badge bg-dark py-2 px-3">
                <i class="bi bi-person-circle me-1"></i> Administrator
            </span>
        </header>

        <main class="p-4 flex-grow-1">
            @yield('content')
        </main>

        <footer class="bg-white border-top px-4 py-2 text-muted small">
            &copy; 2026 SoundWave Studio — Admin Panel
        </footer>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>