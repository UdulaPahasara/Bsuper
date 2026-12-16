<?php

declare(strict_types=1);

namespace App\Services;

use App\Repositories\OrderRepository;
use App\Repositories\PaymentRepository;
use App\Repositories\PaymentWebhookLogRepository;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DirectPayWebhookService
{
    public function __construct(
        private readonly PaymentRepository $payments,
        private readonly PaymentWebhookLogRepository $webhookLogs,
        private readonly OrderRepository $orders,
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function handle(Request $request): array
    {
        $payload = $request->all();
        $rawBody = $request->getContent();
        $eventKey = isset($payload['event_id'])
            ? (string) $payload['event_id']
            : (isset($payload['event_key']) ? (string) $payload['event_key'] : null);

        if (! $this->verifySignature($request, $rawBody)) {
            $this->webhookLogs->create([
                'gateway' => 'directpay',
                'event_key' => $eventKey !== null ? "{$eventKey}-invalid-" . uniqid() : null,
                'signature_valid' => false,
                'payload' => $payload,
            ]);

            abort(403, 'Invalid webhook signature.');
        }

        if ($eventKey !== null) {
            $existingLog = $this->webhookLogs->findByEventKey($eventKey);
            if ($existingLog !== null && $existingLog->processed_at !== null) {
                return [
                    'already_processed' => true,
                    'message' => 'Webhook event already processed.',
                ];
            }
        }

        return DB::transaction(function () use ($payload, $eventKey): array {
            $log = $this->webhookLogs->create([
                'gateway' => 'directpay',
                'event_key' => $eventKey,
                'signature_valid' => true,
                'payload' => $payload,
            ]);

            $reference = isset($payload['transaction_reference'])
                ? (string) $payload['transaction_reference']
                : (isset($payload['reference']) ? (string) $payload['reference'] : null);

            $payment = $reference !== null
                ? $this->payments->findByTransactionReference($reference)
                : null;

            if ($payment === null && isset($payload['order_id'])) {
                $payment = $this->payments->findLatestForOrder((int) $payload['order_id']);
            }

            if ($payment === null) {
                abort(404, 'Payment record not found.');
            }

            if ($payment->status === 'paid') {
                $this->webhookLogs->markProcessed($log);

                return [
                    'already_processed' => true,
                    'message' => 'Payment already marked as paid.',
                    'order_id' => $payment->order_id,
                    'payment_status' => 'paid',
                ];
            }

            $incomingStatus = strtolower((string) ($payload['status'] ?? ''));
            $normalizedStatus = in_array($incomingStatus, ['paid', 'success', 'succeeded', 'completed'], true)
                ? 'paid'
                : 'failed';

            $this->payments->updatePayment($payment, [
                'status' => $normalizedStatus,
                'transaction_reference' => $reference ?? $payment->transaction_reference,
                'paid_at' => $normalizedStatus === 'paid' ? now() : null,
                'payload' => $payload,
            ]);

            $order = $this->payments->lockOrderById($payment->order_id);
            if ($order !== null) {
                $orderUpdates = ['payment_status' => $normalizedStatus];
                $confirmedByPayment = $normalizedStatus === 'paid' && $order->status === 'pending';
                if ($confirmedByPayment) {
                    $orderUpdates['status'] = 'confirmed';
                }
                $order->update($orderUpdates);

                if ($confirmedByPayment) {
                    $this->orders->recordStatusHistory(
                        $order->id,
                        'confirmed',
                        'Payment confirmed via DirectPay.',
                        null,
                    );
                }
            }

            $this->webhookLogs->markProcessed($log);

            return [
                'already_processed' => false,
                'message' => 'Webhook processed successfully.',
                'order_id' => $payment->order_id,
                'payment_status' => $normalizedStatus,
            ];
        });
    }

    private function verifySignature(Request $request, string $rawBody): bool
    {
        $secret = (string) config('services.directpay.webhook_secret', '');
        $allowUnsignedLocal = (bool) config('services.directpay.allow_unsigned_local', false);

        if ($secret === '') {
            return app()->environment('local') && $allowUnsignedLocal;
        }

        $signature = (string) ($request->header('X-DirectPay-Signature')
            ?? $request->header('X-Webhook-Signature')
            ?? '');

        if ($signature === '') {
            return false;
        }

        $expected = hash_hmac('sha256', $rawBody, $secret);

        return hash_equals($expected, $signature);
    }
}

