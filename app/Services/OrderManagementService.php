<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\DeliverySlot;
use App\Models\Order;
use App\Models\User;
use App\Repositories\DeliverySlotRepository;
use App\Repositories\InventoryRepository;
use App\Repositories\OrderRepository;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class OrderManagementService
{
    /**
     * @var array<string, list<string>>
     */
    private const ALLOWED_TRANSITIONS = [
        'pending' => ['confirmed', 'cancelled'],
        'confirmed' => ['packed', 'cancelled'],
        'packed' => ['out_for_delivery', 'cancelled'],
        'out_for_delivery' => ['delivered'],
        'delivered' => [],
        'cancelled' => [],
    ];

    public function __construct(
        private readonly OrderRepository $orders,
        private readonly InventoryRepository $inventory,
        private readonly DeliverySlotRepository $deliverySlots,
    ) {}

    /**
     * @param array<string, mixed> $filters
     * @return Collection<int, Order>
     */
    public function listAll(array $filters = []): Collection
    {
        return $this->orders->listAllForAdmin($filters);
    }

    public function getOrder(int $orderId): Order
    {
        $order = $this->orders->findByIdForAdmin($orderId);
        if ($order === null) {
            abort(404, 'Order not found.');
        }

        return $order;
    }

    public function updateStatus(User $admin, int $orderId, string $newStatus, ?string $note = null): Order
    {
        return DB::transaction(function () use ($admin, $orderId, $newStatus, $note): Order {
            $order = $this->orders->lockOrder($orderId);
            if ($order === null) {
                abort(404, 'Order not found.');
            }

            $allowed = self::ALLOWED_TRANSITIONS[$order->status] ?? [];
            if (! in_array($newStatus, $allowed, true)) {
                abort(422, "Cannot transition order from '{$order->status}' to '{$newStatus}'.");
            }

            if ($newStatus === 'cancelled') {
                $this->restoreOrderInventoryAndSlot($order, $admin->id);
            }

            $updates = ['status' => $newStatus];
            if ($newStatus === 'delivered') {
                $updates['delivered_at'] = now();
            }

            $order->update($updates);

            $this->orders->recordStatusHistory(
                $order->id,
                $newStatus,
                $note ?? "Order status updated to {$newStatus}.",
                $admin->id,
            );

            return $this->orders->findByIdForAdmin($order->id) ?? $order->refresh();
        });
    }

    /**
     * @param array<string, mixed> $data
     */
    public function assignDelivery(User $admin, int $orderId, array $data): Order
    {
        return DB::transaction(function () use ($admin, $orderId, $data): Order {
            $order = $this->orders->lockOrder($orderId);
            if ($order === null) {
                abort(404, 'Order not found.');
            }

            if (in_array($order->status, ['cancelled', 'delivered'], true)) {
                abort(422, "Cannot update delivery for an order in '{$order->status}' status.");
            }

            $updates = [];
            foreach (['delivery_person_id', 'delivery_person_name', 'delivery_person_phone'] as $field) {
                if (array_key_exists($field, $data)) {
                    $updates[$field] = $data[$field];
                }
            }

            $newStatus = $data['status'] ?? null;
            if ($newStatus !== null && $newStatus !== $order->status) {
                $allowed = self::ALLOWED_TRANSITIONS[$order->status] ?? [];
                if (! in_array($newStatus, $allowed, true)) {
                    abort(422, "Cannot transition order from '{$order->status}' to '{$newStatus}'.");
                }
                $updates['status'] = $newStatus;
                if ($newStatus === 'delivered') {
                    $updates['delivered_at'] = now();
                }
            }

            if ($updates !== []) {
                $order->update($updates);
            }

            if ($newStatus !== null && $newStatus !== $order->getOriginal('status')) {
                $this->orders->recordStatusHistory(
                    $order->id,
                    $newStatus,
                    $data['note'] ?? "Delivery updated ({$newStatus}).",
                    $admin->id,
                );
            } elseif (! empty($data['note'])) {
                $this->orders->recordStatusHistory(
                    $order->id,
                    $order->status,
                    (string) $data['note'],
                    $admin->id,
                );
            }

            return $this->orders->findByIdForAdmin($order->id) ?? $order->refresh();
        });
    }

    private function restoreOrderInventoryAndSlot(Order $order, int $adminId): void
    {
        foreach ($order->items as $item) {
            $product = $this->inventory->lockProduct($item->product_id);
            if ($product === null) {
                continue;
            }

            $previousStock = $product->stock_qty;
            $newStock = $previousStock + $item->quantity;
            $product->update(['stock_qty' => $newStock]);

            $this->inventory->createAdjustment([
                'product_id' => $product->id,
                'user_id' => $adminId,
                'order_id' => $order->id,
                'type' => 'order_restore',
                'change_qty' => $item->quantity,
                'previous_qty' => $previousStock,
                'updated_qty' => $newStock,
                'reason' => "Order {$order->order_number} cancelled by admin",
                'reference_id' => $order->id,
            ]);
        }

        if ($order->delivery_slot_id !== null) {
            $slot = $this->deliverySlots->findForUpdate($order->delivery_slot_id);
            if ($slot instanceof DeliverySlot) {
                $this->deliverySlots->decrementBookedCount($slot);
            }
        }
    }
}

