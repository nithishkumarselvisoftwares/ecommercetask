<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class ResetPasswordRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'otp' => ['required', 'digits:6'],
            'password' => ['required', 'confirmed', Password::min(8)->mixedCase()->numbers()],
        ];
    }

    public function messages(): array
    {
        return [
            'otp.required' => 'Please enter the verification code.',
            'otp.digits' => 'The verification code must contain exactly 6 digits.',
            'password.required' => 'Please choose a new password.',
            'password.confirmed' => 'Password confirmation does not match.',
        ];
    }
}
