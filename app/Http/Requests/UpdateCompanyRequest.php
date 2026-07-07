<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateCompanyRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [

            'subscription_id' => 'required|exists:subscriptions,id',

            'company_name_ar' => 'required|string|max:255',

            'company_name_en' => 'nullable|string|max:255',

            'company_code' => [
                'required',
                'string',
                'max:50',
                Rule::unique('companies')->ignore($this->company),
            ],

            'commercial_register' => 'nullable|string|max:100',

            'tax_number' => 'nullable|string|max:100',

            'phone' => 'nullable|string|max:50',

            'mobile' => 'nullable|string|max:50',

            'email' => 'nullable|email|max:255',

            'website' => 'nullable|max:255',

            'country' => 'nullable|string|max:100',

            'state' => 'nullable|string|max:100',

            'city' => 'nullable|string|max:100',

            'address' => 'nullable|string',

            'subscription_start' => 'nullable|date',

            'subscription_end' => 'nullable|date|after_or_equal:subscription_start',

            'is_active' => 'required|boolean',

        ];
    }
}