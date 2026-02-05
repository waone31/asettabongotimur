<div class="card mt-4">
    <div class="card-header">
        <h5 class="mb-0 fw-bold">Pengaturan Ringkasan Aset</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.pages.homepageManager.storeAssetSummarySettings') }}" method="POST">
            @csrf
            <p class="text-secondary small">Atur item ringkasan yang ditampilkan di hero section. Seret untuk mengubah urutan.</p>
            <ul class="list-group" id="asset-summary-list">
                @foreach($assetSummarySettings as $index => $item)
                    <li class="list-group-item d-flex justify-content-between align-items-center" data-id="{{ $item['id'] }}">
                        <div class="d-flex align-items-center w-100">
                            <i class="bi bi-grip-vertical me-3" style="cursor: move;"></i>
                            <div class="form-check me-3">
                                <input class="form-check-input" type="checkbox" name="summary_items[{{ $index }}][visible]" id="visible_{{ $item['id'] }}" value="1" {{ $item['visible'] ? 'checked' : '' }}>
                                <label class="form-check-label" for="visible_{{ $item['id'] }}">Tampilkan</label>
                            </div>
                            <input type="text" class="form-control me-3" name="summary_items[{{ $index }}][label]" value="{{ $item['label'] }}">
                            <input type="hidden" name="summary_items[{{ $index }}][id]" value="{{ $item['id'] }}">
                            <input type="hidden" name="summary_items[{{ $index }}][order]" value="{{ $index }}">
                        </div>
                    </li>
                @endforeach
            </ul>
            <div class="mt-3 text-end">
                <button type="submit" class="btn btn-primary">Simpan Pengaturan Ringkasan</button>
            </div>
        </form>
    </div>
</div>
