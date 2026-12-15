<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Order;
use App\Models\Payment;
use App\Models\User;
use App\Repositories\PaymentRepository;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Str;

class PaymentService
{
    public function __construct(
        private readonly PaymentRepository $payments,
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function initiatePayment(User $user, int $orderId): array
    {
        $order = $this->findOwnedOrderOrFail($user, $orderId);

        if ($order->status === 'cancelled') {
            abort(422, 'Cannot initiate payment for a cancelled order.');
        }

        if ($order->payment_status === 'paid') {
            abort(422, 'This order is already paid.');
        }

        $reference = 'DP-' . now()->format('YmdHis') . '-' . strtoupper(Str::random(6));
        $method = in_array($order->payment_method, ['cod', 'card', 'online_banking'], true)
            ? $order->payment_method
            : 'card';

        $payment = $this->payments->create([
            'order_id' => $order->id,
            'user_id' => $user->id,
            'gateway' => 'directpay',
            'transaction_reference' => $reference,
            'method' => $method,
            'amount' => $order->total_amount,
            'currency' => 'LKR',
            'status' => 'initiated',
            'payload' => [
                'order_number' => $order->order_number,
                'sandbox_mode' => (bool) config('services.directpay.sandbox_mode', true),
            ],
        ]);

        $sandbox = (bool) config('services.directpay.sandbox_mode', true);
        $baseUrl = $sandbox
            ? 'https://sandbox.directpay.lk/checkout'
            : 'https://checkout.directpay.lk';

        return [
            'payment' => $payment,
            'transaction_reference' => $reference,
            'merchant_id' => config('services.directpay.merchant_id'),
            'sandbox_mode' => $sandbox,
            'checkout_url' => "{$baseUrl}/{$reference}",
        ];
    }

    /**
     * @return Collection<int, Payment>
     */
    public function getOrderPayments(User $user, int $orderId): Collection
    {
        $this->findOwnedOrderOrFail($user, $orderId);

        return $this->payments->listForOrder($orderId);
    }

    /**
     * @return array<string, mixed>
     */
    public function getInvoice(User $user, int $orderId): array
    {
        $order = $this->findOwnedOrderOrFail($user, $orderId);

        /** @var Payment|null $paidOrLatest */
        $paidOrLatest = $order->payments
            ->firstWhere('status', 'paid')
            ?? $order->payments->sortByDesc('id')->first();

        return [
            'invoice_number' => 'INV-' . $order->order_number,
            'order_number' => $order->order_number,
            'issued_at' => $order->created_at?->toIso8601String(),
            'order_status' => $order->status,
            'payment_status' => $order->payment_status,
            'payment_method' => $order->payment_method,
            'customer' => [
                'name' => $order->user?->name,
                'email' => $order->user?->email,
                'phone' => $order->user?->phone,
                'address' => $order->address_snapshot,
            ],
            'items' => $order->items->map(fn ($item): array => [
                'product_id' => $item->product_id,
                'product_name' => $item->product_name,
                'unit_price' => number_format((float) $item->unit_price, 2, '.', ''),
                'quantity' => $item->quantity,
                'line_total' => number_format((float) $item->line_total, 2, '.', ''),
            ])->values()->all(),
            'totals' => [
                'subtotal' => number_format((float) $order->subtotal, 2, '.', ''),
                'discount_amount' => number_format((float) $order->discount_amount, 2, '.', ''),
                'delivery_fee' => number_format((float) $order->delivery_fee, 2, '.', ''),
                'grand_total' => number_format((float) $order->total_amount, 2, '.', ''),
                'currency' => $paidOrLatest?->currency ?? 'LKR',
            ],
            'payment' => $paidOrLatest ? [
                'gateway' => $paidOrLatest->gateway,
                'transaction_reference' => $paidOrLatest->transaction_reference,
                'status' => $paidOrLatest->status,
                'paid_at' => $paidOrLatest->paid_at?->toIso8601String(),
            ] : null,
        ];
    }

    private function findOwnedOrderOrFail(User $user, int $orderId): Order
    {
        $order = $this->payments->findOrderById($orderId);

        if ($order === null) {
            abort(404, 'Order not found.');
        }

        if ($order->user_id !== $user->id) {
            abort(403, 'You do not have permission to access this order.');
        }

        return $order;
    }
}

