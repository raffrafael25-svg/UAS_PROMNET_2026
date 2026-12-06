@extends('layout.admin')
@section('title', 'Kategori Studio')
@section('subtitle', 'Kelola jenis kategori ruangan studio musik')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <form action="{{ route('admin.kategori.index') }}" method="GET" class="d-flex gap-2">
                <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari kategori...">
                <button class="btn btn-outline-primary">Cari</button>
            </form>
            <a href="{{ route('admin.kategori.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-lg"></i> Tambah Kategori
            </a>
        </div>

        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>Nama Kategori</th>
                    <th>Deskripsi</th>
                    <th>Jumlah Studio</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($kategori as $item)
                    <tr>
                        <td>{{ $kategori->firstItem() + $loop->index }}</td>
                        <td class="fw-semibold">{{ $item->nama_kategori }}</td>
                        <td>{{ $item->deskripsi ?? '-' }}</td>
                        <td><span class="badge bg-info text-dark">{{ $item->studio_count }} studio</span></td>
                        <td class="text-center text-nowrap">
                            <a href="{{ route('admin.kategori.edit', $item) }}" class="btn btn-sm btn-warning">Edit</a>
                            <form action="{{ route('admin.kategori.destroy', $item) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Menghapus kategori akan menghapus studio di dalamnya. Lanjut?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center py-4 text-muted">Belum ada kategori.</td></tr>
                @endforelse
            </tbody>
        </table>

        {{ $kategori->links() }}
    </div>
</div>
@endsection