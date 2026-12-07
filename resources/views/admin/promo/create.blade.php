@extends('layout.admin')
@section('title', 'Tambah Kode Promo')
@section('subtitle', 'Buat voucher diskon baru untuk pengunjung')

@section('content')
<div class="card border-0 shadow-sm col-lg-6">
    <div class="card-body">
        <form action="{{ route('admin.promo.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Kode Promo</label>
                <input type="text" name="kode_promo" value="{{ old('kode_promo') }}" placeholder="Contoh: AKHIRPEKAN15"
                       class="form-control @error('kode_promo') is-invalid @enderror">
                @error('kode_promo') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Potongan Diskon (%)</label>
                <input type="number" name="diskon_persen" value="{{ old('diskon_persen', 10) }}" min="1" max="90"
                       class="form-control @error('diskon_persen') is-invalid @enderror">
                @error('diskon_persen') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="form-check mb-3">
                <input class="form-check-input" type="checkbox" name="aktif" id="cekAktif" checked>
                <label class="form-check-label" for="cekAktif">Promo Aktif</label>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="{{ route('admin.promo.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection