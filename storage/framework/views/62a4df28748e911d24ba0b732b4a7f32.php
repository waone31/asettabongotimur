<?php $__env->startSection('title', 'Tambah Barang Baru'); ?>
<?php $__env->startSection('page-title', 'Tambah Barang Baru'); ?>

<?php $__env->startSection('content'); ?>
<div class="card">
    <div class="card-body">
        <form action="<?php echo e(route('admin.barang.store')); ?>" method="POST" enctype="multipart/form-data">
            <?php echo csrf_field(); ?>
            <?php echo $__env->make('admin.barang._form-page', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        </form>
    </div>
</div>


<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const schema = <?php echo json_encode($schema, 15, 512) ?>;
    const jenisAsetSelect = document.getElementById('jenis_aset');
    const conditionalFieldsContainer = document.getElementById('conditional_fields_container');

    // Create a map of all possible conditional fields for easy access
    const allConditionalFields = {};
    if (schema.conditional_fields) {
        for (const key in schema.conditional_fields) {
            schema.conditional_fields[key].forEach(field => {
                allConditionalFields[field.key] = true;
            });
        }
    }

    function updateConditionalFields(selectedJenis) {
        // First, hide all fields that are conditional
        for (const fieldKey in allConditionalFields) {
            const fieldDiv = document.querySelector(`[data-field-key="${fieldKey}"]`);
            if (fieldDiv) {
                fieldDiv.style.display = 'none';
            }
        }

        // Now, show the fields for the selected jenis_aset
        if (selectedJenis && schema.conditional_fields && schema.conditional_fields[selectedJenis]) {
            const fieldsToShow = schema.conditional_fields[selectedJenis];
            fieldsToShow.forEach(field => {
                const fieldDiv = document.querySelector(`[data-field-key="${field.key}"]`);
                if (fieldDiv) {
                    fieldDiv.style.display = ''; // Show the field
                }
            });
        }
    }

    jenisAsetSelect.addEventListener('change', function() {
        updateConditionalFields(this.value);
    });

    // Initial state on page load (for edit forms)
    updateConditionalFields(jenisAsetSelect.value);
});
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\desapp\resources\views/admin/barang/create.blade.php ENDPATH**/ ?>