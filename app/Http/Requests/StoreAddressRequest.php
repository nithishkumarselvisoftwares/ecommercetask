<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreAddressRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        $countryCode = (string) $this->input('country_code', '+91');
        $phoneNumber = preg_replace('/\D+/', '', (string) $this->input('phone_number'));
        $secondaryPhone = preg_replace('/\D+/', '', (string) $this->input('secondary_phone_number'));

        $this->merge([
            'country_code' => $countryCode,
            'phone_number' => $countryCode.$phoneNumber,
            'secondary_phone_number' => $secondaryPhone ? $countryCode.$secondaryPhone : null,
        ]);
    }

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:100'],
            'country_code' => ['required', 'string', 'in:+1,+44,+91,+971,+234'],
            'phone_number' => ['required', 'regex:/^[0-9+\- ]{8,20}$/'],
            'secondary_phone_number' => ['nullable', 'regex:/^[0-9+\- ]{8,20}$/', 'different:phone_number'],
            'address_line_1' => ['required', 'string', 'max:255'],
            'address_line_2' => ['nullable', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:100'],
            'state' => ['required', 'string', 'max:100'],
            'pincode' => ['required', 'regex:/^[A-Za-z0-9 -]{4,20}$/'],
        ];
    }
}
