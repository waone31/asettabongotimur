<div class="row mt-4">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0 fw-bold">Pengaturan Hero Section</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.pages.homepageManager.storeHero') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                     <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="title" class="form-label fw-semibold">Heading Utama (Title)</label>
                            <input type="text" class="form-control" name="title" id="title" value="{{ old('title', $heroData['title'] ?? '') }}">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="welcomeText" class="form-label fw-semibold">Sub-Heading (Welcome Text)</label>
                             <textarea name="welcomeText" id="welcomeText" class="form-control" rows="3">{{ old('welcomeText', $heroData['welcomeText'] ?? '') }}</textarea>
                        </div>
                         <div class="col-md-6 mb-3">
                            <label for="cta_text" class="form-label fw-semibold">Teks Tombol CTA</label>
                            <input type="text" class="form-control" name="cta_text" id="cta_text" value="{{ old('cta_text', $heroData['cta_text'] ?? 'Lihat Aset') }}" placeholder="Contoh: Lihat Aset">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="cta_link" class="form-label fw-semibold">Link Tombol CTA</label>
                            <input type="text" class="form-control" name="cta_link" id="cta_link" value="{{ old('cta_link', $heroData['cta_link'] ?? '/katalog') }}" placeholder="Contoh: /katalog">
                        </div>
                        <div class="col-12 mb-3">
                             <label for="background_image" class="form-label fw-semibold">Ganti Gambar Background</label>
                             <input type="file" name="background_image" id="background_image" class="form-control" accept="image/*">
                             <small class="text-secondary">Kosongkan jika tidak ingin mengganti gambar.</small>
                        </div>
                    </div>
                    <div class="mt-3 text-end">
                        <button type="submit" class="btn btn-primary">Simpan Pengaturan Hero</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header"><h5 class="mb-0 fw-bold">Preview</h5></div>
            <div class="card-body text-center">
                @if(!empty($heroData['backgroundUrl']))
                    <p class="small text-secondary mb-1">Gambar Background Saat Ini:</p>
                    <img src="{{ asset('storage/' . $heroData['backgroundUrl']) }}" alt="Background Preview" class="img-fluid rounded mb-3">
                @else
                    <p class="text-secondary">Belum ada gambar background.</p>
                @endif
            </div>
        </div>
    </div>
</div>
