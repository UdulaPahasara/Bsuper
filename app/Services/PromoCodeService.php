<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\PromoCode;
use App\Models\User;
use App\Repositories\OrderRepository;
use App\Repositories\PromoCodeRepository;

class PromoCodeService
{
    public function __construct(
        private readonly PromoCodeRepository $promoCodes,
        private readonly OrderRepository $orders,
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function applyToCurrentCart(User $user, string $code): array
    {
        $cart = $this->orders->getUserCartWithItems($user);

        if ($cart === null || $cart->items->isEmpty()) {
            abort(422, 'Your cart is empty.');
        }

        $subtotal = 0.0;
        foreach ($cart->items as $item) {
            $product = $item->product;
            $unitPrice = $product->discount_price !== null
                ? (float) $product->discount_price
                : (float) $product->price;
            $subtotal += round($unitPrice * $item->quantity, 2);
        }
        $subtotal = round($subtotal, 2);

        $result = $this->validateAndCalculate($code, $subtotal);
        $promo = $result['promo'];
        $discountAmount = $result['discount_amount'];

        $netSubtotal = round(max(0, $subtotal - $discountAmount), 2);
        $deliveryFee = $netSubtotal >= 50.00 ? 0.00 : 5.00;
        $grandTotal = round($netSubtotal + $deliveryFee, 2);

        return [
            'promo_code' => $promo->code,
            'discount_type' => $promo->discount_type,
            'discount_value' => number_format((float) $promo->discount_value, 2, '.', ''),
            'subtotal' => number_format($subtotal, 2, '.', ''),
            'discount_amount' => number_format($discountAmount, 2, '.', ''),
            'delivery_fee' => number_format($deliveryFee, 2, '.', ''),
            'grand_total' => number_format($grandTotal, 2, '.', ''),
        ];
    }

    /**
     * @return array{promo: PromoCode, discount_amount: float}
     */
    public function validateAndCalculate(string $code, float $orderSubtotal, bool $forUpdate = false): array
    {
        $promo = $forUpdate
            ? $this->promoCodes->findByCodeForUpdate($code)
            : $this->promoCodes->findByCode($code);

        if ($promo === null || ! $promo->is_active) {
            abort(422, 'Invalid or inactive promo code.');
        }

        if ($promo->isExpired()) {
            abort(422, 'This promo code has expired.');
        }

        if (! $promo->hasRemainingUsage()) {
            abort(422, 'This promo code has reached its usage limit.');
        }

        if ($orderSubtotal < (float) $promo->min_order_amount) {
            abort(422, "Minimum order amount of {$promo->min_order_amount} is required for this promo code.");
        }

        if ($promo->discount_type === 'fixed') {
            $discount = min((float) $promo->discount_value, $orderSubtotal);
        } else {
            $discount = round($orderSubtotal * ((float) $promo->discount_value / 100), 2);
            if ($promo->max_discount_amount !== null) {
                $discount = min($discount, (float) $promo->max_discount_amount);
            }
            $discount = min($discount, $orderSubtotal);
        }

        return [
            'promo' => $promo,
            'discount_amount' => round($discount, 2),
        ];
    }
}

