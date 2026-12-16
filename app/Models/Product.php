<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'description',
        'buy_price',
        'selling_price',
        'has_pages',
        'pages_per_book',
        'stock_type',
        'stock_quantity',
        'has_serial',
        'track_serials',
        'serial_start',
        'serial_end',
        'current_serial',
        'status',
        'created_by',
        'updated_by',
    ];

    protected function casts(): array
    {
        return [
            'buy_price' => 'decimal:2',
            'selling_price' => 'decimal:2',
            'has_pages' => 'boolean',
            'pages_per_book' => 'integer',
            'stock_quantity' => 'integer',
            'has_serial' => 'boolean',
            'track_serials' => 'boolean',
            'serial_start' => 'integer',
            'serial_end' => 'integer',
            'current_serial' => 'integer',
        ];
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function orderSerials(): HasMany
    {
        return $this->hasMany(OrderSerial::class);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', 'active');
    }

    /**
     * Get the price of one page.
     */
    public function pagePrice(): float
    {
        return (float) $this->selling_price;
    }

    /**
     * Calculate the price of one complete book.
     */
    public function bookPrice(): float
    {
        if (! $this->has_pages || ! $this->pages_per_book) {
            return $this->pagePrice();
        }

        return round(
            $this->pagePrice() * $this->pages_per_book,
            2
        );
    }

    /**
     * Get price according to selected sale unit.
     */
    public function priceFor(string $saleUnit): float
    {
        return match ($saleUnit) {
            'book' => $this->bookPrice(),
            'page' => $this->pagePrice(),
            default => $this->pagePrice(),
        };
    }

    /**
     * Check whether the product supports book/page sales.
     */
    public function supportsBookPageSales(): bool
    {
        return $this->has_pages
            && $this->pages_per_book > 0;
    }
}
