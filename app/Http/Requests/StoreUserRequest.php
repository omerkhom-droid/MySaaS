<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreUserRequest extends FormRequest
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
            'email' => 'required|email|max:255|unique:users,email',

            'password' => 'required|string|min:5|confirmed',

            'role' => 'required|exists:roles,name',

            'is_active' => 'required|boolean',
        ];
    }
}