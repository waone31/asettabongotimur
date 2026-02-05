@props([
    'field',
    'model',
    'options'
])

<div class="{{ $field['column'] ?? 'col-12' }}" 
     @if(isset($field['show_when'])) data-capability="{{ $field['show_when'] }}" @endif>
    <div class="mb-3">
        <label for="{{ $field['name'] }}" class="form-label fw-semibold">
            {{ $field['label'] }}
            @if($field['required'] ?? false) <span class="text-danger">*</span> @endif
        </label>
        <select class="form-select"
                id="{{ $field['name'] }}"
                name="{{ $field['name'] }}"
                @if($field['required'] ?? false) required @endif>
            <option value="">Pilih {{ $field['label'] }}...</option>
            @foreach($options as $option)
                <option value="{{ $option->id ?? $option->value }}" 
                        {{ old($field['name'], $model->{$field['name']} ?? '') == ($option->id ?? $option->value) ? 'selected' : '' }}>
                    {{ $option->label ?? $option->value }}
                </option>
            @endforeach
        </select>
    </div>
</div>
