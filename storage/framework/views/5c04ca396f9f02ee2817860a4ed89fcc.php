<?php $__env->startSection('title', 'Buat Label Aset'); ?>
<?php $__env->startSection('page-title', 'Buat Label Aset'); ?>

<?php $__env->startSection('content'); ?>
<div class="no-print">
    <form id="label-form" method="POST" action="<?php echo e(route('admin.utility.labelGenerator')); ?>">
        <?php echo csrf_field(); ?>
        <div class="row">
            <!-- Kolom Kiri: Daftar Barang Publik -->
            <div class="col-lg-5">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0 fw-bold">1. Pilih Aset dari Daftar</h5>
                    </div>
                    <div class="card-body">
                        <form action="<?php echo e(route('admin.utility.labelGenerator')); ?>" method="GET" class="mb-3">
                             <div class="input-group">
                                <input type="search" name="search_barang" placeholder="Cari barang..." class="form-control" value="<?php echo e(request('search_barang')); ?>">
                                <button class="btn btn-outline-secondary" type="submit"><i class="bi bi-search"></i></button>
                            </div>
                        </form>
                        <div class="overflow-auto" style="max-height: 500px;">
                            <ul class="list-group list-group-flush" id="barang-list">
                               <?php $__empty_1 = true; $__currentLoopData = $barangPublik; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                    <li class="list-group-item">
                                        <label class="d-flex align-items-center gap-3 cursor-pointer">
                                            <input type="checkbox" 
                                                   class="item-checkbox form-check-input mt-0"
                                                   name="selected_items[]"
                                                   value="<?php echo e($item->id); ?>"
                                                   data-json="<?php echo e(json_encode($item)); ?>">
                                            <div>
                                                <div class="fw-bold text-dark"><?php echo e($item->nama_barang); ?></div>
                                                <div class="small text-secondary">
                                                    <?php echo e($item->kode_barang); ?> &bull; <?php echo e($item->tahun_perolehan); ?>

                                                </div>
                                            </div>
                                        </label>
                                    </li>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                    <li class="list-group-item text-center text-secondary py-4">Tidak ada data.</li>
                                <?php endif; ?>
                            </ul>
                        </div>
                         <div class="mt-3">
                            <?php echo e($barangPublik->links('vendor.pagination.bootstrap-5')); ?>

                        </div>
                    </div>
                </div>
            </div>

            <!-- Kolom Kanan: Form Generator -->
            <div class="col-lg-7">
                <div class="card">
                     <div class="card-header">
                        <h5 class="mb-0 fw-bold">2. Atur Opsi & Generate</h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-12">
                                <label for="kode1" class="form-label fw-semibold">Kode Wilayah/Instansi</label>
                                <input type="text" name="kode1" id="kode1" class="form-control" value="<?php echo e($old_input['kode1'] ?? '75.01.19.2001'); ?>">
                            </div>
                            <div class="col-12 text-center text-secondary small fst-italic py-2" id="form-placeholder">
                                Pilih item di sebelah kiri untuk mengisi otomatis field di bawah.
                            </div>
                            <div id="items-to-generate" class="vstack gap-3">
                                <!-- Fields will be dynamically added here by JavaScript -->
                            </div>
                        </div>

                        <div class="d-flex justify-content-center gap-2 mt-4 pt-4 border-top">
                            <button type="submit" class="btn btn-primary px-4">
                                <i class="bi bi-gear me-2"></i>Generate Label
                            </button>
                            <button type="button" id="print-button" class="btn btn-secondary px-4">
                                <i class="bi bi-printer me-2"></i>Cetak
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<?php if(!empty($labels)): ?>
<div class="mt-4">
    <h5 class="text-center mb-3 no-print">Hasil Label</h5>
    <div id="hasil-container" class="p-3 bg-white rounded border shadow-sm" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(320px, 1fr)); gap: 0.75rem;">
        <?php $__currentLoopData = $labels; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="label-item p-2 d-flex align-items-center justify-content-between" style="border: 1px solid #333;">
                <?php if($logoUrl): ?>
                    <div class="flex-shrink-0">
                        <img src="<?php echo e($logoUrl); ?>" alt="Logo" style="height: 50px; width: 50px; object-fit: contain;">
                    </div>
                <?php endif; ?>
                
                <div class="text-center mx-2 flex-grow-1">
                    <div class="fw-bold" style="font-size: 1rem; letter-spacing: 1px;"><?php echo e($label['kodeAtas']); ?></div>
                    <hr class="my-1 mx-auto" style="border-color: #333; width: 80%;">
                    <div class="fw-bold" style="font-size: 1.1rem; letter-spacing: 1px;"><?php echo e($label['kodeBawah']); ?></div>
                    <div class="fw-normal" style="font-size: 0.8rem;"><?php echo e($label['namaBarang']); ?></div>
                </div>

                <div class="flex-shrink-0">
                     <img src="data:image/svg+xml;base64,<?php echo e($label['qrCode']); ?>" alt="QR Code" style="width: 80px; height: 80px;">
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
</div>
<?php endif; ?>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const itemsToGenerateContainer = document.getElementById('items-to-generate');
    const formPlaceholder = document.getElementById('form-placeholder');

    document.querySelectorAll('.item-checkbox').forEach(checkbox => {
        checkbox.addEventListener('change', updateGeneratorForm);
    });

    function updateGeneratorForm() {
        itemsToGenerateContainer.innerHTML = '';
        const checkedItems = document.querySelectorAll('.item-checkbox:checked');
        
        if (checkedItems.length > 0) {
            formPlaceholder.style.display = 'none';
        } else {
            formPlaceholder.style.display = 'block';
        }

        checkedItems.forEach((checkbox, index) => {
            const itemData = JSON.parse(checkbox.dataset.json);
            const itemHtml = `
                <div class="border rounded p-3 bg-light">
                    <input type="hidden" name="items[${itemData.id}][nama_barang]" value="${itemData.nama_barang}">
                    <p class="fw-bold mb-2">${itemData.nama_barang}</p>
                    <div class="row g-2">
                        <div class="col-md-4">
                            <label class="form-label small">Bulan</label>
                            <input type="text" name="items[${itemData.id}][kode_tengah]" class="form-control form-control-sm" value="${itemData.tanggal_perolehan ? new Date(itemData.tanggal_perolehan).getMonth() + 1 : ''}" readonly>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small">Tahun</label>
                            <input type="text" name="items[${itemData.id}][kode_tahun]" class="form-control form-control-sm" value="${itemData.tahun_perolehan || ''}" readonly>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small">Jumlah</label>
                            <input type="number" name="items[${itemData.id}][jumlah]" class="form-control form-control-sm" value="${parseInt(itemData.volume) || 1}" min="1">
                        </div>
                        <div class="col-12">
                            <label class="form-label small">Kode Barang</label>
                            <input type="text" name="items[${itemData.id}][nomor_urut1]" class="form-control form-control-sm" value="${itemData.kode_barang || ''}" readonly>
                        </div>
                         <div class="col-12">
                            <label class="form-label small">Mulai Nomor</label>
                            <input type="number" name="items[${itemData.id}][nomor_mulai]" class="form-control form-control-sm" value="1" min="1">
                        </div>
                        <div class="col-12">
                            <label class="form-label small">Data QR (Opsional)</label>
                            <input type="text" name="items[${itemData.id}][qr_data]" class="form-control form-control-sm" placeholder="ID: ${itemData.id} - ${itemData.nama_barang}">
                        </div>
                    </div>
                </div>
            `;
            itemsToGenerateContainer.insertAdjacentHTML('beforeend', itemHtml);
        });
    }

    const printButton = document.getElementById('print-button');
    if (printButton) {
        printButton.addEventListener('click', () => window.print());
    }
    
    // Initial call in case of old input from a previous submission
    updateGeneratorForm();
});
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\desapp\resources\views/admin/utility/label-generator.blade.php ENDPATH**/ ?>