<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\RoleEnum;

class StoreCommissionRequest extends FormRequest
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
     */
    public function rules(): array
    {
        return [
            'role' => 'nullable|string|in:' . implode(',', array_column(RoleEnum::cases(), 'value')).'|unique:commissions,role',
            'user_id' => 'nullable|exists:users,id|unique:commissions,user_id',
            'commission_percentage' => 'required|numeric|min:0|max:100',
        ];
    }


    protected function prepareForValidation()
    {
        $this->merge([
            'role' => $this->input('role') ?: null,
            'user_id' => $this->input('user_id') ?: null,
        ]);
    }

    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            if (empty($this->role) && empty($this->user_id)) {
                $validator->errors()->add('role', 'At least role or user_id must be provided.');
                $validator->errors()->add('user_id', 'At least role or user_id must be provided.');
            }
        });
    }
}
