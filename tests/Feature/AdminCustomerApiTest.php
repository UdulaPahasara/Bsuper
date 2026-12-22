<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class AdminCustomerApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_list_search_view_and_delete_customers(): void
    {
        $admin = User::query()->create([
            'name' => 'Admin',
            'email' => 'custadmin@bsuper.test',
            'phone' => '0100000010',
            'role' => 'admin',
            'password' => 'password123',
        ]);

        $customerWithOrder = User::query()->create([
            'name' => 'Nimal Silva',
            'email' => 'nimal@bsuper.test',
            'phone' => '0771112223',
            'role' => 'customer',
            'password' => 'password123',
        ]);

        $customerWithoutOrder = User::query()->create([
            'name' => 'Saman Perera',
            'email' => 'saman@bsuper.test',
            'phone' => '0774445556',
            'role' => 'customer',
            'password' => 'password123',
        ]);

        Order::query()->create([
            'order_number' => 'ORD-CUST-001',
            'user_id' => $customerWithOrder->id,
            'address_snapshot' => ['city' => 'Colombo'],
            'subtotal' => 45.00,
            'discount_amount' => 0.00,
            'delivery_fee' => 5.00,
            'total_amount' => 50.00,
            'status' => 'delivered',
            'payment_method' => 'cod',
            'payment_status' => 'paid',
        ]);

        // Non-admin blocked
        Sanctum::actingAs($customerWithOrder);
        $this->getJson('/api/admin/customers')->assertStatus(403);

        // Admin list & search
        Sanctum::actingAs($admin);
        $this->getJson('/api/admin/customers')
            ->assertStatus(200)
            ->assertJsonCount(2, 'data');

        $this->getJson('/api/admin/customers?search=nimal')
            ->assertStatus(200)
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.orders_count', 1);

        // Show customer details
        $this->getJson("/api/admin/customers/{$customerWithOrder->id}")
            ->assertStatus(200)
            ->assertJsonPath('data.email', 'nimal@bsuper.test')
            ->assertJsonCount(1, 'data.orders');

        // Cannot delete customer with existing orders
        $this->deleteJson("/api/admin/customers/{$customerWithOrder->id}")
            ->assertStatus(409);

        // Can delete customer without orders
        $this->deleteJson("/api/admin/customers/{$customerWithoutOrder->id}")
            ->assertStatus(200);

        $this->assertDatabaseMissing('users', ['id' => $customerWithoutOrder->id]);
    }
}

