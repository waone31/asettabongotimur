<!-- Barang Terbaru Section -->
<section class="mb-5 pb-5 fade-in-section">
    <h2 class="text-center section-title">Aset Desa Terbaru</h2>
    <div class="row g-4 mt-4">
        @forelse ($latestBarang as $barang)
            <div class="col-md-6 col-lg-3">
                <div class="card h-100 shadow-sm border-0 asset-card">
                    <img src="{{ $barang->foto_asset ? asset('storage/' . $barang->foto_asset) : 'https://via.placeholder.com/300x200' }}" class="card-img-top" alt="{{ $barang->nama_barang }}" style="height: 200px; object-fit: cover;">
                    <div class="card-body">
                        <h5 class="card-title fw-bold">{{ $barang->nama_barang }}</h5>
                        <p class="card-text text-muted small">Tahun Perolehan: {{ $barang->tahun_perolehan }}</p>
                    </div>
                    <div class="card-footer bg-transparent border-0 pb-3">
                        <a href="#" class="btn btn-sm btn-outline-primary">Lihat Detail</a>
                    </div>
                </div>
            </div>
        @empty
            <p class="text-center text-secondary mt-4">Belum ada aset yang dipublikasikan.</p>
        @endforelse
    </div>
</section>
