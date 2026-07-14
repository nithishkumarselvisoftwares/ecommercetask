<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Order extends Model
{
    use HasFactory, SoftDeletes;

    public const PAYMENT_METHOD_COD = 'cod';

    public const PAYMENT_STATUS_PAID = 'paid';

    public const PAYMENT_STATUS_UNPAID = 'unpaid';

    protected $fillable = [
        'order_number',
        'user_id',
        'address_id',
        'subtotal',
        'shipping_charges',
        'tax_amount',
        'total_amount',
        'payment_method',
        'payment_status',
        'order_status_id',
        'cancellation_reason',
        'cancelled_at',
    ];

    protected function casts(): array
    {
        return [
            'subtotal' => 'decimal:2',
            'shipping_charges' => 'decimal:2',
            'tax_amount' => 'decimal:2',
            'total_amount' => 'decimal:2',
            'cancelled_at' => 'datetime',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
            'deleted_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class)
            ->withTrashed();
    }

    public function address(): BelongsTo
    {
        return $this->belongsTo(Address::class)
            ->withTrashed();
    }

    public function orderStatus(): BelongsTo
    {
        return $this->belongsTo(
            OrderStatus::class,
            'order_status_id'
        );
    }

    public function descriptions(): HasMany
    {
        return $this->hasMany(OrderDescription::class);
    }

    public function isPaid(): bool
    {
        return $this->payment_status === self::PAYMENT_STATUS_PAID;
    }

    public function isCancelled(): bool
    {
        return $this->orderStatus?->status
            === OrderStatus::STATUS_CANCELLED;
    }

    public function canBeCancelledByCustomer(): bool
    {
        return $this->payment_status === self::PAYMENT_STATUS_UNPAID
            && in_array($this->order_status_id, [OrderStatus::PENDING, OrderStatus::CONFIRMED], true);
    }
}
