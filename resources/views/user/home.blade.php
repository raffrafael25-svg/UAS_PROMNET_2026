@extends('layout.user')

@section('content')
<section class="bg-dark text-white py-5">
    <div class="container py-4">
        <div class="row align-items-center">
            <div class="col-lg-7">
                <span class="badge bg-warning text-dark mb-2">Studio Musik & Recording</span>
                <h1 class="display-5 fw-bold">Latihan, Rekaman, & Podcast Tanpa Ribet di SoundWave Studio</h1>
                <p class="lead text-secondary mt-3">
                    Pilih ruangan akustik favoritmu, cek ketersediaan slot secara langsung, dan pesan sesi band-mu secara online.
                </p>
                <a href="{{ route('user.katalog-studio') }}" class="btn btn-warning btn-lg fw-semibold mt-2">
                    Lihat Katalog Studio <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>
</section>

<section class="container py-5">
    <h3 class="fw-bold mb-4">Studio Unggulan Tersedia</h3>
    <div class="row g-4">
        @forelse ($studioUnggulan as $item)
            <div class="col-md-4">
                <div class="card h-100 shadow-sm border-0">
                    <img src="https://placehold.co/600x360/1e1b4b/ffffff?text={{ urlencode($item->nama_studio) }}"
                         class="card-img-top" alt="{{ $item->nama_studio }}">
                    <div class="card-body">
                        <span class="badge bg-secondary mb-2">{{ $item->kategori->nama_kategori }}</span>
                        <h5 class="fw-bold">{{ $item->nama_studio }}</h5>
                        <p class="text-muted small">{{ \Illuminate\Support\Str::limit($item->fasilitas, 85) }}</p>
                        <p class="fw-bold text-primary mb-0">Rp {{ number_format($item->harga_per_sesi, 0, ',', '.') }} / sesi</p>
                    </div>
                </div>
            </div>
        @empty
            <p class="text-muted">Belum ada data studio.</p>
        @endforelse
    </div>
</section>
@endsection