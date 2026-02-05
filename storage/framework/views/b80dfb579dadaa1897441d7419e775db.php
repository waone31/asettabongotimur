<?php $__env->startSection('title', 'Data Barang'); ?>
<?php $__env->startSection('page-title', 'Data Barang'); ?>

<?php $__env->startSection('content'); ?>

    <?php if(session('success')): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?php echo e(session('success')); ?>

            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>
    <?php if(session('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <?php echo e(session('error')); ?>

            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="card">
        <div class="card-header py-3 bg-white border-0">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                <h5 class="mb-0 fw-bold">Data Inventaris Aset</h5>
                <div class="d-flex gap-2">
                    <a href="<?php echo e(route('admin.barang.create')); ?>" class="btn btn-primary d-flex align-items-center gap-2">
                        <i class="bi bi-plus-lg"></i> <span>Tambah Baru</span>
                    </a>
                </div>
            </div>
        </div>
        
        <div class="px-4 py-3 bg-light border-top border-bottom d-flex flex-column flex-md-row justify-content-between gap-3 align-items-center">
            <!-- Bulk Actions Form -->
            <form action="#" method="POST" id="bulk-actions-form" class="d-flex align-items-center gap-2">
                <?php echo csrf_field(); ?>
                <span class="text-secondary small fw-bold">Aksi Masal:</span>
                <div class="btn-group">
                    <button type="button" class="btn btn-white border shadow-sm btn-sm text-danger bulk-action-btn" data-action="<?php echo e(route('admin.barang.bulkDestroy')); ?>" title="Delete Selected"><i class="bi bi-trash"></i></button>
                </div>
            </form>
            <!-- Search Form -->
            <form action="<?php echo e(route('admin.barang.index')); ?>" method="GET" class="flex-grow-1" style="max-width: 300px;">
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0"><i class="bi bi-search text-secondary"></i></span>
                    <input type="text" name="search" class="form-control border-start-0 ps-0" placeholder="Cari aset..." value="<?php echo e(request('search')); ?>">
                </div>
            </form>
        </div>

        <div class="table-responsive">
            <table class="table table-custom table-hover">
                <thead>
                    <tr>
                        <th width="40" class="text-center">
                            <input type="checkbox" class="form-check-input" id="checkAll">
                        </th>
                        <th>Info Aset</th>
                        <th>Jenis Aset</th>
                        <th>Tahun Perolehan</th>
                        <th>Kondisi</th>
                        <th>Harga</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $barangs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $barang): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td class="text-center"><input type="checkbox" name="ids[]" value="<?php echo e($barang->id); ?>" class="form-check-input item-check"></td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <img src="<?php echo e($barang->foto_asset ? asset('storage/' . $barang->foto_asset) : 'https://ui-avatars.com/api/?name=' . urlencode($barang->nama_aset) . '&background=e0e7ff&color=4338ca'); ?>" 
                                         alt="<?php echo e($barang->nama_aset); ?>" 
                                         class="rounded me-3" 
                                         style="width:40px;height:40px; object-fit: cover;">
                                    <div>
                                        <div class="fw-bold text-dark"><?php echo e($barang->nama_aset ?? '-'); ?></div>
                                        <div class="small text-secondary"><?php echo e($barang->lokasi_dusun ?? ''); ?></div>
                                    </div>
                                </div>
                            </td>
                            <td><?php echo e($barang->jenis_aset ?? '-'); ?></td>
                            <td><?php echo e($barang->tahun_perolehan ?? '-'); ?></td>
                            <td>
                                <?php if($barang->kondisi): ?>
                                <span class="badge badge-modern 
                                    <?php if($barang->kondisi == 'Baik'): ?> bg-soft-success 
                                    <?php elseif($barang->kondisi == 'Rusak Ringan'): ?> bg-soft-warning
                                    <?php else: ?> bg-soft-danger <?php endif; ?>">
                                    <?php echo e($barang->kondisi); ?>

                                </span>
                                <?php else: ?>
                                -
                                <?php endif; ?>
                            </td>
                            <td class="fw-semibold">Rp <?php echo e(number_format($barang->nilai_perolehan, 0, ',', '.')); ?></td>
                            <td class="text-end">
                                <div class="btn-group">
                                    <button class="btn-icon btn-view" title="Lihat" 
                                        data-bs-toggle="modal" data-bs-target="#viewBarangModal" 
                                        data-url="<?php echo e(route('admin.barang.show', $barang->id)); ?>">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                    <a href="<?php echo e(route('admin.barang.edit', $barang->id)); ?>" class="btn-icon" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="<?php echo e(route('admin.barang.destroy', $barang->id)); ?>" method="POST" class="d-inline">
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('DELETE'); ?>
                                        <button type="submit" class="btn-icon text-danger" title="Hapus" onclick="return confirm('Apakah Anda yakin ingin menghapus barang ini?')"><i class="bi bi-trash"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="7" class="text-center text-secondary py-4">
                                Tidak ada data untuk ditampilkan.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <?php if($barangs->hasPages()): ?>
            <div class="card-footer bg-white border-0 py-3">
                <?php echo e($barangs->appends(request()->query())->links('vendor.pagination.bootstrap-5')); ?>

            </div>
        <?php endif; ?>
    </div>

<?php echo $__env->make('admin.barang._view-modal', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
document.addEventListener('DOMContentLoaded', function () {
    // --- View Modal Logic ---
    const viewModalEl = document.getElementById('viewBarangModal');
    if (viewModalEl) {
        const viewModalBody = document.getElementById('viewBarangModalBody');
        viewModalEl.addEventListener('show.bs.modal', function(event) {
            const button = event.relatedTarget;
            const url = button.dataset.url;
            
            viewModalBody.innerHTML = '<p class="text-center text-secondary">Loading...</p>';

            fetch(url)
                .then(response => {
                    if (!response.ok) throw new Error('Network response was not ok');
                    return response.json();
                })
                .then(data => {
                    let html = '<dl class="row">';
                    const schema = <?php echo json_encode($schema, 15, 512) ?>;
                    
                    // Combine base and conditional fields for display
                    let allFields = schema.fields;
                    for (const key in schema.conditional_fields) {
                        allFields = allFields.concat(schema.conditional_fields[key]);
                    }

                    allFields.forEach(field => {
                        if (data.hasOwnProperty(field.key)) {
                             let value = data[field.key] || '-';
                             if(value !== '-') {
                                html += `<dt class="col-sm-4">${field.label}</dt>`;
                                if (field.key === 'foto_asset' && data[field.key]) {
                                    value = `<img src="<?php echo e(asset('storage')); ?>/${data[field.key]}" class="img-thumbnail" style="max-height: 100px;">`;
                                }
                                html += `<dd class="col-sm-8">${value}</dd>`;
                             }
                        }
                    });

                    html += '</dl>';
                    viewModalBody.innerHTML = html;
                })
                .catch(error => {
                    viewModalBody.innerHTML = '<p class="text-center text-danger">Gagal memuat data. Coba lagi nanti.</p>';
                    console.error('Error fetching data:', error);
                });
        });
    }

    // --- Bulk action Logic ---
    const checkAll = document.getElementById('checkAll');
    const itemChecks = document.querySelectorAll('.item-check');
    const bulkForm = document.getElementById('bulk-actions-form');
    
    checkAll?.addEventListener('change', function() {
        itemChecks.forEach(c => c.checked = this.checked);
    });

    document.querySelectorAll('.bulk-action-btn').forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            const action = this.dataset.action;
            const checkedIds = Array.from(itemChecks).filter(i => i.checked).map(i => i.value);

            if (checkedIds.length === 0) {
                alert('Tidak ada barang yang dipilih.');
                return;
            }

            let confirmationText = this.title === 'Delete Selected' 
                ? `Anda yakin ingin menghapus ${checkedIds.length} barang terpilih?`
                : `Aksi ini tidak valid.`;

            if (this.title !== 'Delete Selected') {
                alert(confirmationText);
                return;
            }
            
            if (confirm(confirmationText)) {
                bulkForm.innerHTML = ''; 
                
                const csrfInput = document.createElement('input');
                csrfInput.type = 'hidden';
                csrfInput.name = '_token';
                csrfInput.value = '<?php echo e(csrf_token()); ?>';
                bulkForm.appendChild(csrfInput);

                checkedIds.forEach(id => {
                    const input = document.createElement('input');
                    input.type = 'hidden';
                    input.name = 'ids[]';
                    input.value = id;
                    bulkForm.appendChild(input);
                });
                
                bulkForm.action = action;
                bulkForm.submit();
            }
        });
    });
});
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\desapp\resources\views/admin/barang/index.blade.php ENDPATH**/ ?>