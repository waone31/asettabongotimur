@extends('layouts.admin')

@section('title', 'Edit Barang')
@section('page-title', 'Edit Barang')

@section('content')
<div class="card">
    <div class="card-body">
        <form action="{{ route('admin.barang.update', $barang->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            @include('admin.barang._form-page')
        </form>
    </div>
</div>


@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const schema = @json($schema);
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
@endpush
