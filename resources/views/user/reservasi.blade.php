@extends('layout.user')
@section('title', 'Reservasi Saya - SoundWave Studio')

@section('content')
<div class="container py-4">
    <h2 class="fw-bold mb-4">Riwayat Reservasi Saya</h2>

    @forelse ($reservasi as $trx)
        <div class="card border-0 shadow-sm mb-3">
            <div class="card-header bg-white d-flex justify-content-between align-items-center flex-wrap gap-2">
                <div>
                    <span class="fw-bold text-primary">{{ $trx->kode_booking }}</span>
                    <span class="text-muted ms-2">| Jadwal: <strong>{{ $trx->tanggal_booking }}</strong> jam <strong>{{ $trx->jam_mulai }} WIB</strong></span>
                </div>
                <span class="badge bg-{{ $trx->status == 'selesai' ? 'success' : ($trx->status == 'dikonfirmasi' ? 'primary' : ($trx->status == 'dibatalkan' ? 'danger' : 'warning text-dark')) }}">
                    {{ ucfirst($trx->status) }}
                </span>
            </div>
            <div class="card-body">
                <ul class="mb-2">
                    @foreach ($trx->detail as $det)
                        <li>
                            <strong>{{ $det->studio->nama_studio }}</strong> — {{ $det->jumlah_sesi }} sesi × Rp {{ number_format($det->harga_satuan, 0, ',', '.') }}
                            = <strong>Rp {{ number_format($det->subtotal, 0, ',', '.') }}</strong>
                        </li>
                    @endforeach
                </ul>
                @if ($trx->kode_promo)
                    <div class="small text-success">Kode Promo: {{ $trx->kode_promo }} (- Rp {{ number_format($trx->diskon, 0, ',', '.') }})</div>
                @endif
                @if ($trx->catatan)
                    <div class="small text-muted">Catatan: {{ $trx->catatan }}</div>
                @endif
                <div class="fw-bold mt-2">Total Pembayaran: Rp {{ number_format($trx->total_harga, 0, ',', '.') }}</div>
            </div>
        </div>
    @empty
        <div class="card border-0 shadow-sm text-center py-5">
            <div class="card-body">
                <p class="text-muted mb-3">Kamu belum memiliki riwayat reservasi studio.</p>
                <a href="{{ route('user.katalog-studio') }}" class="btn btn-dark">Pesan Studio Sekarang</a>
            </div>
        </div>
    @endforelse
</div>
@endsection