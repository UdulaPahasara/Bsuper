<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Models\Order;

class OrderTrackingRepository
{
    public function findOrderWithTracking(int $orderId): ?Order
    {
        return Order::query()
            ->with([
                'deliverySlot',
                'statusHistories' => fn ($query) => $query
                    ->with('changedByUser:id,name')
                    ->orderBy('created_at')
                    ->orderBy('id'),
            ])
            ->find($orderId);
    }
}

