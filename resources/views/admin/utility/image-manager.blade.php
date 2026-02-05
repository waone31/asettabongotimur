@extends('layouts.admin')

@section('title', 'Kelola Gambar')
@section('page-title', 'Kelola Gambar')

@section('content')

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Upload Card -->
    <div class="card mb-4">
        <div class="card-header">
            <h5 class="mb-0 fw-bold">Upload Gambar Baru</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.utility.imageManager.upload') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="mb-3">
                    <label for="images" class="form-label">Pilih satu atau beberapa gambar (JPG, PNG, GIF, SVG, WEBP)</label>
                    <input class="form-control" type="file" id="images" name="images[]" multiple required>
                </div>
                <button type="submit" class="btn btn-primary"><i class="bi bi-upload me-2"></i>Unggah Sekarang</button>
            </form>
        </div>
    </div>

    <!-- Gallery Card -->
    <div class="card">
         <div class="card-header">
            <h5 class="mb-0 fw-bold">Galeri Penyimpanan</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.utility.imageManager.destroy') }}" method="POST" id="delete-form">
                @csrf
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <input type="checkbox" class="form-check-input me-2" id="checkAll">
                        <label for="checkAll">Pilih Semua</label>
                    </div>
                    <button type="submit" class="btn btn-danger" onclick="return confirm('Anda yakin ingin menghapus gambar yang dipilih secara permanen?')">
                        <i class="bi bi-trash me-2"></i>Hapus yang Dipilih
                    </button>
                </div>
                <hr>
                
                @if($images->isEmpty())
                    <div class="text-center text-secondary py-5">
                        <i class="bi bi-image-alt fs-1"></i>
                        <p class="mt-3">Tidak ada gambar di dalam storage.</p>
                    </div>
                @else
                    <div class="row g-3">
                        @foreach ($images as $image)
                            <div class="col-6 col-sm-4 col-md-3 col-lg-2">
                                <label class="d-block card h-100 position-relative cursor-pointer">
                                    <input type="checkbox" name="paths[]" value="{{ $image }}" class="item-check form-check-input position-absolute top-0 start-0 m-2" style="z-index: 10;">
                                    <img src="{{ asset('storage/' . $image) }}" class="card-img-top" style="aspect-ratio: 1 / 1; object-fit: cover;">
                                    <div class="card-body p-2">
                                        <p class="card-text small text-truncate" title="{{ basename($image) }}">{{ basename($image) }}</p>
                                    </div>
                                </label>
                            </div>
                        @endforeach
                    </div>
                @endif
            </form>
        </div>
    </div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const checkAll = document.getElementById('checkAll');
    if(checkAll) {
        checkAll.addEventListener('change', function() {
            document.querySelectorAll('.item-check').forEach(c => c.checked = this.checked);
        });
    }
});
</script>
@endpush
