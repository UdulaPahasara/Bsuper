<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Models\Order;
use App\Models\Payment;
use Illuminate\Database\Eloquent\Collection;

class PaymentRepository
{
    public function findOrderById(int $orderId): ?Order
    {
        return Order::query()
            ->with(['user', 'items', 'payments'])
            ->find($orderId);
    }

    public function lockOrderById(int $orderId): ?Order
    {
        return Order::query()
            ->lockForUpdate()
            ->find($orderId);
    }

    /**
     * @param array<string, mixed> $data
     */
    public function create(array $data): Payment
    {
        return Payment::query()->create($data);
    }

    public function findByTransactionReference(string $reference): ?Payment
    {
        return Payment::query()
            ->where('transaction_reference', $reference)
            ->lockForUpdate()
            ->first();
    }

    public function findLatestForOrder(int $orderId): ?Payment
    {
        return Payment::query()
            ->where('order_id', $orderId)
            ->latest('id')
            ->lockForUpdate()
            ->first();
    }

    /**
     * @return Collection<int, Payment>
     */
    public function listForOrder(int $orderId): Collection
    {
        return Payment::query()
            ->where('order_id', $orderId)
            ->latest('id')
            ->get();
    }

    /**
     * @param array<string, mixed> $data
     */
    public function updatePayment(Payment $payment, array $data): Payment
    {
        $payment->update($data);

        return $payment->refresh();
    }
}

