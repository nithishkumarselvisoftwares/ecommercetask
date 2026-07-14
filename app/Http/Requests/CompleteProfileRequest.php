<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CompleteProfileRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        if (! filled($this->user()->phone_number)) {
            $countryCode = (string) $this->input('country_code', '+91');
            $phoneNumber = preg_replace('/\D+/', '', (string) $this->input('phone_number'));

            $this->merge([
                'country_code' => $countryCode,
                'phone_number' => $phoneNumber ? $countryCode.$phoneNumber : null,
            ]);
        }

        if (! $this->user()->addresses()->exists()) {
            $addressCountryCode = (string) $this->input('address_country_code', '+91');
            $addressPhone = preg_replace('/\D+/', '', (string) $this->input('address_phone_number'));
            $secondaryPhone = preg_replace('/\D+/', '', (string) $this->input('secondary_phone_number'));

            $this->merge([
                'address_country_code' => $addressCountryCode,
                'address_phone_number' => $addressPhone ? $addressCountryCode.$addressPhone : null,
                'secondary_phone_number' => $secondaryPhone ? $addressCountryCode.$secondaryPhone : null,
            ]);
        }
    }

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $needsName = ! filled($this->user()->name);
        $needsPhone = ! filled($this->user()->phone_number);
        $needsAddress = ! $this->user()->addresses()->exists();

        return [
            'name' => [Rule::requiredIf($needsName), 'nullable', 'string', 'max:50'],
            'country_code' => [Rule::requiredIf($needsPhone), 'nullable', 'in:+1,+44,+91,+971,+234'],
            'phone_number' => [Rule::requiredIf($needsPhone), 'nullable', 'string', 'max:20', Rule::unique('users', 'phone_number')->ignore($this->user())],
            'address_name' => [Rule::requiredIf($needsAddress), 'nullable', 'string', 'max:100'],
            'address_country_code' => [Rule::requiredIf($needsAddress), 'nullable', 'in:+1,+44,+91,+971,+234'],
            'address_phone_number' => [Rule::requiredIf($needsAddress), 'nullable', 'regex:/^[0-9+\- ]{8,20}$/'],
            'secondary_phone_number' => ['nullable', 'regex:/^[0-9+\- ]{8,20}$/', 'different:address_phone_number'],
            'address_line_1' => [Rule::requiredIf($needsAddress), 'nullable', 'string', 'max:255'],
            'address_line_2' => ['nullable', 'string', 'max:255'],
            'city' => [Rule::requiredIf($needsAddress), 'nullable', 'string', 'max:100'],
            'state' => [Rule::requiredIf($needsAddress), 'nullable', 'string', 'max:100'],
            'pincode' => [Rule::requiredIf($needsAddress), 'nullable', 'regex:/^[A-Za-z0-9 -]{4,20}$/'],
        ];
    }
}
