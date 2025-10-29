<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CalculateItemPercentageRequest extends FormRequest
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
            'items' => 'required|array|min:1',
            'items.*.item_id' => 'required|integer|exists:items,id',
            'items.*.percentages' => 'required|array|min:1',
            'items.*.percentages.*' => 'numeric|min:0|max:100',
        ];
    }

    public function messages(): array
    {
        return [
            'items.required' => 'Items array is required.',
            'items.array' => 'Items must be an array.',
            'items.*.item_id.required' => 'Item ID is required.',
            'items.*.item_id.integer' => 'Item ID must be an integer.',
            'items.*.item_id.exists' => 'Item ID does not exist.',
            'items.*.percentages.required' => 'Percentages are required.',
            'items.*.percentages.array' => 'Percentages must be an array.',
            'items.*.percentages.*.numeric' => 'Each percentage must be numeric.',
            'items.*.percentages.*.min' => 'Percentage must be at least 0.',
            'items.*.percentages.*.max' => 'Percentage cannot exceed 100.',
        ];
    }
}
