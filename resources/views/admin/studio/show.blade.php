@extends('layout.admin')
@section('title', 'Detail Studio')
@section('subtitle', $studio->nama_studio)

@section('content')
<div class="card border-0 shadow-sm col-lg-8">
    <div class="row g-0">
        <div class="col-md-5">
            <img src="{{ $studio->gambar_url }}" class="img-fluid rounded-start h-100" style="object-fit: cover;" alt="{{ $studio->nama_studio }}">
        </div>
        <div class="col-md-7">
            <div class="card-body">
                <span class="badge bg-secondary mb-2">{{ $studio->kategori->nama_kategori }}</span>
                <h4 class="fw-bold">{{ $studio->nama_studio }}</h4>
                <p class="text-primary fw-bold fs-5">Rp {{ number_format($studio->harga_per_sesi, 0, ',', '.') }} / sesi</p>
                <p class="mb-1"><strong>Kapasitas:</strong> {{ $studio->kapasitas }} orang</p>
                <p class="mb-1"><strong>Stok Slot:</strong> {{ $studio->stok_slot }} slot</p>
                <p class="mt-2"><strong>Fasilitas:</strong><br>{{ $studio->fasilitas }}</p>
                <div class="mt-3 d-flex gap-2">
                    <a href="{{ route('admin.studio.edit', $studio) }}" class="btn btn-warning btn-sm">Edit</a>
                    <a href="{{ route('admin.studio.index') }}" class="btn btn-secondary btn-sm">Kembali</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection