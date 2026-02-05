@props([
    'schema',
    'model' => null,
    'options' => []
])

@foreach($schema as $section)
    <h6 class="text-primary fw-bold mt-4">{{ $section['title'] }}</h6>
    <hr class="mt-1">
    <div class="row">
        @foreach($section['fields'] as $field)
            @php
                $componentName = 'forms.' . ($field['type'] ?? 'text') . '-input';
                $fieldOptions = [];
                if (isset($field['source'])) {
                    if ($field['source'] === 'jenisBarangs') {
                        $fieldOptions = $options['jenisBarangs'] ?? [];
                    } else {
                        // Assuming 'attributes.type' format
                        $sourceKey = explode('.', $field['source'])[1];
                        $fieldOptions = $options['attributes'][$sourceKey] ?? [];
                    }
                }
            @endphp
            <x-dynamic-component 
                :component="$componentName" 
                :field="$field" 
                :model="$model"
                :options="$fieldOptions"
            />
        @endforeach
    </div>
@endforeach
