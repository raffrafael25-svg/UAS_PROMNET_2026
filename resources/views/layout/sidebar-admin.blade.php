<div class="bg-dark text-white p-3 vh-100 sticky-top d-flex flex-column" style="width: 250px;">
    <a href="{{ route('admin.dashboard') }}" class="text-white text-decoration-none fs-5 fw-bold d-block mb-4">
        <i class="bi bi-soundwave text-warning"></i> SoundWave Admin
    </a>

    <ul class="nav nav-pills flex-column gap-1 flex-grow-1">
        <li class="nav-item">
            <a href="{{ route('admin.dashboard') }}"
               class="nav-link text-white {{ request()->routeIs('admin.dashboard') ? 'active bg-primary' : '' }}">
                <i class="bi bi-grid-fill me-2"></i> Dashboard
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('admin.studio.index') }}"
               class="nav-link text-white {{ request()->routeIs('admin.studio.*') ? 'active bg-primary' : '' }}">
                <i class="bi bi-speaker me-2"></i> Data Studio
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('admin.kategori.index') }}"
               class="nav-link text-white {{ request()->routeIs('admin.kategori.*') ? 'active bg-primary' : '' }}">
                <i class="bi bi-tags me-2"></i> Kategori Studio
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('admin.promo.index') }}"
               class="nav-link text-white {{ request()->routeIs('admin.promo.*') ? 'active bg-primary' : '' }}">
                <i class="bi bi-ticket-perforated me-2"></i> Kode Promo
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('admin.reservasi.index') }}"
               class="nav-link text-white {{ request()->routeIs('admin.reservasi.*') ? 'active bg-primary' : '' }}">
                <i class="bi bi-receipt me-2"></i> Transaksi Reservasi
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('admin.pengguna.index') }}"
               class="nav-link text-white {{ request()->routeIs('admin.pengguna.*') ? 'active bg-primary' : '' }}">
                <i class="bi bi-people me-2"></i> Data Pengguna
            </a>
        </li>
    </ul>

    <div class="pt-3 border-top border-secondary small">
        <div class="fw-semibold">{{ Auth::user()->name }}</div>
        <div class="text-secondary">{{ Auth::user()->email }}</div>
    </div>
</div>