<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderItem extends Model
{
    protected $fillable = [
        'order_id',
        'product_id',
        'quantity',
        'sale_unit',
        'pages_per_book',
        'price',
        'buy_price',
    ];

    protected function casts(): array
    {
        return [
            'quantity' => 'integer',
            'pages_per_book' => 'integer',
            'price' => 'decimal:2',
            'buy_price' => 'decimal:2',
        ];
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Calculate the line total using the saved price snapshot.
     */
    public function getSubtotalAttribute(): float
    {
        return round(
            (float) $this->price * $this->quantity,
            2
        );
    }
}
