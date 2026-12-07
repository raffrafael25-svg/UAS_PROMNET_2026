@extends('layout.admin')
@section('title', 'Edit Kode Promo')
@section('subtitle', 'Perbarui data voucher diskon')

@section('content')
<div class="card border-0 shadow-sm col-lg-6">
    <div class="card-body">
        <form action="{{ route('admin.promo.update', $promo) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Kode Promo</label>
                <input type="text" name="kode_promo" value="{{ old('kode_promo', $promo->kode_promo) }}"
                       class="form-control @error('kode_promo') is-invalid @enderror">
                @error('kode_promo') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Potongan Diskon (%)</label>
                <input type="number" name="diskon_persen" value="{{ old('diskon_persen', $promo->diskon_persen) }}" min="1" max="90"
                       class="form-control @error('diskon_persen') is-invalid @enderror">
                @error('diskon_persen') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="form-check mb-3">
                <input class="form-check-input" type="checkbox" name="aktif" id="cekAktif" @checked($promo->aktif)>
                <label class="form-check-label" for="cekAktif">Promo Aktif</label>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-warning">Simpan Perubahan</button>
                <a href="{{ route('admin.promo.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection