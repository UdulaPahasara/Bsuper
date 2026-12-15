<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use App\Models\User;
use App\Repositories\CartRepository;
use Illuminate\Support\Facades\DB;

class CartService
{
    private const FREE_DELIVERY_THRESHOLD = 50.00;
    private const STANDARD_DELIVERY_CHARGE = 5.00;

    public function __construct(
        private readonly CartRepository $carts,
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function getCart(User $user): array
    {
        $cart = $this->carts->getOrCreateCart($user);

        return $this->formatCart($cart);
    }

    /**
     * @return array<string, mixed>
     */
    public function addItem(User $user, int $productId, int $quantity): array
    {
        $cart = DB::transaction(function () use ($user, $productId, $quantity): Cart {
            $product = $this->carts->findProduct($productId);
            if ($product === null) {
                abort(404, 'Product not found.');
            }

            $cart = $this->carts->getOrCreateCart($user);
            $existingItem = $this->carts->findItemByProduct($cart, $productId);
            $newQuantity = ($existingItem?->quantity ?? 0) + $quantity;

            $this->ensureProductAvailable($product, $newQuantity);

            if ($existingItem !== null) {
                $this->carts->updateItemQuantity($existingItem, $newQuantity);
            } else {
                $this->carts->createItem($cart, $productId, $newQuantity);
            }

            return $cart;
        });

        return $this->formatCart($cart);
    }

    /**
     * @return array<string, mixed>
     */
    public function updateItem(User $user, int $itemId, int $quantity): array
    {
        $cart = DB::transaction(function () use ($user, $itemId, $quantity): Cart {
            $cart = $this->carts->getOrCreateCart($user);
            $item = $this->carts->findItemInCart($cart, $itemId);

            if ($item === null) {
                abort(404, 'Cart item not found.');
            }

            $this->ensureProductAvailable($item->product, $quantity);

            $this->carts->updateItemQuantity($item, $quantity);

            return $cart;
        });

        return $this->formatCart($cart);
    }

    /**
     * @return array<string, mixed>
     */
    public function removeItem(User $user, int $itemId): array
    {
        $cart = DB::transaction(function () use ($user, $itemId): Cart {
            $cart = $this->carts->getOrCreateCart($user);
            $item = $this->carts->findItemInCart($cart, $itemId);

            if ($item === null) {
                abort(404, 'Cart item not found.');
            }

            $this->carts->deleteItem($item);

            return $cart;
        });

        return $this->formatCart($cart);
    }

    private function ensureProductAvailable(Product $product, int $requestedQuantity): void
    {
        if (! $product->is_active) {
            abort(422, 'This product is currently unavailable.');
        }

        if ($requestedQuantity > $product->stock_qty) {
            abort(422, "Requested quantity ({$requestedQuantity}) exceeds available stock ({$product->stock_qty}).");
        }
    }

    /**
     * @return array<string, mixed>
     */
    private function formatCart(Cart $cart): array
    {
        $loaded = $this->carts->loadCartWithItems($cart);

        $subtotal = 0.0;
        $discountTotal = 0.0;

        $items = $loaded->items->map(function (CartItem $item) use (&$subtotal, &$discountTotal): array {
            $product = $item->product;
            $unitPrice = (float) $product->price;
            $effectivePrice = $product->discount_price !== null
                ? (float) $product->discount_price
                : $unitPrice;

            $itemSubtotal = round($unitPrice * $item->quantity, 2);
            $itemDiscount = round(($unitPrice - $effectivePrice) * $item->quantity, 2);
            $itemTotal = round($effectivePrice * $item->quantity, 2);

            $subtotal += $itemSubtotal;
            $discountTotal += $itemDiscount;

            return [
                'id' => $item->id,
                'product_id' => $item->product_id,
                'quantity' => $item->quantity,
                'unit_price' => number_format($unitPrice, 2, '.', ''),
                'effective_price' => number_format($effectivePrice, 2, '.', ''),
                'item_subtotal' => number_format($itemSubtotal, 2, '.', ''),
                'discount_amount' => number_format($itemDiscount, 2, '.', ''),
                'item_total' => number_format($itemTotal, 2, '.', ''),
                'product' => $product,
            ];
        })->values()->all();

        $subtotal = round($subtotal, 2);
        $discountTotal = round($discountTotal, 2);
        $netSubtotal = round($subtotal - $discountTotal, 2);

        $deliveryCharge = 0.0;
        if (count($items) > 0 && $netSubtotal < self::FREE_DELIVERY_THRESHOLD) {
            $deliveryCharge = self::STANDARD_DELIVERY_CHARGE;
        }

        $total = round($netSubtotal + $deliveryCharge, 2);

        return [
            'id' => $loaded->id,
            'items' => $items,
            'summary' => [
                'subtotal' => number_format($subtotal, 2, '.', ''),
                'discount_total' => number_format($discountTotal, 2, '.', ''),
                'delivery_charge' => number_format($deliveryCharge, 2, '.', ''),
                'total' => number_format($total, 2, '.', ''),
            ],
        ];
    }
}

