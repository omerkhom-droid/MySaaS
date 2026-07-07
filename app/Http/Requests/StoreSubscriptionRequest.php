<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreSubscriptionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [

            'name' => 'required|string|max:255|unique:subscriptions,name',

            'type' => 'required|in:trial,monthly,quarterly,half_yearly,yearly,lifetime',

            'price' => 'required|numeric|min:0',

            'companies_count' => 'required|integer|min:1',

            'branches_count' => 'required|integer|min:1',

            'users_count' => 'required|integer|min:1',

            'is_active' => 'required|boolean',

            'notes' => 'nullable|string|max:1000',

        ];
    }

    public function messages(): array
    {
        return [

            'name.required' => 'اسم الاشتراك مطلوب.',

            'name.unique' => 'اسم الاشتراك موجود مسبقاً.',

            'type.required' => 'نوع الاشتراك مطلوب.',

        ];
    }
}