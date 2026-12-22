<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Product extends Model
{
    /**
     * @var list<string>
     */
    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'description',
        'image_path',
        'price',
        'discount_price',
        'stock_qty',
        'min_stock_qty',
        'is_active',
    ];

    /**
     * @var list<string>
     */
    protected $appends = [
        'image_url',
        'in_stock',
        'availability_status',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'category_id' => 'integer',
            'price' => 'decimal:2',
            'discount_price' => 'decimal:2',
            'stock_qty' => 'integer',
            'min_stock_qty' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function inventoryAdjustments(): HasMany
    {
        return $this->hasMany(InventoryAdjustment::class);
    }

    protected function imageUrl(): Attribute
    {
        return Attribute::get(function (): ?string {
            if (empty($this->image_path)) {
                return null;
            }

            if (str_starts_with($this->image_path, 'http://') || str_starts_with($this->image_path, 'https://')) {
                return $this->image_path;
            }

            if (str_starts_with($this->image_path, 'image/')) {
                return asset($this->image_path);
            }

            return asset('storage/' . ltrim($this->image_path, '/'));
        });
    }

    protected function inStock(): Attribute
    {
        return Attribute::get(fn (): bool => $this->stock_qty > 0);
    }

    protected function availabilityStatus(): Attribute
    {
        return Attribute::get(function (): string {
            if ($this->stock_qty <= 0) {
                return 'out_of_stock';
            }

            if ($this->stock_qty <= $this->min_stock_qty) {
                return 'low_stock';
            }

            return 'in_stock';
        });
    }
}
