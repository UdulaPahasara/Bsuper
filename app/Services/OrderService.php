<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\DeliverySlot;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Repositories\DeliverySlotRepository;
use App\Repositories\InventoryRepository;
use App\Repositories\OrderRepository;
use App\Repositories\PromoCodeRepository;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class OrderService
{
    private const FREE_DELIVERY_THRESHOLD = 50.00;
    private const STANDARD_DELIVERY_FEE = 5.00;

    public function __construct(
        private readonly OrderRepository $orders,
        private readonly DeliverySlotRepository $deliverySlots,
        private readonly PromoCodeRepository $promoCodes,
        private readonly PromoCodeService $promoCodeService,
        private readonly InventoryRepository $inventory,
    ) {}

    /**
     * @param array<string, mixed> $data
     */
    public function checkout(User $user, array $data): Order
    {
        return DB::transaction(function () use ($user, $data): Order {
            $cart = $this->orders->getUserCartWithItems($user);
            if ($cart === null || $cart->items->isEmpty()) {
                abort(422, 'Your cart is empty.');
            }

            $address = $this->orders->findUserAddress((int) $data['address_id']);
            if ($address === null || $address->user_id !== $user->id) {
                abort(403, 'You do not have permission to use this address.');
            }

            $deliverySlot = null;
            if (! empty($data['delivery_slot_id'])) {
                $deliverySlot = $this->deliverySlots->findForUpdate((int) $data['delivery_slot_id']);
                if (
                    $deliverySlot === null
                    || ! $deliverySlot->hasCapacity()
                    || $deliverySlot->date->toDateString() < now()->toDateString()
                ) {
                    abort(422, 'Selected delivery slot is unavailable or full.');
                }
            }

            $subtotal = 0.0;
            $preparedItems = [];

            foreach ($cart->items as $cartItem) {
                $product = $this->orders->lockProduct($cartItem->product_id);
                if ($product === null || ! $product->is_active) {
                    abort(422, 'One or more products in your cart are unavailable.');
                }

                if ($cartItem->quantity > $product->stock_qty) {
                    abort(422, "Insufficient stock for {$product->name}. Available: {$product->stock_qty}.");
                }

                $unitPrice = $product->discount_price !== null
                    ? (float) $product->discount_price
                    : (float) $product->price;
                $lineTotal = round($unitPrice * $cartItem->quantity, 2);
                $subtotal += $lineTotal;

                $preparedItems[] = [
                    'product' => $product,
                    'quantity' => $cartItem->quantity,
                    'unit_price' => $unitPrice,
                    'line_total' => $lineTotal,
                ];
            }

            $subtotal = round($subtotal, 2);

            $promoCode = null;
            $discountAmount = 0.0;
            if (! empty($data['promo_code'])) {
                $promoResult = $this->promoCodeService->validateAndCalculate(
                    (string) $data['promo_code'],
                    $subtotal,
                    true,
                );
                $promoCode = $promoResult['promo'];
                $discountAmount = $promoResult['discount_amount'];
            }

            $netSubtotal = round(max(0, $subtotal - $discountAmount), 2);
            $deliveryFee = $netSubtotal >= self::FREE_DELIVERY_THRESHOLD
                ? 0.00
                : self::STANDARD_DELIVERY_FEE;
            $totalAmount = round($netSubtotal + $deliveryFee, 2);

            $order = $this->orders->createOrder([
                'order_number' => $this->generateOrderNumber(),
                'user_id' => $user->id,
                'delivery_slot_id' => $deliverySlot?->id,
                'promo_code_id' => $promoCode?->id,
                'address_snapshot' => [
                    'recipient_name' => $address->recipient_name,
                    'phone' => $address->phone,
                    'address_line' => $address->address_line,
                    'city' => $address->city,
                    'postal_code' => $address->postal_code,
                ],
                'subtotal' => $subtotal,
                'discount_amount' => $discountAmount,
                'delivery_fee' => $deliveryFee,
                'total_amount' => $totalAmount,
                'status' => 'pending',
                'payment_method' => $data['payment_method'],
                'payment_status' => 'unpaid',
                'notes' => $data['notes'] ?? null,
            ]);

            foreach ($preparedItems as $itemData) {
                /** @var Product $product */
                $product = $itemData['product'];

                $this->orders->createOrderItem($order, [
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'unit_price' => $itemData['unit_price'],
                    'quantity' => $itemData['quantity'],
                    'line_total' => $itemData['line_total'],
                ]);

                $previousStock = $product->stock_qty;
                $newStock = $previousStock - $itemData['quantity'];
                $product->update(['stock_qty' => $newStock]);

                $this->inventory->createAdjustment([
                    'product_id' => $product->id,
                    'user_id' => $user->id,
                    'order_id' => $order->id,
                    'type' => 'order_deduct',
                    'change_qty' => -$itemData['quantity'],
                    'previous_qty' => $previousStock,
                    'updated_qty' => $newStock,
                    'reason' => "Order {$order->order_number} placed",
                    'reference_id' => $order->id,
                ]);
            }

            $this->orders->recordStatusHistory(
                $order->id,
                'pending',
                'Order placed.',
                $user->id,
            );

            if ($deliverySlot instanceof DeliverySlot) {
                $this->deliverySlots->incrementBookedCount($deliverySlot);
            }

            if ($promoCode !== null) {
                $this->promoCodes->incrementUsedCount($promoCode);
            }

            $this->orders->clearCart($cart);

            return $order->load(['items.product', 'deliverySlot', 'promoCode']);
        });
    }

    /**
     * @return Collection<int, Order>
     */
    public function listOrders(User $user): Collection
    {
        return $this->orders->listForUser($user);
    }

    public function getOrder(User $user, Order $order): Order
    {
        $this->ensureOwnership($user, $order);

        return $order->load(['items.product', 'deliverySlot', 'promoCode']);
    }

    public function cancelOrder(User $user, Order $order): Order
    {
        $this->ensureOwnership($user, $order);

        return DB::transaction(function () use ($user, $order): Order {
            $lockedOrder = $this->orders->lockOrder($order->id);
            if ($lockedOrder === null) {
                abort(404, 'Order not found.');
            }

            if (! in_array($lockedOrder->status, ['pending', 'confirmed'], true)) {
                abort(422, "Order cannot be cancelled in its current status ({$lockedOrder->status}).");
            }

            foreach ($lockedOrder->items as $item) {
                $product = $this->orders->lockProduct($item->product_id);
                if ($product !== null) {
                    $previousStock = $product->stock_qty;
                    $newStock = $previousStock + $item->quantity;
                    $product->update(['stock_qty' => $newStock]);

                    $this->inventory->createAdjustment([
                        'product_id' => $product->id,
                        'user_id' => $user->id,
                        'order_id' => $lockedOrder->id,
                        'type' => 'order_restore',
                        'change_qty' => $item->quantity,
                        'previous_qty' => $previousStock,
                        'updated_qty' => $newStock,
                        'reason' => "Order {$lockedOrder->order_number} cancelled",
                        'reference_id' => $lockedOrder->id,
                    ]);
                }
            }

            if ($lockedOrder->delivery_slot_id !== null) {
                $slot = $this->deliverySlots->findForUpdate($lockedOrder->delivery_slot_id);
                if ($slot !== null) {
                    $this->deliverySlots->decrementBookedCount($slot);
                }
            }

            $lockedOrder->update(['status' => 'cancelled']);

            $this->orders->recordStatusHistory(
                $lockedOrder->id,
                'cancelled',
                'Order cancelled by customer.',
                $user->id,
            );

            return $lockedOrder->refresh()->load(['items.product', 'deliverySlot', 'promoCode']);
        });
    }

    private function ensureOwnership(User $user, Order $order): void
    {
        if ($order->user_id !== $user->id) {
            abort(403, 'You do not have permission to access this order.');
        }
    }

    private function generateOrderNumber(): string
    {
        return 'ORD-' . now()->format('Ymd') . '-' . strtoupper(Str::random(6));
    }
}

