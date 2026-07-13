<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Cart extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
    ];

    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
            'deleted_at' => 'datetime',
        ];
    }


    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }


    public function items(): HasMany
    {
        return $this->hasMany(CartItem::class);
    }


    public function getTotalQuantityAttribute(): int
    {
        return (int) $this->items()->sum('quantity');
    }

 
    public function getSubtotalAttribute(): string
    {
        $subtotal = $this->items()
            ->join(
                'products',
                'products.id',
                '=',
                'cart_items.product_id'
            )
            ->sumRaw('cart_items.quantity * products.price');

        return number_format((float) $subtotal, 2, '.', '');
    }
}