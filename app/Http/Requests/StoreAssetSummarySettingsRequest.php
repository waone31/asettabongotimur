<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreAssetSummarySettingsRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'summary_items' => 'required|array',
            'summary_items.*.id' => 'required|string',
            'summary_items.*.label' => 'required|string|max:100',
            'summary_items.*.visible' => 'nullable|boolean',
            'summary_items.*.order' => 'required|integer',
        ];
    }
}