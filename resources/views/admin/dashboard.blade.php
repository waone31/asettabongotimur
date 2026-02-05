@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="card stat-card h-100 p-3">
            <div class="d-flex align-items-center">
                <div class="rounded-circle bg-soft-primary p-3 me-3">
                    <i class="bi bi-box-seam fs-4 text-primary"></i>
                </div>
                <div>
                    <p class="text-secondary mb-0 small text-uppercase fw-bold">Total Barang</p>
                    <h4 class="fw-bold mb-0">{{ number_format($totalBarang) }}</h4>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card h-100 p-3">
            <div class="d-flex align-items-center">
                <div class="rounded-circle bg-soft-warning p-3 me-3">
                    <i class="bi bi-person-badge fs-4 text-warning"></i>
                </div>
                <div>
                    <p class="text-secondary mb-0 small text-uppercase fw-bold">Peminjam Aktif</p>
                    <h4 class="fw-bold mb-0">{{ number_format($peminjamAktif) }}</h4>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card h-100 p-3">
            <div class="d-flex align-items-center">
                <div class="rounded-circle bg-soft-success p-3 me-3">
                    <i class="bi bi-cash-stack fs-4 text-success"></i>
                </div>
                <div>
                    <p class="text-secondary mb-0 small text-uppercase fw-bold">Nilai Aset</p>
                    <h4 class="fw-bold mb-0">Rp {{ number_format($nilaiAset / 1000000, 1) }}M</h4>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card h-100 p-3">
            <div class="d-flex align-items-center">
                <div class="rounded-circle bg-soft-danger p-3 me-3">
                    <i class="bi bi-exclamation-triangle fs-4 text-danger"></i>
                </div>
                <div>
                    <p class="text-secondary mb-0 small text-uppercase fw-bold">Rusak Berat</p>
                    <h4 class="fw-bold mb-0">{{ number_format($rusakBerat) }}</h4>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card h-100">
            <div class="card-header">
                <span>Aktivitas Peminjaman</span>
                <button class="btn btn-sm btn-outline-light text-secondary border">Filter Tahun</button>
            </div>
            <div class="card-body d-flex align-items-center justify-content-center text-secondary" style="height: 300px;">
                <div class="text-center">
                    <i class="bi bi-graph-up fs-1 text-muted opacity-50"></i>
                    <p class="mt-2">Grafik Statistik Placeholder</p>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card h-100">
            <div class="card-header">
                <span>Status Aset</span>
            </div>
            <div class="card-body">
                <div class="mb-4">
                    <div class="d-flex justify-content-between mb-1">
                        <span class="small fw-semibold">Baik</span>
                        <span class="small fw-bold">75%</span>
                    </div>
                    <div class="progress" style="height: 8px; border-radius: 4px;">
                        <div class="progress-bar bg-success" style="width: 75%"></div>
                    </div>
                </div>
                <div class="mb-4">
                    <div class="d-flex justify-content-between mb-1">
                        <span class="small fw-semibold">Rusak Ringan</span>
                        <span class="small fw-bold">20%</span>
                    </div>
                    <div class="progress" style="height: 8px; border-radius: 4px;">
                        <div class="progress-bar bg-warning" style="width: 20%"></div>
                    </div>
                </div>
                <div>
                    <div class="d-flex justify-content-between mb-1">
                        <span class="small fw-semibold">Rusak Berat</span>
                        <span class="small fw-bold">5%</span>
                    </div>
                    <div class="progress" style="height: 8px; border-radius: 4px;">
                        <div class="progress-bar bg-danger" style="width: 5%"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
