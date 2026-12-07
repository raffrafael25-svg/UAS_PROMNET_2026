@extends('layout.user')
@section('title', 'Checkout Reservasi - SoundWave Studio')

@section('content')
<div class="container py-4">
    <h2 class="fw-bold mb-4">Checkout Reservasi Studio</h2>
    <div class="row g-4">
        <div class="col-md-7">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <form action="{{ route('checkout.proses') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label">Pemesan</label>
                            <input type="text" class="form-control bg-light" value="{{ Auth::user()->name }} ({{ Auth::user()->email }})" readonly>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Tanggal Main</label>
                                <input type="date" name="tanggal_booking" value="{{ old('tanggal_booking', date('Y-m-d')) }}"
                                       min="{{ date('Y-m-d') }}" class="form-control @error('tanggal_booking') is-invalid @enderror" required>
                                @error('tanggal_booking') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Jam Mulai</label>
                                <select name="jam_mulai" class="form-select" required>
                                    @foreach (['09:00', '11:00', '13:00', '15:00', '17:00', '19:00', '21:00'] as $jam)
                                        <option value="{{ $jam }}" @selected(old('jam_mulai') == $jam)>{{ $jam }} WIB</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Kode Promo (Opsional)</label>
                            <select name="kode_promo" id="selectPromo" class="form-select">
                                <option value="" data-diskon="0">-- Tanpa Kode Promo --</option>
                                @foreach ($promoList as $p)
                                    <option value="{{ $p->kode_promo }}" data-diskon="{{ $p->diskon_persen }}">
                                        {{ $p->kode_promo }} (Diskon {{ $p->diskon_persen }}%)
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Catatan (Nama Band / Request Alat)</label>
                            <textarea name="catatan" rows="3" class="form-control" placeholder="Contoh: Band Senja, minta tambah 1 stand mic">{{ old('catatan') }}</textarea>
                        </div>

                        <button type="submit" class="btn btn-success btn-lg w-100">
                            <i class="bi bi-check2-circle"></i> Konfirmasi & Checkout Sekarang
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-5">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h5 class="fw-bold mb-3">Ringkasan Pesanan</h5>
                    <ul class="list-group list-group-flush mb-3">
                        @foreach ($keranjang as $item)
                            <li class="list-group-item d-flex justify-content-between px-0">
                                <div>
                                    <strong>{{ $item['nama_studio'] }}</strong><br>
                                    <small class="text-muted">{{ $item['qty'] }} sesi × Rp {{ number_format($item['harga'], 0, ',', '.') }}</small>
                                </div>
                                <span>Rp {{ number_format($item['harga'] * $item['qty'], 0, ',', '.') }}</span>
                            </li>
                        @endforeach
                    </ul>

                    <div class="d-flex justify-content-between">
                        <span>Subtotal</span>
                        <strong>Rp {{ number_format($subtotal, 0, ',', '.') }}</strong>
                    </div>
                    <div class="d-flex justify-content-between text-success">
                        <span>Potongan Promo</span>
                        <strong id="tampilDiskon">- Rp 0</strong>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between fs-5 fw-bold">
                        <span>Total Bayar</span>
                        <span id="tampilTotal" class="text-primary">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const subtotal = {{ $subtotal }};
    const selectPromo = document.getElementById('selectPromo');

    selectPromo.addEventListener('change', function () {
        const persen = parseInt(this.options[this.selectedIndex].dataset.diskon || 0);
        const potongan = Math.round(subtotal * (persen / 100));
        const totalAkhir = Math.max(0, subtotal - potongan);

        document.getElementById('tampilDiskon').textContent = '- Rp ' + potongan.toLocaleString('id-ID');
        document.getElementById('tampilTotal').textContent = 'Rp ' + totalAkhir.toLocaleString('id-ID');
    });
</script>
@endpush