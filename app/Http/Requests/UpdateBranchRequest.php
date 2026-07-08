<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateBranchRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [

            'company_id' => 'required|exists:companies,id',

            'branch_name_ar' => 'required|string|max:255',

            'branch_name_en' => 'nullable|string|max:255',

            'branch_code' => [
                'required',
                'string',
                'max:50',
                Rule::unique('branches')->ignore($this->branch),
            ],

            'commercial_register' => 'nullable|string|max:100',

            'tax_number' => 'nullable|string|max:100',

            'phone' => 'nullable|string|max:50',

            'mobile' => 'nullable|string|max:50',

            'email' => 'nullable|email|max:255',

            'country' => 'nullable|string|max:100',

            'state' => 'nullable|string|max:100',

            'city' => 'nullable|string|max:100',

            'address' => 'nullable|string',

            'latitude' => 'nullable|numeric',

            'longitude' => 'nullable|numeric',

            'is_main' => 'required|boolean',

            'is_active' => 'required|boolean',

        ];
    }
}