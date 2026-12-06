@extends('layout.admin')
@section('title', 'Edit Kategori')
@section('subtitle', 'Perbarui kategori studio')

@section('content')
<div class="card border-0 shadow-sm col-lg-6">
    <div class="card-body">
        <form action="{{ route('admin.kategori.update', $kategori) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label class="form-label">Nama Kategori</label>
                <input type="text" name="nama_kategori" value="{{ old('nama_kategori', $kategori->nama_kategori) }}"
                       class="form-control @error('nama_kategori') is-invalid @enderror">
                @error('nama_kategori') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="mb-3">
                <label class="form-label">Deskripsi</label>
                <textarea name="deskripsi" rows="3" class="form-control">{{ old('deskripsi', $kategori->deskripsi) }}</textarea>
            </div>
            <button type="submit" class="btn btn-warning">Simpan Perubahan</button>
            <a href="{{ route('admin.kategori.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
@endsection