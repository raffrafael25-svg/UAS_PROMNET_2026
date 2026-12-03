@extends('layout.user')
@section('title', 'Katalog Studio - SoundWave Studio')

@section('content')
<div class="container py-5">
    <div class="mb-4">
        <h2 class="fw-bold">Katalog Studio Musik</h2>
        <p class="text-muted">Seluruh daftar studio diambil langsung dari database MySQL.</p>
    </div>

    <div class="row g-4">
        @forelse ($studio as $item)
            <div class="col-md-4">
                <div class="card h-100 shadow-sm border-0">
                    <img src="https://placehold.co/600x360/1e1b4b/ffffff?text={{ urlencode($item->nama_studio) }}"
                         class="card-img-top" alt="{{ $item->nama_studio }}">
                    <div class="card-body d-flex flex-column">
                        <span class="badge bg-secondary align-self-start mb-2">{{ $item->kategori->nama_kategori }}</span>
                        <h5 class="fw-bold">{{ $item->nama_studio }}</h5>
                        <p class="small text-muted mb-2"><i class="bi bi-people"></i> Kapasitas {{ $item->kapasitas }} orang</p>
                        <p class="small text-muted">{{ $item->fasilitas }}</p>
                        <div class="mt-auto pt-2 border-top d-flex justify-content-between align-items-center">
                            <span class="fw-bold text-primary">Rp {{ number_format($item->harga_per_sesi, 0, ',', '.') }}</span>
                            @if ($item->stok_slot > 0)
                                <span class="badge bg-success">Tersedia ({{ $item->stok_slot }} slot)</span>
                            @else
                                <span class="badge bg-danger">Habis</span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center py-5 text-muted">Belum ada studio pada katalog.</div>
        @endforelse
    </div>
</div>
@endsection