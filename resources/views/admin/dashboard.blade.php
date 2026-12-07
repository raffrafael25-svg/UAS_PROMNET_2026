@extends('layout.admin')
@section('title', 'Dashboard')
@section('subtitle', 'Ringkasan data ruang studio dan transaksi reservasi SoundWave')

@section('content')
<div class="row g-4">
    <div class="col-sm-6 col-lg-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body d-flex align-items-center justify-content-between">
                <div>
                    <h6 class="text-muted">Total Studio</h6>
                    <h3 class="fw-bold mb-0">{{ $totalStudio }}</h3>
                </div>
                <i class="bi bi-speaker fs-1 text-primary"></i>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-lg-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body d-flex align-items-center justify-content-between">
                <div>
                    <h6 class="text-muted">Studio Tersedia</h6>
                    <h3 class="fw-bold mb-0">{{ $studioTersedia }}</h3>
                </div>
                <i class="bi bi-check-circle fs-1 text-success"></i>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-lg-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body d-flex align-items-center justify-content-between">
                <div>
                    <h6 class="text-muted">Slot Habis</h6>
                    <h3 class="fw-bold mb-0">{{ $studioHabis }}</h3>
                </div>
                <i class="bi bi-x-circle fs-1 text-danger"></i>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-lg-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body d-flex align-items-center justify-content-between">
                <div>
                    <h6 class="text-muted">Total Kategori</h6>
                    <h3 class="fw-bold mb-0">{{ $totalKategori }}</h3>
                </div>
                <i class="bi bi-tags fs-1 text-warning"></i>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-lg-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body d-flex align-items-center justify-content-between">
                <div>
                    <h6 class="text-muted">Total Transaksi</h6>
                    <h3 class="fw-bold mb-0">{{ $totalTransaksi }}</h3>
                </div>
                <i class="bi bi-receipt fs-1 text-info"></i>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-lg-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body d-flex align-items-center justify-content-between">
                <div>
                    <h6 class="text-muted">Total Pendapatan</h6>
                    <h3 class="fw-bold mb-0">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</h3>
                </div>
                <i class="bi bi-wallet2 fs-1 text-success"></i>
            </div>
        </div>
    </div>
</div>
@endsection