<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use App\Models\User;

class CartRepository
{
    public function getOrCreateCart(User $user): Cart
    {
        return Cart::query()->firstOrCreate([
            'user_id' => $user->id,
        ]);
    }

    public function loadCartWithItems(Cart $cart): Cart
    {
        return $cart->load('items.product.category');
    }

    public function findProduct(int $productId): ?Product
    {
        return Product::query()->find($productId);
    }

    public function findItemInCart(Cart $cart, int $itemId): ?CartItem
    {
        return CartItem::query()
            ->with('product')
            ->where('cart_id', $cart->id)
            ->where('id', $itemId)
            ->first();
    }

    public function findItemByProduct(Cart $cart, int $productId): ?CartItem
    {
        return CartItem::query()
            ->where('cart_id', $cart->id)
            ->where('product_id', $productId)
            ->first();
    }

    public function createItem(Cart $cart, int $productId, int $quantity): CartItem
    {
        return CartItem::query()->create([
            'cart_id' => $cart->id,
            'product_id' => $productId,
            'quantity' => $quantity,
        ]);
    }

    public function updateItemQuantity(CartItem $item, int $quantity): CartItem
    {
        $item->update(['quantity' => $quantity]);

        return $item->refresh();
    }

    public function deleteItem(CartItem $item): bool
    {
        return (bool) $item->delete();
    }
}

