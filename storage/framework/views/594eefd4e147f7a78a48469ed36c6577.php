<div class="row mt-4">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0 fw-bold">Pengaturan Identitas Desa</h5>
            </div>
            <div class="card-body">
                <form action="<?php echo e(route('admin.pages.homepageManager.storeIdentity')); ?>" method="POST">
                    <?php echo csrf_field(); ?>
                    <div class="mb-3">
                        <label for="nama_desa" class="form-label fw-semibold">Nama Desa</label>
                        <input type="text" class="form-control" name="nama_desa" id="nama_desa" value="<?php echo e(old('nama_desa', $identityData['nama_desa'] ?? '')); ?>">
                    </div>
                    <div class="mb-3">
                        <label for="alamat" class="form-label fw-semibold">Alamat</label>
                        <input type="text" class="form-control" name="alamat" id="alamat" value="<?php echo e(old('alamat', $identityData['alamat'] ?? '')); ?>">
                    </div>
                    <div class="mb-3">
                        <label for="nama_kepala_desa" class="form-label fw-semibold">Nama Kepala Desa</label>
                        <input type="text" class="form-control" name="nama_kepala_desa" id="nama_kepala_desa" value="<?php echo e(old('nama_kepala_desa', $identityData['nama_kepala_desa'] ?? '')); ?>">
                    </div>
                    <div class="mt-3 text-end">
                        <button type="submit" class="btn btn-primary">Simpan Identitas Desa</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?php /**PATH C:\laragon\www\desapp\resources\views/admin/pages/partials/_identity-form.blade.php ENDPATH**/ ?>