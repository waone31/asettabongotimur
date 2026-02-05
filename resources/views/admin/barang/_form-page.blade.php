@if ($errors->any())
    <div class="alert alert-danger" id="error-container">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

@php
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
@endphp

<div class="row">
    {{-- Render Base Fields --}}
    @foreach($schema['fields'] as $field)
        @php render_field($field, $barang, $schema); @endphp
    @endforeach
</div>

<div class="row" id="conditional_fields_container">
    {{-- Render Conditional Fields --}}
    @foreach($schema['conditional_fields'] as $condition => $fields)
        @foreach($fields as $field)
            @php render_field($field, $barang, $schema); @endphp
        @endforeach
    @endforeach
</div>


<div class="mt-4">
    <button type="submit" class="btn btn-primary px-4">Simpan Data</button>
    <a href="{{ route('admin.barang.index') }}" class="btn btn-secondary px-4">Batal</a>
</div>