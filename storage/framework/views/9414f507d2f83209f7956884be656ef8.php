<?php if($errors->any()): ?>
    <div class="alert alert-danger" id="error-container">
        <ul class="mb-0">
            <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <li><?php echo e($error); ?></li>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </ul>
    </div>
<?php endif; ?>

<?php
if (!function_exists('render_field')) {
    function render_field($field, $barang, $schema) {
        $key = $field['key'];
        $label = $field['label'];
        $type = $field['type'];
        $value = old($key, $barang->{$key} ?? '');
        $required = $field['required'] ?? false;
        $options = [];

        if ($type === 'select') {
            if (isset($field['source'])) {
                $sourcePath = explode('.', $field['source']);
                $options = $schema[$sourcePath[0]][$sourcePath[1]] ?? [];
            } elseif (isset($field['options'])) {
                $options = $field['options'];
            }
        }

        $requiredAttr = $required ? 'required' : '';
        $requiredSpan = $required ? '<span class="text-danger">*</span>' : '';

        $inputField = '';
        switch ($type) {
            case 'select':
                $selectOptions = '';
                foreach ($options as $optionValue) {
                    $selected = ($value == $optionValue) ? 'selected' : '';
                    $selectOptions .= "<option value=\"{$optionValue}\" {$selected}>{$optionValue}</option>";
                }
                $inputField = <<<HTML
                    <select class="form-select" id="{$key}" name="{$key}" {$requiredAttr}>
                        <option value="">Pilih {$label}...</option>
                        {$selectOptions}
                    </select>
                HTML;
                break;

            case 'file':
                $fileInput = '';
                if ($barang->{$key}) {
                    $fileUrl = asset('storage/' . $barang->{$key});
                    $fileInput = "<div class=\"mt-2\"><img src=\"{$fileUrl}\" alt=\"Foto\" width=\"100\"></div>";
                }
                $inputField = <<<HTML
                    <input type="file" class="form-control" id="{$key}" name="{$key}">
                    {$fileInput}
                HTML;
                break;

            case 'currency':
                $inputField = <<<HTML
                    <div class="input-group">
                        <span class="input-group-text">Rp</span>
                        <input type="number" class="form-control" id="{$key}" name="{$key}" value="{$value}" {$requiredAttr}>
                    </div>
                HTML;
                break;

            default:
                $inputField = <<<HTML
                    <input type="{$type}" class="form-control" id="{$key}" name="{$key}" value="{$value}" {$requiredAttr}>
                HTML;
                break;
        }

        echo <<<HTML
        <div class="col-md-6 field-container" data-field-key="{$key}">
            <div class="mb-3">
                <label for="{$key}" class="form-label fw-semibold">
                    {$label}
                    {$requiredSpan}
                </label>
                {$inputField}
            </div>
        </div>
        HTML;
    }
}
?>

<div class="row">
    
    <?php $__currentLoopData = $schema['fields']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $field): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <?php render_field($field, $barang, $schema); ?>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>

<div class="row" id="conditional_fields_container">
    
    <?php $__currentLoopData = $schema['conditional_fields']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $condition => $fields): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <?php $__currentLoopData = $fields; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $field): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php render_field($field, $barang, $schema); ?>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>


<div class="mt-4">
    <button type="submit" class="btn btn-primary px-4">Simpan Data</button>
    <a href="<?php echo e(route('admin.barang.index')); ?>" class="btn btn-secondary px-4">Batal</a>
</div><?php /**PATH C:\laragon\www\desapp\resources\views/admin/barang/_form-page.blade.php ENDPATH**/ ?>