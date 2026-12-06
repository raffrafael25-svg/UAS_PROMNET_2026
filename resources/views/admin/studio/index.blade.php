@extends('layout.admin')
@section('title', 'Data Studio Musik')
@section('subtitle', 'Kelola ruangan studio, harga per sesi, foto, dan stok slot')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
            <form action="{{ route('admin.studio.index') }}" method="GET" class="d-flex gap-2">
                <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari nama studio / fasilitas...">
                <button class="btn btn-outline-primary"><i class="bi bi-search"></i> Cari</button>
                @if (request('q'))
                    <a href="{{ route('admin.studio.index') }}" class="btn btn-outline-secondary">Reset</a>
                @endif
            </form>
            <a href="{{ route('admin.studio.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-lg"></i> Tambah Studio
            </a>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Foto</th>
                        <th>Nama Studio</th>
                        <th>Kategori</th>
                        <th>Harga / Sesi</th>
                        <th>Stok Slot</th>
                        <th>Status</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($studio as $item)
                        <tr>
                            <td>{{ $studio->firstItem() + $loop->index }}</td>
                            <td>
                                <img src="{{ $item->gambar_url }}" alt="{{ $item->nama_studio }}"
                                     class="rounded" style="width: 64px; height: 46px; object-fit: cover;">
                            </td>
                            <td class="fw-semibold">{{ $item->nama_studio }}</td>
                            <td>{{ $item->kategori->nama_kategori }}</td>
                            <td>Rp {{ number_format($item->harga_per_sesi, 0, ',', '.') }}</td>
                            <td>{{ $item->stok_slot }} slot</td>
                            <td>
                                @if ($item->stok_slot > 0)
                                    <span class="badge bg-success">Tersedia</span>
                                @else
                                    <span class="badge bg-danger">Habis</span>
                                @endif
                            </td>
                            <td class="text-center text-nowrap">
                                <a href="{{ route('admin.studio.show', $item) }}" class="btn btn-sm btn-info text-white">Detail</a>
                                <a href="{{ route('admin.studio.edit', $item) }}" class="btn btn-sm btn-warning">Edit</a>
                                <form action="{{ route('admin.studio.destroy', $item) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('Yakin ingin menghapus studio ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="text-center py-4 text-muted">Data studio tidak ditemukan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">{{ $studio->links() }}</div>
    </div>
</div>
@endsection