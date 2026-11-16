<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'sku',
        'name',
        'brand',
        'model',
        'category_id',
        'location_id',
        'description',
        'stock',
        'minimum_stock',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'stock' => 'integer',
            'minimum_stock' => 'integer',
        ];
    }

    /**
     * Normalization for SKU (always stored in uppercase).
     */
    protected function sku(): Attribute
    {
        return Attribute::make(
            set: fn (?string $value) => $value ? strtoupper(trim($value)) : null,
        );
    }

    /**
     * Belongs to a Category.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Belongs to a Location.
     */
    public function location(): BelongsTo
    {
        return $this->belongsTo(Location::class);
    }

    /**
     * Has many Stock Movements.
     */
    public function movements(): HasMany
    {
        return $this->hasMany(StockMovement::class);
    }

    /**
     * Check if product is low stock (stock < minimum_stock).
     */
    public function isLowStock(): bool
    {
        return $this->stock < $this->minimum_stock;
    }

    /**
     * Check if product is out of stock (stock == 0).
     */
    public function isOutOfStock(): bool
    {
        return $this->stock === 0;
    }

    /**
     * Check if product can be deactivated (only allowed when stock is 0).
     */
    public function canBeDeactivated(): bool
    {
        return $this->stock === 0;
    }
}
