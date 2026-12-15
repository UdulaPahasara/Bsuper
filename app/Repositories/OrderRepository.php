<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Models\Cart;
use App\Models\CustomerAddress;
use App\Models\Order;
use App\Models\OrderItem;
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
}

