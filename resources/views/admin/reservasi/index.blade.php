@extends('layout.admin')
@section('title', 'Transaksi Reservasi')
@section('subtitle', 'Daftar seluruh transaksi penyewaan studio yang masuk')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-body">
        <form action="{{ route('admin.reservasi.index') }}" method="GET" class="d-flex gap-2 mb-3" style="max-width: 420px;">
            <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari kode booking / nama pemesan...">
            <button class="btn btn-outline-primary"><i class="bi bi-search"></i> Cari</button>
            @if (request('q'))
                <a href="{{ route('admin.reservasi.index') }}" class="btn btn-outline-secondary">Reset</a>
            @endif
        </form>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Kode Booking</th>
                        <th>Pemesan</th>
                        <th>Jadwal Main</th>
                        <th>Rincian Studio</th>
                        <th>Total Bayar</th>
                        <th>Status</th>
                        <th>Ubah Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($reservasi as $trx)
                        <tr>
                            <td class="fw-bold">{{ $trx->kode_booking }}</td>
                            <td>
                                {{ $trx->user->name }}<br>
                                <small class="text-muted">{{ $trx->user->email }}</small>
                            </td>
                            <td>
                                {{ $trx->tanggal_booking }}<br>
                                <small class="text-muted">Jam {{ $trx->jam_mulai }} WIB</small>
                            </td>
                            <td>
                                <ul class="mb-0 ps-3 small">
                                    @foreach ($trx->detail as $det)
                                        <li>{{ $det->studio->nama_studio }} ({{ $det->jumlah_sesi }} sesi)</li>
                                    @endforeach
                                </ul>
                                @if ($trx->catatan)
                                    <small class="text-muted d-block mt-1">Catatan: {{ $trx->catatan }}</small>
                                @endif
                            </td>
                            <td>
                                <strong>Rp {{ number_format($trx->total_harga, 0, ',', '.') }}</strong>
                                @if ($trx->kode_promo)
                                    <br><small class="text-success">Promo: {{ $trx->kode_promo }}</small>
                                @endif
                            </td>
                            <td>
                                <span class="badge bg-{{ $trx->status == 'selesai' ? 'success' : ($trx->status == 'dikonfirmasi' ? 'primary' : ($trx->status == 'dibatalkan' ? 'danger' : 'warning text-dark')) }}">
                                    {{ ucfirst($trx->status) }}
                                </span>
                            </td>
                            <td>
                                <form action="{{ route('admin.reservasi.status', $trx) }}" method="POST" class="d-flex gap-1">
                                    @csrf
                                    @method('PATCH')
                                    <select name="status" class="form-select form-select-sm">
                                        @foreach (['menunggu', 'dikonfirmasi', 'selesai', 'dibatalkan'] as $st)
                                            <option value="{{ $st }}" @selected($trx->status == $st)>{{ ucfirst($st) }}</option>
                                        @endforeach
                                    </select>
                                    <button class="btn btn-sm btn-dark">OK</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center py-4 text-muted">Belum ada transaksi reservasi.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $reservasi->links() }}
    </div>
</div>
@endsection