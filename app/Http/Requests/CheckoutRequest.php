<?php

namespace App\Http\Requests;

use App\Models\Order;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CheckoutRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'address_id' => ['required', 'integer', Rule::exists('addresses', 'id')->where(fn ($query) => $query
                ->where('user_id', $this->user()->getKey())
                ->whereNull('deleted_at'))],
            'payment_method' => ['required', Rule::in([Order::PAYMENT_METHOD_COD])],
        ];
    }
}
