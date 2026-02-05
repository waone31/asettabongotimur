<?php $__env->startSection('title', 'Manajemen Beranda'); ?>
<?php $__env->startSection('page-title', 'Manajemen Beranda'); ?>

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

<!-- Tab Navigation -->
<ul class="nav nav-tabs nav-pills" id="myTab" role="tablist">
    <li class="nav-item" role="presentation">
        <button class="nav-link active" id="hero-tab" data-bs-toggle="tab" data-bs-target="#hero-tab-pane" type="button" role="tab">Hero Section</button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link" id="vm-tab" data-bs-toggle="tab" data-bs-target="#vm-tab-pane" type="button" role="tab">Visi & Misi</button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link" id="identity-tab" data-bs-toggle="tab" data-bs-target="#identity-tab-pane" type="button" role="tab">Identitas Desa</button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link" id="logo-tab" data-bs-toggle="tab" data-bs-target="#logo-tab-pane" type="button" role="tab">Logo Desa</button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link" id="asset-summary-tab" data-bs-toggle="tab" data-bs-target="#asset-summary-tab-pane" type="button" role="tab">Ringkasan Aset</button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link" id="officials-tab" data-bs-toggle="tab" data-bs-target="#officials-tab-pane" type="button" role="tab">Aparat Desa</button>
    </li>
</ul>

<!-- Tab Content -->
<div class="tab-content" id="myTabContent">
    <div class="tab-pane fade show active" id="hero-tab-pane" role="tabpanel">
        <?php echo $__env->make('admin.pages.partials._hero-section-form', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    </div>
    <div class="tab-pane fade" id="vm-tab-pane" role="tabpanel">
        <?php echo $__env->make('admin.pages.partials._vision-mission-form', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    </div>
    <div class="tab-pane fade" id="identity-tab-pane" role="tabpanel">
        <?php echo $__env->make('admin.pages.partials._identity-form', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    </div>
    <div class="tab-pane fade" id="logo-tab-pane" role="tabpanel">
        <?php echo $__env->make('admin.pages.partials._logo-form', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    </div>
    <div class="tab-pane fade" id="asset-summary-tab-pane" role="tabpanel">
        <?php echo $__env->make('admin.pages.partials._asset-summary-form', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    </div>
    <div class="tab-pane fade" id="officials-tab-pane" role="tabpanel">
        <?php echo $__env->make('admin.pages.partials._officials-list', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    </div>
</div>

<!-- Modal for Add/Edit Official -->
<div class="modal fade" id="officialModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="officialModalLabel">Tambah Aparat Desa</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="officialForm" method="POST" enctype="multipart/form-data">
                <?php echo csrf_field(); ?>
                <div id="official-method-field"></div>
                <div class="modal-body">
                    <div id="error-container" class="d-none alert alert-danger"></div>
                    <div class="mb-3">
                        <label for="official_name" class="form-label">Nama Lengkap</label>
                        <input type="text" name="name" id="official_name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label for="official_position" class="form-label">Jabatan</label>
                        <input type="text" name="position" id="official_position" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label for="image" class="form-label">Foto</label>
                        <input type="file" name="image" class="form-control" accept="image/*">
                        <small class="text-secondary">Kosongkan jika tidak ingin mengubah foto.</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script src="https://cdn.jsdelivr.net/npm/sortablejs@latest/Sortable.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const officialModalEl = document.getElementById('officialModal');
    const officialModal = new bootstrap.Modal(officialModalEl);
    const officialModalLabel = document.getElementById('officialModalLabel');
    const officialForm = document.getElementById('officialForm');
    const officialMethodField = document.getElementById('official-method-field');
    const errorContainer = document.getElementById('error-container');
    
    // --- Form Submission via AJAX ---
    officialForm.addEventListener('submit', function(e) {
        e.preventDefault();
        const formData = new FormData(this);
        const action = this.action;
        const submitButton = this.querySelector('button[type="submit"]');
        submitButton.disabled = true;
        submitButton.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Menyimpan...';
        errorContainer.classList.add('d-none');
        errorContainer.innerHTML = '';

        fetch(action, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>',
                'Accept': 'application/json',
            },
            body: formData,
        })
        .then(response => {
            if (response.status === 422) { // Validation error
                return response.json().then(data => {
                    const errors = data.errors;
                    let errorHtml = '<ul>';
                    for (const key in errors) {
                        errorHtml += `<li>${errors[key][0]}</li>`;
                    }
                    errorHtml += '</ul>';
                    errorContainer.innerHTML = errorHtml;
                    errorContainer.classList.remove('d-none');
                });
            }
            if (!response.ok) {
                throw new Error('Terjadi kesalahan pada server.');
            }
            return response.json();
        })
        .then(data => {
            if (data && data.success) {
                officialModal.hide();
                window.location.reload(); // Reload to see changes
            }
        })
        .catch(error => {
            console.error('Submission error:', error);
            errorContainer.innerHTML = 'Gagal menyimpan data. Silakan coba lagi.';
            errorContainer.classList.remove('d-none');
        })
        .finally(() => {
            submitButton.disabled = false;
            submitButton.innerHTML = 'Simpan';
        });
    });


    // Handle Add Button
    document.getElementById('btn-add-official').addEventListener('click', function() {
        officialForm.reset();
        officialForm.action = "<?php echo e(route('admin.pages.village-officials.store')); ?>";
        officialMethodField.innerHTML = "";
        errorContainer.classList.add('d-none');
        officialModalLabel.textContent = "Tambah Aparat Desa";
        officialModal.show();
    });

    // Handle Edit Buttons
    document.querySelectorAll('.btn-edit-official').forEach(button => {
        button.addEventListener('click', function() {
            const officialData = JSON.parse(this.dataset.official);
            officialForm.reset();
            officialForm.action = `<?php echo e(url(env('ADMIN_PATH', '/admin'))); ?>/pages/village-officials/${officialData.id}`;
            officialMethodField.innerHTML = '<input type="hidden" name="_method" value="PUT">';
            errorContainer.classList.add('d-none');
            officialModalLabel.textContent = "Edit Aparat Desa";
            document.getElementById('official_name').value = officialData.name;
            document.getElementById('official_position').value = officialData.position;
            officialModal.show();
        });
    });

    // Sortable list for officials
    const sortableList = document.getElementById('officials-list');
    if (sortableList) {
        const sortable = new Sortable(sortableList, {
            animation: 150,
            handle: '.bi-grip-vertical',
        });

        // Save sort order
        document.getElementById('save-order-btn').addEventListener('click', function() {
            const order = Array.from(sortableList.children).map(item => item.dataset.id);
            
            fetch("<?php echo e(route('admin.pages.village-officials.reorder')); ?>", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>'
                },
                body: JSON.stringify({ order: order })
            })
            .then(response => response.json())
            .then(data => {
                if(data.success) {
                    alert('Urutan berhasil disimpan!');
                    window.location.reload();
                } else {
                    alert('Gagal menyimpan urutan.');
                }
            });
        });
    }

    // Sortable list for asset summary
    const assetSummaryList = document.getElementById('asset-summary-list');
    if (assetSummaryList) {
        new Sortable(assetSummaryList, {
            animation: 150,
            handle: '.bi-grip-vertical',
            onEnd: function (evt) {
                // Update order input values after drag-and-drop
                Array.from(assetSummaryList.children).forEach((item, index) => {
                    item.querySelector(`input[name$="[order]"]`).value = index;
                });
            },
        });
    }
});
</script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\desapp\resources\views/admin/pages/homepage-manager.blade.php ENDPATH**/ ?>