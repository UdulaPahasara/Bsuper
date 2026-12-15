<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\DeliverySlot;
use App\Repositories\DeliverySlotRepository;
use Illuminate\Database\Eloquent\Collection;

class DeliverySlotService
{
    public function __construct(
        private readonly DeliverySlotRepository $deliverySlots,
    ) {}

    /**
     * @return Collection<int, DeliverySlot>
     */
    public function listAvailable(): Collection
    {
        return $this->deliverySlots->getAvailable();
    }
}

