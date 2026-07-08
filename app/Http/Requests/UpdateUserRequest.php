<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'company_id' => 'required|exists:companies,id',
            'branch_id'  => 'required|exists:branches,id',

            'name'  => 'required|string|max:255',

            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($this->user),
            ],

            'password' => 'nullable|string|min:5|confirmed',

            'role' => 'required|exists:roles,name',

            'is_active' => 'required|boolean',
        ];
    }
}