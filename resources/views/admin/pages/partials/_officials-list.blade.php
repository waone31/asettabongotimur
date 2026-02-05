<div class="card mt-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0 fw-bold">Daftar Aparat Desa</h5>
        <button type="button" class="btn btn-primary btn-sm" id="btn-add-official"><i class="bi bi-plus-lg"></i> Tambah Aparat</button>
    </div>
    <div class="card-body">
        <p class="text-secondary small">Seret dan lepas item untuk mengubah urutan.</p>
        <ul class="list-group" id="officials-list">
            @foreach($officials as $official)
            <li class="list-group-item d-flex justify-content-between align-items-center" data-id="{{ $official->id }}">
                <div class="d-flex align-items-center">
                    <i class="bi bi-grip-vertical me-3" style="cursor: move;"></i>
                    <img src="{{ asset('storage/' . $official->image_url) }}" class="rounded-circle me-3" width="40" height="40" style="object-fit: cover;">
                    <div>
                        <div class="fw-bold">{{ $official->name }}</div>
                        <div class="small text-secondary">{{ $official->position }}</div>
                    </div>
                </div>
                <div>
                    <button class="btn btn-sm btn-outline-secondary btn-edit-official" data-official="{{ $official->toJson() }}">Edit</button>
                    <form action="{{ route('admin.pages.village-officials.destroy', $official->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                    </form>
                </div>
            </li>
            @endforeach
        </ul>
    </div>
     <div class="card-footer text-end">
        <button type="button" class="btn btn-success" id="save-order-btn">Simpan Urutan</button>
    </div>
</div>
