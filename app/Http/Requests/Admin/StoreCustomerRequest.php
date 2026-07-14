<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreCustomerRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isSuperAdmin() === true;
    }

    public function rules(): array
    {
        return [
            'name' => ['nullable', 'string', 'max:50'],
            'email' => ['required', 'email', 'max:70', Rule::unique('users', 'email')->whereNull('deleted_at')],
            'phone_number' => ['nullable', 'string', 'max:20', Rule::unique('users', 'phone_number')->whereNull('deleted_at')],
        ];
    }
}
