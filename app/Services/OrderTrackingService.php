<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Order;
use App\Models\User;
use App\Repositories\OrderTrackingRepository;

class OrderTrackingService
{
    public function __construct(
        private readonly OrderTrackingRepository $tracking,
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function getOrderTimeline(User $user, int $orderId): array
    {
        $order = $this->tracking->findOrderWithTracking($orderId);

        if ($order === null) {
            abort(404, 'Order not found.');
        }

        if ($order->user_id !== $user->id) {
            abort(403, 'You do not have permission to track this order.');
        }

        $timeline = $this->buildTimeline($order);

        return [
            'order_id' => $order->id,
            'order_number' => $order->order_number,
            'status' => $order->status,
            'payment_status' => $order->payment_status,
            'delivery_slot' => $order->deliverySlot,
            'delivery_person' => [
                'id' => $order->delivery_person_id,
                'name' => $order->delivery_person_name,
                'phone' => $order->delivery_person_phone,
            ],
            'delivered_at' => $order->delivered_at?->toIso8601String(),
            'timeline' => $timeline,
        ];
    }

    /**
     * @return list<array<string, mixed>>
     */
    private function buildTimeline(Order $order): array
    {
        if ($order->statusHistories->isNotEmpty()) {
            return $order->statusHistories->map(fn ($entry): array => [
                'status' => $entry->status,
                'note' => $entry->note,
                'changed_by' => $entry->changedByUser?->name,
                'timestamp' => $entry->created_at?->toIso8601String(),
            ])->values()->all();
        }

        $fallback = [
            [
                'status' => 'pending',
                'note' => 'Order placed.',
                'changed_by' => null,
                'timestamp' => $order->created_at?->toIso8601String(),
            ],
        ];

        if ($order->status !== 'pending') {
            $fallback[] = [
                'status' => $order->status,
                'note' => "Order status is {$order->status}.",
                'changed_by' => null,
                'timestamp' => $order->updated_at?->toIso8601String(),
            ];
        }

        return $fallback;
    }
}

