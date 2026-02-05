@props([
    'field',
    'model'
])

<div class="{{ $field['column'] ?? 'col-12' }}"
     @if(isset($field['show_when'])) data-capability="{{ $field['show_when'] }}" @endif>
    <div class="mb-3">
        <label for="{{ $field['name'] }}" class="form-label fw-semibold">
            {{ $field['label'] }}
            @if($field['required'] ?? false) <span class="text-danger">*</span> @endif
        </label>
        <input type="file"
               class="form-control"
               id="{{ $field['name'] }}"
               name="{{ $field['name'] }}"
               @if(isset($field['accept'])) accept="{{ $field['accept'] }}" @endif>
        
        @if($model && $model->{$field['name']})
            <div class="mt-2">
                <small>File saat ini:</small>
                <a href="{{ asset('storage/' . $model->{$field['name']}) }}" target="_blank">
                    Lihat file
                </a>
            </div>
        @endif
    </div>
</div>
