<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Models\Cart;
use App\Models\CustomerAddress;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderStatusHistory;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;

class OrderRepository
{
    public function getUserCartWithItems(User $user): ?Cart
    {
        return Cart::query()
            ->with('items.product')
            ->where('user_id', $user->id)
            ->first();
    }

    public function findUserAddress(int $addressId): ?CustomerAddress
    {
        return CustomerAddress::query()->find($addressId);
    }

    public function lockProduct(int $productId): ?Product
    {
        return Product::query()
            ->lockForUpdate()
            ->find($productId);
    }

    /**
     * @param array<string, mixed> $data
     */
    public function createOrder(array $data): Order
    {
        return Order::query()->create($data);
    }

    /**
     * @param array<string, mixed> $data
     */
    public function createOrderItem(Order $order, array $data): OrderItem
    {
        return $order->items()->create($data);
    }

    public function clearCart(Cart $cart): void
    {
        $cart->items()->delete();
    }

    /**
     * @return Collection<int, Order>
     */
    public function listForUser(User $user): Collection
    {
        return Order::query()
            ->forUser($user->id)
            ->with(['items.product', 'deliverySlot', 'promoCode'])
            ->latest('id')
            ->get();
    }

    public function lockOrder(int $orderId): ?Order
    {
        return Order::query()
            ->with('items')
            ->lockForUpdate()
            ->find($orderId);
    }

    /**
     * @param array<string, mixed> $filters
     * @return Collection<int, Order>
     */
    public function listAllForAdmin(array $filters = []): Collection
    {
        return Order::query()
            ->with(['user:id,name,email,phone', 'items.product', 'deliverySlot', 'promoCode'])
            ->when(! empty($filters['status']), fn ($q) => $q->where('status', (string) $filters['status']))
            ->when(! empty($filters['payment_status']), fn ($q) => $q->where('payment_status', (string) $filters['payment_status']))
            ->when(! empty($filters['search']), function ($q) use ($filters): void {
                $search = mb_strtolower(trim((string) $filters['search']));
                $q->whereRaw('LOWER(order_number) LIKE ?', ["%{$search}%"]);
            })
            ->latest('id')
            ->get();
    }

    public function findByIdForAdmin(int $orderId): ?Order
    {
        return Order::query()
            ->with([
                'user:id,name,email,phone',
                'items.product',
                'payments',
                'deliverySlot',
                'promoCode',
                'statusHistories' => fn ($q) => $q->with('changedByUser:id,name')->orderBy('created_at')->orderBy('id'),
            ])
            ->find($orderId);
    }

    public function recordStatusHistory(int $orderId, string $status, ?string $note = null, ?int $changedBy = null): OrderStatusHistory
    {
        return OrderStatusHistory::query()->create([
            'order_id' => $orderId,
            'status' => $status,
            'note' => $note,
            'changed_by' => $changedBy,
        ]);
    }
}

