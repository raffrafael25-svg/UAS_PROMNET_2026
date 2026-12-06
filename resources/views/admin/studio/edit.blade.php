@extends('layout.admin')
@section('title', 'Edit Studio')
@section('subtitle', 'Perbarui data ruangan studio musik')

@section('content')
<div class="card border-0 shadow-sm col-lg-8">
    <div class="card-body">
        <form action="{{ route('admin.studio.update', $studio) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Kategori Studio</label>
                <select name="kategori_studio_id" class="form-select @error('kategori_studio_id') is-invalid @enderror">
                    @foreach ($kategori as $kat)
                        <option value="{{ $kat->id }}" @selected(old('kategori_studio_id', $studio->kategori_studio_id) == $kat->id)>
                            {{ $kat->nama_kategori }}
                        </option>
                    @endforeach
                </select>
                @error('kategori_studio_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Nama Studio</label>
                <input type="text" name="nama_studio" value="{{ old('nama_studio', $studio->nama_studio) }}"
                       class="form-control @error('nama_studio') is-invalid @enderror">
                @error('nama_studio') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="row">
                <div class="col-md-4 mb-3">
                    <label class="form-label">Kapasitas (Orang)</label>
                    <input type="number" name="kapasitas" value="{{ old('kapasitas', $studio->kapasitas) }}" class="form-control">
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Harga per Sesi (Rp)</label>
                    <input type="number" name="harga_per_sesi" value="{{ old('harga_per_sesi', $studio->harga_per_sesi) }}" class="form-control">
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Stok Slot</label>
                    <input type="number" name="stok_slot" value="{{ old('stok_slot', $studio->stok_slot) }}" class="form-control">
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Fasilitas & Peralatan</label>
                <textarea name="fasilitas" rows="3" class="form-control @error('fasilitas') is-invalid @enderror">{{ old('fasilitas', $studio->fasilitas) }}</textarea>
                @error('fasilitas') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Ganti Foto Studio (Kosongkan jika tidak diubah)</label>
                <input type="file" name="gambar" accept="image/*" class="form-control @error('gambar') is-invalid @enderror">
                @error('gambar') <div class="invalid-feedback">{{ $message }}</div> @enderror
                <img src="{{ $studio->gambar_url }}" class="mt-2 rounded" style="max-height: 120px;">
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-warning">Simpan Perubahan</button>
                <a href="{{ route('admin.studio.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection