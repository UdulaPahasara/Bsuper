<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Cart;
use App\Models\Category;
use App\Models\CustomerAddress;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class OrderInventoryDeliveryManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_order_status_transitions_delivery_assignment_and_tracking(): void
    {
        $admin = User::query()->create([
            'name' => 'Admin',
            'email' => 'admin@bsuper.test',
            'phone' => '0100000001',
            'role' => 'admin',
            'password' => 'password123',
        ]);

        $customer = User::query()->create([
            'name' => 'Customer',
            'email' => 'cust@bsuper.test',
            'phone' => '0100000002',
            'role' => 'customer',
            'password' => 'password123',
        ]);

        $address = CustomerAddress::query()->create([
            'user_id' => $customer->id,
            'recipient_name' => 'Customer',
            'phone' => '0100000002',
            'address_line' => '100 Main St',
            'city' => 'Colombo',
            'postal_code' => '00100',
            'is_default' => true,
        ]);

        $category = Category::query()->create(['name' => 'Beverages', 'slug' => 'beverages', 'is_active' => true]);
        $product = Product::query()->create([
            'category_id' => $category->id,
            'name' => 'Mineral Water',
            'slug' => 'mineral-water',
            'price' => 2.00,
            'stock_qty' => 20,
            'min_stock_qty' => 5,
            'is_active' => true,
        ]);

        $cart = Cart::query()->create(['user_id' => $customer->id]);
        $cart->items()->create(['product_id' => $product->id, 'quantity' => 3]);

        Sanctum::actingAs($customer);
        $orderId = $this->postJson('/api/checkout', [
            'address_id' => $address->id,
            'payment_method' => 'cod',
        ])->assertStatus(201)->json('data.id');

        // Checkout logged stock deduction
        $this->assertSame(17, $product->fresh()->stock_qty);

        // Customer cannot access admin routes
        $this->getJson('/api/admin/orders')->assertStatus(403);

        // Admin transitions pending -> confirmed -> packed -> out_for_delivery -> delivered
        Sanctum::actingAs($admin);

        $this->patchJson("/api/admin/orders/{$orderId}/status", [
            'status' => 'confirmed',
            'note' => 'Order confirmed by store',
        ])->assertStatus(200)->assertJsonPath('data.status', 'confirmed');

        $this->patchJson("/api/admin/orders/{$orderId}/status", [
            'status' => 'packed',
        ])->assertStatus(200)->assertJsonPath('data.status', 'packed');

        $this->patchJson("/api/admin/orders/{$orderId}/delivery", [
            'delivery_person_name' => 'Kasun Rider',
            'delivery_person_phone' => '0771234567',
            'status' => 'out_for_delivery',
            'note' => 'Rider dispatched',
        ])->assertStatus(200)
            ->assertJsonPath('data.status', 'out_for_delivery')
            ->assertJsonPath('data.delivery_person_name', 'Kasun Rider');

        $this->patchJson("/api/admin/orders/{$orderId}/status", [
            'status' => 'delivered',
        ])->assertStatus(200)->assertJsonPath('data.status', 'delivered');

        // Cannot transition from delivered
        $this->patchJson("/api/admin/orders/{$orderId}/status", [
            'status' => 'cancelled',
        ])->assertStatus(422);

        // Customer tracking shows full timeline + delivery person
        Sanctum::actingAs($customer);
        $this->getJson("/api/orders/{$orderId}/tracking")
            ->assertStatus(200)
            ->assertJsonPath('data.status', 'delivered')
            ->assertJsonPath('data.delivery_person.name', 'Kasun Rider')
            ->assertJsonCount(5, 'data.timeline');
    }

    public function test_admin_inventory_overview_low_stock_and_adjustments(): void
    {
        $admin = User::query()->create([
            'name' => 'Admin',
            'email' => 'invadmin@bsuper.test',
            'phone' => '0100000003',
            'role' => 'admin',
            'password' => 'password123',
        ]);

        $category = Category::query()->create(['name' => 'Bakery', 'slug' => 'bakery', 'is_active' => true]);
        $lowProduct = Product::query()->create([
            'category_id' => $category->id,
            'name' => 'Croissant',
            'slug' => 'croissant',
            'price' => 3.00,
            'stock_qty' => 2,
            'min_stock_qty' => 5,
            'is_active' => true,
        ]);

        Sanctum::actingAs($admin);

        // Overview & low-stock
        $this->getJson('/api/admin/inventory')
            ->assertStatus(200)
            ->assertJsonPath('data.summary.low_stock_count', 1);

        $this->getJson('/api/admin/inventory/low-stock')
            ->assertStatus(200)
            ->assertJsonCount(1, 'data');

        // Restock +10
        $this->postJson('/api/admin/inventory/adjustments', [
            'product_id' => $lowProduct->id,
            'type' => 'stock_in',
            'quantity_change' => 10,
            'reason' => 'Morning supplier delivery',
        ])->assertStatus(201)
            ->assertJsonPath('data.previous_qty', 2)
            ->assertJsonPath('data.updated_qty', 12)
            ->assertJsonPath('data.type', 'in');

        $this->assertSame(12, $lowProduct->fresh()->stock_qty);

        // Reject negative resulting stock
        $this->postJson('/api/admin/inventory/adjustments', [
            'product_id' => $lowProduct->id,
            'type' => 'stock_out',
            'quantity_change' => 50,
            'reason' => 'Invalid deduction',
        ])->assertStatus(422);

        // List adjustments
        $this->getJson("/api/admin/inventory/adjustments?product_id={$lowProduct->id}")
            ->assertStatus(200)
            ->assertJsonCount(1, 'data');
    }
}

