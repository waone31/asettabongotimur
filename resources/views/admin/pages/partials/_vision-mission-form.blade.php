<div class="row mt-4">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0 fw-bold">Pengaturan Visi & Misi</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.pages.homepageManager.storeVisionMission') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="visi" class="form-label fw-semibold">Visi</label>
                        <textarea name="visi" id="visi" class="form-control" rows="5">{{ old('visi', $visi ?? '') }}</textarea>
                    </div>
                    <div class="mb-3">
                        <label for="misi" class="form-label fw-semibold">Misi</label>
                        <textarea name="misi" id="misi" class="form-control" rows="5">{{ old('misi', $misi ?? '') }}</textarea>
                    </div>
                    <div class="mt-3 text-end">
                        <button type="submit" class="btn btn-primary">Simpan Visi & Misi</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
