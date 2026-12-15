<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Cart;
use App\Models\Category;
use App\Models\CustomerAddress;
use App\Models\DeliverySlot;
use App\Models\Order;
use App\Models\Product;
use App\Models\PromoCode;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class CheckoutAndOrdersApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_delivery_slots_apply_promo_checkout_and_cancel_order(): void
    {
        $user = User::query()->create([
            'name' => 'Customer',
            'email' => 'customer@example.com',
            'phone' => '0155555555',
            'role' => 'customer',
            'password' => 'password123',
        ]);

        $address = CustomerAddress::query()->create([
            'user_id' => $user->id,
            'recipient_name' => 'Customer Home',
            'phone' => '0155555555',
            'address_line' => '10 Market Rd',
            'city' => 'KL',
            'postal_code' => '50000',
            'is_default' => true,
        ]);

        $slot = DeliverySlot::query()->create([
            'date' => now()->addDay()->toDateString(),
            'start_time' => '09:00:00',
            'end_time' => '12:00:00',
            'max_capacity' => 5,
            'booked_count' => 0,
            'is_active' => true,
        ]);

        $promo = PromoCode::query()->create([
            'code' => 'SAVE10',
            'discount_type' => 'fixed',
            'discount_value' => 10.00,
            'min_order_amount' => 30.00,
            'usage_limit' => 10,
            'used_count' => 0,
            'is_active' => true,
        ]);

        $category = Category::query()->create(['name' => 'Groceries', 'slug' => 'groceries', 'is_active' => true]);
        $product = Product::query()->create([
            'category_id' => $category->id,
            'name' => 'Basmati Rice 5kg',
            'slug' => 'basmati-rice-5kg',
            'price' => 25.00,
            'discount_price' => 20.00,
            'stock_qty' => 10,
            'min_stock_qty' => 2,
            'is_active' => true,
        ]);

        $cart = Cart::query()->create(['user_id' => $user->id]);
        $cart->items()->create(['product_id' => $product->id, 'quantity' => 2]);

        Sanctum::actingAs($user);

        // 1. Available delivery slots
        $this->getJson('/api/delivery-slots')
            ->assertStatus(200)
            ->assertJsonCount(1, 'data');

        // 2. Apply promo (subtotal = 40.00, discount = 10.00, net = 30.00 < 50 -> delivery 5.00, grand_total = 35.00)
        $this->postJson('/api/checkout/apply-promo', ['promo_code' => 'save10'])
            ->assertStatus(200)
            ->assertJsonPath('data.promo_code', 'SAVE10')
            ->assertJsonPath('data.subtotal', '40.00')
            ->assertJsonPath('data.discount_amount', '10.00')
            ->assertJsonPath('data.delivery_fee', '5.00')
            ->assertJsonPath('data.grand_total', '35.00');

        // 3. Checkout
        $checkoutResponse = $this->postJson('/api/checkout', [
            'address_id' => $address->id,
            'delivery_slot_id' => $slot->id,
            'promo_code' => 'SAVE10',
            'payment_method' => 'cod',
            'notes' => 'Leave at door',
        ]);

        $checkoutResponse->assertStatus(201)
            ->assertJsonPath('data.status', 'pending')
            ->assertJsonPath('data.subtotal', '40.00')
            ->assertJsonPath('data.discount_amount', '10.00')
            ->assertJsonPath('data.delivery_fee', '5.00')
            ->assertJsonPath('data.grand_total', '35.00')
            ->assertJsonCount(1, 'data.items');

        $orderId = $checkoutResponse->json('data.id');

        // Stock decremented, slot booked_count incremented, promo used_count incremented, cart cleared
        $this->assertSame(8, $product->fresh()->stock_qty);
        $this->assertSame(1, $slot->fresh()->booked_count);
        $this->assertSame(1, $promo->fresh()->used_count);
        $this->assertCount(0, $cart->fresh()->items);

        // 4. List & show orders
        $this->getJson('/api/orders')
            ->assertStatus(200)
            ->assertJsonCount(1, 'data');

        $this->getJson("/api/orders/{$orderId}")
            ->assertStatus(200)
            ->assertJsonPath('data.id', $orderId);

        // 5. Cancel order restores stock & slot capacity
        $this->postJson("/api/orders/{$orderId}/cancel")
            ->assertStatus(200)
            ->assertJsonPath('data.status', 'cancelled');

        $this->assertSame(10, $product->fresh()->stock_qty);
        $this->assertSame(0, $slot->fresh()->booked_count);

        // Cannot cancel again
        $this->postJson("/api/orders/{$orderId}/cancel")
            ->assertStatus(422);
    }

    public function test_cannot_view_another_users_order(): void
    {
        $owner = User::query()->create([
            'name' => 'Owner',
            'email' => 'owner@example.com',
            'phone' => '0166666666',
            'role' => 'customer',
            'password' => 'password123',
        ]);

        $intruder = User::query()->create([
            'name' => 'Intruder',
            'email' => 'intruder@example.com',
            'phone' => '0177777777',
            'role' => 'customer',
            'password' => 'password123',
        ]);

        $order = Order::query()->create([
            'order_number' => 'ORD-TEST-001',
            'user_id' => $owner->id,
            'address_snapshot' => ['recipient_name' => 'Owner'],
            'subtotal' => 20.00,
            'discount_amount' => 0.00,
            'delivery_fee' => 5.00,
            'total_amount' => 25.00,
            'status' => 'pending',
            'payment_method' => 'cod',
            'payment_status' => 'unpaid',
        ]);

        Sanctum::actingAs($intruder);

        $this->getJson("/api/orders/{$order->id}")
            ->assertStatus(403);
    }
}

