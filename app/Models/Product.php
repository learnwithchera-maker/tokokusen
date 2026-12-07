<?php

namespace App\Models;

use Database\Factories\ProductFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'category_id',
    'wood_type_id',
    'name',
    'slug',
    'description',
    'image_path',
    'default_height_cm',
    'default_width_cm',
    'stock',
    'min_stock_threshold',
    'is_active',
])]
class Product extends Model
{
    /** @use HasFactory<ProductFactory> */
    use HasFactory;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'default_height_cm' => 'integer',
            'default_width_cm' => 'integer',
            'stock' => 'integer',
            'min_stock_threshold' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Get the category that owns the product.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Get the wood type for this product.
     */
    public function woodType(): BelongsTo
    {
        return $this->belongsTo(WoodType::class);
    }

    /**
     * Get orders that selected this template design.
     */
    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    /**
     * Get machine-friendly stock status key.
     */
    public function getStockStatusAttribute(): string
    {
        if ($this->stock <= 0) {
            return 'habis';
        }

        if ($this->stock <= $this->min_stock_threshold) {
            return 'terbatas';
        }

        return 'tersedia';
    }

    /**
     * Get Indonesian stock status label.
     */
    public function getStockStatusLabelAttribute(): string
    {
        return match ($this->stock_status) {
            'habis' => 'Habis',
            'terbatas' => 'Stok terbatas',
            default => 'Tersedia',
        };
    }

    /**
     * Get effective price per m2 from linked wood type.
     */
    public function getPricePerM2Attribute(): int
    {
        return (int) ($this->woodType?->price_per_m2 ?? 0);
    }

    /**
     * Get formatted price per m2 in Rupiah.
     */
    public function getFormattedPriceAttribute(): string
    {
        return 'Rp '.number_format($this->price_per_m2, 0, ',', '.').'/m²';
    }

    /**
     * Get public storage URL for product image.
     */
    public function getImageUrlAttribute(): ?string
    {
        if (! $this->image_path) {
            return null;
        }

        return '/storage/'.ltrim($this->image_path, '/');
    }
}
