<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Models\PaymentWebhookLog;

class PaymentWebhookLogRepository
{
    public function findByEventKey(string $eventKey): ?PaymentWebhookLog
    {
        return PaymentWebhookLog::query()
            ->where('event_key', $eventKey)
            ->first();
    }

    /**
     * @param array<string, mixed> $data
     */
    public function create(array $data): PaymentWebhookLog
    {
        return PaymentWebhookLog::query()->create($data);
    }

    public function markProcessed(PaymentWebhookLog $log): PaymentWebhookLog
    {
        $log->update(['processed_at' => now()]);

        return $log->refresh();
    }
}

