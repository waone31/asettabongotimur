<div class="card mt-4">
    <div class="card-header">
        <h5 class="mb-0 fw-bold">Pengaturan Ringkasan Aset</h5>
    </div>
    <div class="card-body">
        <form action="<?php echo e(route('admin.pages.homepageManager.storeAssetSummarySettings')); ?>" method="POST">
            <?php echo csrf_field(); ?>
            <p class="text-secondary small">Atur item ringkasan yang ditampilkan di hero section. Seret untuk mengubah urutan.</p>
            <ul class="list-group" id="asset-summary-list">
                <?php $__currentLoopData = $assetSummarySettings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li class="list-group-item d-flex justify-content-between align-items-center" data-id="<?php echo e($item['id']); ?>">
                        <div class="d-flex align-items-center w-100">
                            <i class="bi bi-grip-vertical me-3" style="cursor: move;"></i>
                            <div class="form-check me-3">
                                <input class="form-check-input" type="checkbox" name="summary_items[<?php echo e($index); ?>][visible]" id="visible_<?php echo e($item['id']); ?>" value="1" <?php echo e($item['visible'] ? 'checked' : ''); ?>>
                                <label class="form-check-label" for="visible_<?php echo e($item['id']); ?>">Tampilkan</label>
                            </div>
                            <input type="text" class="form-control me-3" name="summary_items[<?php echo e($index); ?>][label]" value="<?php echo e($item['label']); ?>">
                            <input type="hidden" name="summary_items[<?php echo e($index); ?>][id]" value="<?php echo e($item['id']); ?>">
                            <input type="hidden" name="summary_items[<?php echo e($index); ?>][order]" value="<?php echo e($index); ?>">
                        </div>
                    </li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
            <div class="mt-3 text-end">
                <button type="submit" class="btn btn-primary">Simpan Pengaturan Ringkasan</button>
            </div>
        </form>
    </div>
</div>
<?php /**PATH C:\laragon\www\desapp\resources\views/admin/pages/partials/_asset-summary-form.blade.php ENDPATH**/ ?>