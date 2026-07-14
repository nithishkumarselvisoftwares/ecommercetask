<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CancelOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->route('order')?->user_id === $this->user()?->getKey();
    }

    public function rules(): array
    {
        return [
            'cancellation_reason' => ['required', 'string', 'min:5', 'max:1000'],
        ];
    }

    public function messages(): array
    {
        return [
            'cancellation_reason.required' => 'Please tell us why you are cancelling this order.',
            'cancellation_reason.min' => 'Please enter at least 5 characters for the cancellation reason.',
        ];
    }
}
