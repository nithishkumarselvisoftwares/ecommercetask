<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateCustomerRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isSuperAdmin() === true;
    }

    public function rules(): array
    {
        $user = $this->route('customer');

        return [
            'name' => ['nullable', 'string', 'max:50'],
            'email' => ['required', 'email', 'max:70', Rule::unique('users', 'email')->ignore($user)],
            'phone_number' => ['nullable', 'string', 'max:20', Rule::unique('users', 'phone_number')->ignore($user)],
            'account_status' => ['required', 'in:active,inactive'],
        ];
    }
}
