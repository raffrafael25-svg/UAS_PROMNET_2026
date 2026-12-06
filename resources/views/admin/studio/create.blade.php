@extends('layout.admin')
@section('title', 'Tambah Studio Baru')
@section('subtitle', 'Tambahkan data ruangan studio musik ke database')

@section('content')
<div class="card border-0 shadow-sm col-lg-8">
    <div class="card-body">
        <form action="{{ route('admin.studio.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="mb-3">
                <label class="form-label">Kategori Studio</label>
                <select name="kategori_studio_id" class="form-select @error('kategori_studio_id') is-invalid @enderror">
                    <option value="">-- Pilih Kategori --</option>
                    @foreach ($kategori as $kat)
                        <option value="{{ $kat->id }}" @selected(old('kategori_studio_id') == $kat->id)>
                            {{ $kat->nama_kategori }}
                        </option>
                    @endforeach
                </select>
                @error('kategori_studio_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Nama Studio</label>
                <input type="text" name="nama_studio" value="{{ old('nama_studio') }}"
                       class="form-control @error('nama_studio') is-invalid @enderror">
                @error('nama_studio') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="row">
                <div class="col-md-4 mb-3">
                    <label class="form-label">Kapasitas (Orang)</label>
                    <input type="number" name="kapasitas" value="{{ old('kapasitas', 5) }}"
                           class="form-control @error('kapasitas') is-invalid @enderror">
                    @error('kapasitas') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Harga per Sesi (Rp)</label>
                    <input type="number" name="harga_per_sesi" value="{{ old('harga_per_sesi') }}"
                           class="form-control @error('harga_per_sesi') is-invalid @enderror">
                    @error('harga_per_sesi') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Stok Slot</label>
                    <input type="number" name="stok_slot" value="{{ old('stok_slot', 5) }}"
                           class="form-control @error('stok_slot') is-invalid @enderror">
                    @error('stok_slot') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Fasilitas & Peralatan</label>
                <textarea name="fasilitas" rows="3" class="form-control @error('fasilitas') is-invalid @enderror">{{ old('fasilitas') }}</textarea>
                @error('fasilitas') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Foto Studio (JPG/PNG/WEBP, maks 2MB)</label>
                <input type="file" name="gambar" id="inputGambar" accept="image/*" class="form-control @error('gambar') is-invalid @enderror">
                @error('gambar') <div class="invalid-feedback">{{ $message }}</div> @enderror
                <img id="previewGambar" class="mt-2 rounded d-none" style="max-height: 150px;">
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">Simpan Studio</button>
                <a href="{{ route('admin.studio.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.getElementById('inputGambar').addEventListener('change', function (e) {
        const file = e.target.files[0];
        const preview = document.getElementById('previewGambar');
        if (file) {
            preview.src = URL.createObjectURL(file);
            preview.classList.remove('d-none');
        }
    });
</script>
@endpush