<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\DeliverySlot;
use App\Models\Order;
use App\Models\OrderStatusHistory;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class OrderTrackingApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_order_tracking_timeline_with_history_and_fallback(): void
    {
        $user = User::query()->create([
            'name' => 'Tracker',
            'email' => 'tracker@example.com',
            'phone' => '0193333333',
            'role' => 'customer',
            'password' => 'password123',
        ]);

        $slot = DeliverySlot::query()->create([
            'date' => now()->addDay()->toDateString(),
            'start_time' => '09:00:00',
            'end_time' => '12:00:00',
            'max_capacity' => 10,
            'booked_count' => 1,
            'is_active' => true,
        ]);

        $order = Order::query()->create([
            'order_number' => 'ORD-TRK-001',
            'user_id' => $user->id,
            'delivery_slot_id' => $slot->id,
            'address_snapshot' => ['city' => 'Colombo'],
            'subtotal' => 25.00,
            'discount_amount' => 0.00,
            'delivery_fee' => 5.00,
            'total_amount' => 30.00,
            'status' => 'confirmed',
            'payment_method' => 'card',
            'payment_status' => 'paid',
        ]);

        Sanctum::actingAs($user);

        // Fallback timeline when no history rows exist
        $this->getJson("/api/orders/{$order->id}/tracking")
            ->assertStatus(200)
            ->assertJsonPath('data.order_number', 'ORD-TRK-001')
            ->assertJsonCount(2, 'data.timeline');

        // Explicit history rows take precedence
        OrderStatusHistory::query()->create([
            'order_id' => $order->id,
            'status' => 'pending',
            'note' => 'Order placed',
            'changed_by' => $user->id,
        ]);
        OrderStatusHistory::query()->create([
            'order_id' => $order->id,
            'status' => 'confirmed',
            'note' => 'Payment confirmed',
            'changed_by' => null,
        ]);

        $this->getJson("/api/orders/{$order->id}/tracking")
            ->assertStatus(200)
            ->assertJsonCount(2, 'data.timeline')
            ->assertJsonPath('data.timeline.0.status', 'pending')
            ->assertJsonPath('data.timeline.1.status', 'confirmed');
    }
}

