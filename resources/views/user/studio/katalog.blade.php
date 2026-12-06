@extends('layout.user')
@section('title', 'Katalog Studio - SoundWave Studio')

@section('content')
<div class="container py-5">
    <h2 class="fw-bold mb-3">Katalog Studio Musik</h2>

    <form action="{{ route('user.katalog-studio') }}" method="GET" class="row g-2 mb-4">
        <div class="col-md-5">
            <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari nama studio atau alat musik...">
        </div>
        <div class="col-md-4">
            <select name="kategori" class="form-select">
                <option value="">Semua Kategori</option>
                @foreach ($kategoriList as $kat)
                    <option value="{{ $kat->id }}" @selected(request('kategori') == $kat->id)>{{ $kat->nama_kategori }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <button class="btn btn-dark w-100"><i class="bi bi-search"></i> Cari Studio</button>
        </div>
    </form>

    <div class="row g-4">
        @forelse ($studio as $item)
            <div class="col-md-4">
                <div class="card h-100 shadow-sm border-0">
                    <img src="{{ $item->gambar_url }}" class="card-img-top" style="height: 200px; object-fit: cover;" alt="{{ $item->nama_studio }}">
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
            <div class="col-12 text-center py-5 text-muted">Studio tidak ditemukan.</div>
        @endforelse
    </div>

    <div class="mt-4">{{ $studio->links() }}</div>
</div>
@endsection