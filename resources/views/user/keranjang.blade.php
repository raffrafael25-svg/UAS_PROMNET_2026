@extends('layout.user')
@section('title', 'Keranjang Reservasi - SoundWave Studio')

@section('content')
<div class="container py-4">
    <h2 class="fw-bold mb-4">Keranjang Reservasi Studio</h2>

    @if (empty($keranjang))
        <div class="card border-0 shadow-sm text-center py-5">
            <div class="card-body">
                <i class="bi bi-cart-x fs-1 text-muted"></i>
                <h5 class="mt-3">Keranjang reservasi masih kosong</h5>
                <p class="text-muted">Pilih ruang studio terlebih dahulu dari halaman katalog.</p>
                <a href="{{ route('user.katalog-studio') }}" class="btn btn-dark">Lihat Katalog Studio</a>
            </div>
        </div>
    @else
        <div class="card border-0 shadow-sm">
            <div class="card-body table-responsive">
                <table class="table align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Studio</th>
                            <th>Harga / Sesi</th>
                            <th style="width: 185px;">Jumlah Sesi</th>
                            <th>Subtotal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($keranjang as $item)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-3">
                                        <img src="{{ $item['gambar_url'] }}" class="rounded" style="width: 64px; height: 48px; object-fit: cover;">
                                        <div>
                                            <strong>{{ $item['nama_studio'] }}</strong><br>
                                            <small class="text-muted">Kuota tersedia: {{ $item['stok_slot'] }} slot</small>
                                        </div>
                                    </div>
                                </td>
                                <td>Rp {{ number_format($item['harga'], 0, ',', '.') }}</td>
                                <td>
                                    <form action="{{ route('keranjang.update', $item['studio_id']) }}" method="POST" class="d-flex gap-1">
                                        @csrf
                                        @method('PATCH')
                                        <input type="number" name="qty" value="{{ $item['qty'] }}" min="1" max="{{ $item['stok_slot'] }}" class="form-control form-control-sm">
                                        <button class="btn btn-sm btn-outline-primary">Ubah</button>
                                    </form>
                                </td>
                                <td class="fw-bold">Rp {{ number_format($item['harga'] * $item['qty'], 0, ',', '.') }}</td>
                                <td>
                                    <form action="{{ route('keranjang.hapus', $item['studio_id']) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <div class="d-flex justify-content-between align-items-center pt-3 border-top flex-wrap gap-2">
                    <a href="{{ route('user.katalog-studio') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left"></i> Tambah Studio Lain
                    </a>
                    <div class="text-end">
                        <div class="fs-5 mb-2">Total Sementara: <strong class="text-primary">Rp {{ number_format($total, 0, ',', '.') }}</strong></div>
                        <a href="{{ route('checkout.index') }}" class="btn btn-success btn-lg">
                            Lanjut ke Checkout <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection