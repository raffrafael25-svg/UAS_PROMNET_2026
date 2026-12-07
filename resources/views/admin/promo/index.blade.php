@extends('layout.admin')
@section('title', 'Kode Promo')
@section('subtitle', 'Kelola voucher diskon reservasi studio musik')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
            <form action="{{ route('admin.promo.index') }}" method="GET" class="d-flex gap-2">
                <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari kode promo...">
                <button class="btn btn-outline-primary"><i class="bi bi-search"></i> Cari</button>
                @if (request('q'))
                    <a href="{{ route('admin.promo.index') }}" class="btn btn-outline-secondary">Reset</a>
                @endif
            </form>
            <a href="{{ route('admin.promo.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-lg"></i> Tambah Promo
            </a>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Kode Promo</th>
                        <th>Potongan Diskon</th>
                        <th>Status</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($promo as $item)
                        <tr>
                            <td>{{ $promo->firstItem() + $loop->index }}</td>
                            <td class="fw-bold">{{ $item->kode_promo }}</td>
                            <td>{{ $item->diskon_persen }}%</td>
                            <td>
                                @if ($item->aktif)
                                    <span class="badge bg-success">Aktif</span>
                                @else
                                    <span class="badge bg-secondary">Nonaktif</span>
                                @endif
                            </td>
                            <td class="text-center text-nowrap">
                                <a href="{{ route('admin.promo.edit', $item) }}" class="btn btn-sm btn-warning">Edit</a>
                                <form action="{{ route('admin.promo.destroy', $item) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('Yakin ingin menghapus kode promo ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center py-4 text-muted">Belum ada kode promo.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $promo->links() }}
    </div>
</div>
@endsection