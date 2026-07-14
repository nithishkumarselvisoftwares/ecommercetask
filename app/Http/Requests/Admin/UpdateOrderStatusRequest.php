<?php
namespace App\Http\Requests\Admin;
use App\Models\OrderStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
class UpdateOrderStatusRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isSuperAdmin() === true;
    }
    public function rules(): array
    {
        return ['order_status_id' => ['required', Rule::in([OrderStatus::PENDING, OrderStatus::CONFIRMED, OrderStatus::PROCESSING, OrderStatus::SHIPPED, OrderStatus::DELIVERED, OrderStatus::CANCELLED])], 'cancellation_reason' => ['nullable', 'required_if:order_status_id,' . OrderStatus::CANCELLED, 'string', 'max:1000']];
    }
}
