<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class OrderStatus extends Model
{
    use HasFactory;

    public const PENDING = 1;

    public const CONFIRMED = 2;

    public const PROCESSING = 3;

    public const SHIPPED = 4;

    public const DELIVERED = 5;

    public const CANCELLED = 6;

    public const STATUS_PENDING = 'pending';

    public const STATUS_CONFIRMED = 'confirmed';

    public const STATUS_PROCESSING = 'processing';

    public const STATUS_SHIPPED = 'shipped';

    public const STATUS_DELIVERED = 'delivered';

    public const STATUS_CANCELLED = 'cancelled';

    protected $fillable = [
        'status',
    ];

    public function orders(): HasMany
    {
        return $this->hasMany(
            Order::class,
            'order_status_id'
        );
    }
}
