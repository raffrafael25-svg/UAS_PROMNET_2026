@extends('layout.user')
@section('title', 'Katalog Studio - SoundWave Studio')

@section('content')
<div class="container py-4">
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
                        <p class="small text-muted mb-1"><i class="bi bi-people"></i> Kapasitas {{ $item->kapasitas }} orang</p>
                        <p class="small text-muted mb-3">{{ $item->fasilitas }}</p>

                        <div class="mt-auto pt-2 border-top">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="fw-bold text-primary">Rp {{ number_format($item->harga_per_sesi, 0, ',', '.') }} / sesi</span>
                                @if ($item->stok_slot > 0)
                                    <span class="badge bg-success">Sisa {{ $item->stok_slot }} slot</span>
                                @else
                                    <span class="badge bg-danger">Slot Habis</span>
                                @endif
                            </div>

                            @if ($item->stok_slot > 0)
                                <form action="{{ route('keranjang.tambah', $item) }}" method="POST" class="d-flex gap-2">
                                    @csrf
                                    <input type="number" name="qty" value="1" min="1" max="{{ $item->stok_slot }}"
                                           class="form-control form-control-sm" style="width: 72px;" title="Jumlah sesi">
                                    <button type="submit" class="btn btn-dark btn-sm flex-grow-1">
                                        <i class="bi bi-cart-plus"></i> + Keranjang
                                    </button>
                                </form>
                            @else
                                <button class="btn btn-secondary btn-sm w-100" disabled>Slot Penuh</button>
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