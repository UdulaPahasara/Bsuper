<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Models\DeliverySlot;
use Illuminate\Database\Eloquent\Collection;

class DeliverySlotRepository
{
    /**
     * @return Collection<int, DeliverySlot>
     */
    public function getAvailable(): Collection
    {
        return DeliverySlot::query()
            ->available()
            ->orderBy('date')
            ->orderBy('start_time')
            ->get();
    }

    public function findForUpdate(int $id): ?DeliverySlot
    {
        return DeliverySlot::query()
            ->lockForUpdate()
            ->find($id);
    }

    public function incrementBookedCount(DeliverySlot $slot): void
    {
        $slot->increment('booked_count');
    }

    public function decrementBookedCount(DeliverySlot $slot): void
    {
        if ($slot->booked_count > 0) {
            $slot->decrement('booked_count');
        }
    }
}

