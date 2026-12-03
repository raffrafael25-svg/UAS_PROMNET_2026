<div class="bg-dark text-white p-3 vh-100 sticky-top" style="width: 250px;">
    <a href="{{ route('admin.dashboard') }}" class="text-white text-decoration-none fs-5 fw-bold d-block mb-4">
        <i class="bi bi-soundwave text-warning"></i> SoundWave Admin
    </a>
    <ul class="nav nav-pills flex-column gap-1">
        <li class="nav-item">
            <a href="{{ route('admin.dashboard') }}"
               class="nav-link text-white {{ request()->routeIs('admin.dashboard') ? 'active bg-primary' : '' }}">
                <i class="bi bi-grid-fill me-2"></i> Dashboard
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('admin.data-studio') }}"
               class="nav-link text-white {{ request()->routeIs('admin.data-studio') ? 'active bg-primary' : '' }}">
                <i class="bi bi-speaker me-2"></i> Data Studio
            </a>
        </li>
        <li class="nav-item mt-3 pt-3 border-top border-secondary">
            <a href="{{ route('user.beranda') }}" class="nav-link text-warning">
                <i class="bi bi-box-arrow-up-right me-2"></i> Lihat POV User
            </a>
        </li>
    </ul>
</div>