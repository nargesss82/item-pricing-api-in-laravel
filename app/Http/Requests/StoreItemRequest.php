<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreItemRequest extends FormRequest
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
            'item_name' => 'required|string|max:255|unique:items',
            'price'     => 'required|integer|min:0',
        ];
    }

    public function messages(): array
    {
        return [
            'item_name.required' => 'Item name is required.',
            'item_name.string'   => 'Item name must be a string.',
            'item_name.max'      => 'Item name cannot exceed 255 characters.',
            'price.required'     => 'Price is required.',
            'price.integer'      => 'Price must be an integer.',
            'price.min'          => 'Price must be at least 0.',
            'item_name.unique'   => 'Item name already exists.',
        ];
    }
}
