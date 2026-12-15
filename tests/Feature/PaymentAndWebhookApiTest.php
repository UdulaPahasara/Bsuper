<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class PaymentAndWebhookApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_initiate_payment_signed_webhook_idempotency_and_invoice(): void
    {
        config()->set('services.directpay.merchant_id', 'DP_MERCHANT_1');
        config()->set('services.directpay.webhook_secret', 'super-secret-key');
        config()->set('services.directpay.sandbox_mode', true);
        config()->set('services.directpay.allow_unsigned_local', false);

        $user = User::query()->create([
            'name' => 'Payer',
            'email' => 'payer@example.com',
            'phone' => '0188888888',
            'role' => 'customer',
            'password' => 'password123',
        ]);

        $category = Category::query()->create(['name' => 'Dairy', 'slug' => 'dairy', 'is_active' => true]);
        $product = Product::query()->create([
            'category_id' => $category->id,
            'name' => 'Fresh Milk',
            'slug' => 'fresh-milk',
            'price' => 15.00,
            'stock_qty' => 20,
            'min_stock_qty' => 2,
            'is_active' => true,
        ]);

        $order = Order::query()->create([
            'order_number' => 'ORD-PAY-001',
            'user_id' => $user->id,
            'address_snapshot' => ['recipient_name' => 'Payer', 'city' => 'Colombo'],
            'subtotal' => 30.00,
            'discount_amount' => 0.00,
            'delivery_fee' => 5.00,
            'total_amount' => 35.00,
            'status' => 'pending',
            'payment_method' => 'card',
            'payment_status' => 'unpaid',
        ]);

        OrderItem::query()->create([
            'order_id' => $order->id,
            'product_id' => $product->id,
            'product_name' => $product->name,
            'unit_price' => 15.00,
            'quantity' => 2,
            'line_total' => 30.00,
        ]);

        Sanctum::actingAs($user);

        // 1. Initiate payment
        $initResponse = $this->postJson('/api/payments/initiate', [
            'order_id' => $order->id,
        ]);

        $initResponse->assertStatus(201)
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('data.payment.status', 'initiated')
            ->assertJsonPath('data.merchant_id', 'DP_MERCHANT_1');

        $reference = $initResponse->json('data.transaction_reference');

        // 2. Reject invalid webhook signature (fail-closed)
        $webhookPayload = json_encode([
            'event_id' => 'evt_001',
            'transaction_reference' => $reference,
            'order_id' => $order->id,
            'status' => 'paid',
        ], JSON_THROW_ON_ERROR);

        $this->call(
            'POST',
            '/api/webhooks/directpay',
            [],
            [],
            [],
            [
                'CONTENT_TYPE' => 'application/json',
                'HTTP_ACCEPT' => 'application/json',
                'HTTP_X_DIRECTPAY_SIGNATURE' => 'invalid-signature',
            ],
            $webhookPayload
        )->assertStatus(403);

        // 3. Valid signed webhook marks payment paid and order confirmed
        $validSignature = hash_hmac('sha256', $webhookPayload, 'super-secret-key');

        $this->call(
            'POST',
            '/api/webhooks/directpay',
            [],
            [],
            [],
            [
                'CONTENT_TYPE' => 'application/json',
                'HTTP_ACCEPT' => 'application/json',
                'HTTP_X_DIRECTPAY_SIGNATURE' => $validSignature,
            ],
            $webhookPayload
        )->assertStatus(200)
            ->assertJsonPath('data.already_processed', false)
            ->assertJsonPath('data.payment_status', 'paid');

        $order->refresh();
        $this->assertSame('paid', $order->payment_status);
        $this->assertSame('confirmed', $order->status);

        // 4. Duplicate webhook is idempotent
        $this->call(
            'POST',
            '/api/webhooks/directpay',
            [],
            [],
            [],
            [
                'CONTENT_TYPE' => 'application/json',
                'HTTP_ACCEPT' => 'application/json',
                'HTTP_X_DIRECTPAY_SIGNATURE' => $validSignature,
            ],
            $webhookPayload
        )->assertStatus(200)
            ->assertJsonPath('data.already_processed', true);

        // 5. Payment history & invoice
        $this->getJson("/api/payments/orders/{$order->id}")
            ->assertStatus(200)
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.status', 'paid');

        $this->getJson("/api/orders/{$order->id}/invoice")
            ->assertStatus(200)
            ->assertJsonPath('data.invoice_number', 'INV-ORD-PAY-001')
            ->assertJsonPath('data.payment_status', 'paid')
            ->assertJsonPath('data.totals.grand_total', '35.00')
            ->assertJsonPath('data.payment.transaction_reference', $reference);
    }

    public function test_webhook_fails_closed_when_secret_is_missing(): void
    {
        config()->set('services.directpay.webhook_secret', '');
        config()->set('services.directpay.allow_unsigned_local', false);

        $this->postJson('/api/webhooks/directpay', [
            'event_id' => 'evt_missing_secret',
            'status' => 'paid',
        ])->assertStatus(403);
    }
}

