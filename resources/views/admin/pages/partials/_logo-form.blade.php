<div class="row mt-4">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0 fw-bold">Pengaturan Logo Desa</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.pages.homepageManager.storeLogo') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label for="logo_image" class="form-label fw-semibold">Ganti Logo Desa</label>
                        <input type="file" name="logo_image" id="logo_image" class="form-control" accept="image/*">
                        <small class="text-secondary">Kosongkan jika tidak ingin mengganti logo.</small>
                    </div>
                    <div class="mb-3">
                        <label for="alt_text" class="form-label fw-semibold">Alt Text Logo</label>
                        <input type="text" class="form-control" name="alt_text" id="alt_text" value="{{ old('alt_text', $logoData['alt_text'] ?? '') }}" placeholder="Contoh: Logo Desa Tabongo Timur">
                    </div>
                    <div class="mt-3 text-end">
                        <button type="submit" class="btn btn-primary">Simpan Logo Desa</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header"><h5 class="mb-0 fw-bold">Preview Logo</h5></div>
            <div class="card-body text-center">
                @if(!empty($logoData['url']))
                    <p class="small text-secondary mb-1">Logo Saat Ini:</p>
                    <img src="{{ asset('storage/' . $logoData['url']) }}" alt="{{ $logoData['alt_text'] ?? 'Logo Desa' }}" class="img-fluid rounded mb-3" style="max-height: 150px;">
                @else
                    <p class="text-secondary">Belum ada logo.</p>
                @endif
            </div>
        </div>
    </div>
</div>
