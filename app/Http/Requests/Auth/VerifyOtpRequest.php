<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;

class VerifyOtpRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return ['otp' => ['required', 'digits:6']];
    }

    public function messages(): array
    {
        return [
            'otp.required' => 'Please enter the verification code.',
            'otp.digits' => 'The verification code must contain exactly 6 digits.',
        ];
    }
}
