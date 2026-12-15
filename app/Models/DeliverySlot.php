<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DeliverySlot extends Model
{
    /**
     * @var list<string>
     */
    protected $fillable = [
        'date',
        'start_time',
        'end_time',
        'max_capacity',
        'booked_count',
        'is_active',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'date' => 'date:Y-m-d',
            'max_capacity' => 'integer',
            'booked_count' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function scopeAvailable(Builder $query): Builder
    {
        return $query
            ->where('is_active', true)
            ->whereDate('date', '>=', now()->toDateString())
            ->whereColumn('booked_count', '<', 'max_capacity');
    }

    public function hasCapacity(): bool
    {
        return $this->is_active && $this->booked_count < $this->max_capacity;
    }
}

