@extends('layout.admin')
@section('title', 'Data Studio Musik')
@section('subtitle', 'Daftar ruangan studio dari database MySQL')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Nama Studio</th>
                        <th>Kategori</th>
                        <th>Kapasitas</th>
                        <th>Harga / Sesi</th>
                        <th>Stok Slot</th>
                        <th>Status</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($studio as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td class="fw-semibold">{{ $item->nama_studio }}</td>
                            <td>{{ $item->kategori->nama_kategori }}</td>
                            <td>{{ $item->kapasitas }} orang</td>
                            <td>Rp {{ number_format($item->harga_per_sesi, 0, ',', '.') }}</td>
                            <td>{{ $item->stok_slot }} slot</td>
                            <td>
                                @if ($item->stok_slot > 0)
                                    <span class="badge bg-success">Tersedia</span>
                                @else
                                    <span class="badge bg-danger">Habis</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <a href="#" class="btn btn-sm btn-warning"><i class="bi bi-pencil"></i> Edit</a>
                                <a href="#" class="btn btn-sm btn-danger"><i class="bi bi-trash"></i> Hapus</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-4 text-muted">Belum ada data studio.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection