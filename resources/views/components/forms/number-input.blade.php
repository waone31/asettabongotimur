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
        <div class="input-group">
            @if(isset($field['prefix']))
                <span class="input-group-text">{{ $field['prefix'] }}</span>
            @endif
            <input type="number"
                   class="form-control"
                   id="{{ $field['name'] }}"
                   name="{{ $field['name'] }}"
                   value="{{ old($field['name'], $model->{$field['name']} ?? 0) }}"
                   @if($field['required'] ?? false) required @endif>
        </div>
    </div>
</div>
