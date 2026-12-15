<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class CartAndWishlistApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_wishlist_add_list_and_remove(): void
    {
        $user = User::query()->create([
            'name' => 'Shopper',
            'email' => 'shopper@example.com',
            'phone' => '0133333333',
            'role' => 'customer',
            'password' => 'password123',
        ]);

        $category = Category::query()->create(['name' => 'Snacks', 'slug' => 'snacks', 'is_active' => true]);
        $product = Product::query()->create([
            'category_id' => $category->id,
            'name' => 'Cookies',
            'slug' => 'cookies',
            'price' => 4.50,
            'stock_qty' => 8,
            'min_stock_qty' => 2,
            'is_active' => true,
        ]);

        Sanctum::actingAs($user);

        $this->postJson('/api/wishlist', ['product_id' => $product->id])
            ->assertStatus(201)
            ->assertJsonPath('data.product.in_stock', true);

        $this->getJson('/api/wishlist')
            ->assertStatus(200)
            ->assertJsonCount(1, 'data');

        $this->deleteJson("/api/wishlist/{$product->id}")
            ->assertStatus(200);

        $this->getJson('/api/wishlist')
            ->assertStatus(200)
            ->assertJsonCount(0, 'data');
    }

    public function test_cart_calculations_stock_validation_and_crud(): void
    {
        $user = User::query()->create([
            'name' => 'Buyer',
            'email' => 'buyer@example.com',
            'phone' => '0144444444',
            'role' => 'customer',
            'password' => 'password123',
        ]);

        $category = Category::query()->create(['name' => 'Drinks', 'slug' => 'drinks', 'is_active' => true]);
        $product = Product::query()->create([
            'category_id' => $category->id,
            'name' => 'Orange Juice',
            'slug' => 'orange-juice',
            'price' => 10.00,
            'discount_price' => 8.00,
            'stock_qty' => 5,
            'min_stock_qty' => 1,
            'is_active' => true,
        ]);

        Sanctum::actingAs($user);

        // Add 2 items -> subtotal 20.00, discount 4.00, net 16.00 (< 50 -> delivery 5.00), total 21.00
        $addResponse = $this->postJson('/api/cart/items', [
            'product_id' => $product->id,
            'quantity' => 2,
        ]);

        $addResponse->assertStatus(201)
            ->assertJsonPath('data.items.0.item_subtotal', '20.00')
            ->assertJsonPath('data.items.0.discount_amount', '4.00')
            ->assertJsonPath('data.summary.subtotal', '20.00')
            ->assertJsonPath('data.summary.discount_total', '4.00')
            ->assertJsonPath('data.summary.delivery_charge', '5.00')
            ->assertJsonPath('data.summary.total', '21.00');

        $itemId = $addResponse->json('data.items.0.id');

        // Over-stock rejected
        $this->patchJson("/api/cart/items/{$itemId}", [
            'quantity' => 10,
        ])->assertStatus(422);

        // Valid update to 3
        $this->patchJson("/api/cart/items/{$itemId}", [
            'quantity' => 3,
        ])->assertStatus(200)
            ->assertJsonPath('data.items.0.quantity', 3)
            ->assertJsonPath('data.summary.subtotal', '30.00')
            ->assertJsonPath('data.summary.discount_total', '6.00')
            ->assertJsonPath('data.summary.total', '29.00');

        // Remove item -> empty cart, 0 delivery
        $this->deleteJson("/api/cart/items/{$itemId}")
            ->assertStatus(200)
            ->assertJsonCount(0, 'data.items')
            ->assertJsonPath('data.summary.total', '0.00');
    }
}

