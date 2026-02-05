@props([
    'field',
    'model'
])

<div class="{{ $field['column'] ?? 'col-12' }}" 
     @if(isset($field['show_when'])) data-capability="{{ $field['show_when'] }}" @endif>
    <div class="mb-3 form-check form-switch">
        <input class="form-check-input"
               type="checkbox"
               role="switch"
               id="{{ $field['name'] }}"
               name="{{ $field['name'] }}"
               value="1"
               {{ old($field['name'], $model->{$field['name']} ?? false) ? 'checked' : '' }}>
        <label class="form-check-label" for="{{ $field['name'] }}">
            {{ $field['label'] }}
        </label>
    </div>
</div>
