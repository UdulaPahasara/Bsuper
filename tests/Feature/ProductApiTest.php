<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProductApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_create_update_and_delete_product_with_image(): void
    {
        Storage::fake('public');

        $category = Category::query()->create([
            'name' => 'Bakery',
            'slug' => 'bakery',
            'is_active' => true,
        ]);

        $image = UploadedFile::fake()->image('bread.jpg', 400, 400);

        // Create
        $createResponse = $this->post('/api/products', [
            'category_id' => $category->id,
            'name' => 'Sourdough Loaf',
            'description' => 'Artisan bread',
            'image' => $image,
            'price' => 6.50,
            'discount_price' => 5.00,
            'stock_qty' => 15,
            'min_stock_qty' => 5,
            'is_active' => true,
        ], ['Accept' => 'application/json']);

        $createResponse->assertStatus(201)
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('data.slug', 'sourdough-loaf')
            ->assertJsonPath('data.in_stock', true)
            ->assertJsonPath('data.availability_status', 'in_stock');

        $productId = $createResponse->json('data.id');
        $firstImagePath = $createResponse->json('data.image_path');
        $this->assertNotNull($firstImagePath);
        Storage::disk('public')->assertExists($firstImagePath);

        // Update with replacement image
        $newImage = UploadedFile::fake()->image('bread-new.png', 400, 400);

        $updateResponse = $this->put("/api/products/{$productId}", [
            'category_id' => $category->id,
            'name' => 'Sourdough Loaf',
            'image' => $newImage,
            'price' => 7.00,
            'stock_qty' => 3,
            'min_stock_qty' => 5,
        ], ['Accept' => 'application/json']);

        $updateResponse->assertStatus(200)
            ->assertJsonPath('data.availability_status', 'low_stock');

        $secondImagePath = $updateResponse->json('data.image_path');
        $this->assertNotSame($firstImagePath, $secondImagePath);
        Storage::disk('public')->assertMissing($firstImagePath);
        Storage::disk('public')->assertExists($secondImagePath);

        // Delete removes image too
        $this->deleteJson("/api/products/{$productId}")
            ->assertStatus(200);

        Storage::disk('public')->assertMissing($secondImagePath);
        $this->assertDatabaseMissing('products', ['id' => $productId]);
    }

    public function test_storefront_search_filter_sort_and_empty_results(): void
    {
        $fruits = Category::query()->create(['name' => 'Fruits', 'slug' => 'fruits', 'is_active' => true]);
        $drinks = Category::query()->create(['name' => 'Drinks', 'slug' => 'drinks', 'is_active' => true]);

        Product::query()->create([
            'category_id' => $fruits->id,
            'name' => 'Red Apple',
            'slug' => 'red-apple',
            'price' => 5.00,
            'discount_price' => 3.50,
            'stock_qty' => 20,
            'min_stock_qty' => 5,
            'is_active' => true,
        ]);

        Product::query()->create([
            'category_id' => $fruits->id,
            'name' => 'Green Apple',
            'slug' => 'green-apple',
            'price' => 6.00,
            'discount_price' => null,
            'stock_qty' => 0,
            'min_stock_qty' => 5,
            'is_active' => true,
        ]);

        Product::query()->create([
            'category_id' => $drinks->id,
            'name' => 'Apple Juice',
            'slug' => 'apple-juice',
            'price' => 4.00,
            'discount_price' => null,
            'stock_qty' => 10,
            'min_stock_qty' => 2,
            'is_active' => true,
        ]);

        // Search + category + min/max effective price + sort_by=price asc
        $response = $this->getJson("/api/products?search=apple&category_id={$fruits->id}&min_price=3&max_price=6&sort_by=price&sort_dir=asc");
        $response->assertStatus(200)
            ->assertJsonCount(2, 'data')
            ->assertJsonPath('data.0.slug', 'red-apple')
            ->assertJsonPath('data.1.slug', 'green-apple')
            ->assertJsonPath('data.1.in_stock', false)
            ->assertJsonPath('data.1.availability_status', 'out_of_stock');

        // Empty result returns 200 with data: []
        $this->getJson('/api/products?search=nonexistent-item')
            ->assertStatus(200)
            ->assertJson([
                'status' => 'success',
                'data' => [],
            ]);
    }

    public function test_discount_price_cannot_exceed_price(): void
    {
        $category = Category::query()->create(['name' => 'Snacks', 'slug' => 'snacks', 'is_active' => true]);

        $this->postJson('/api/products', [
            'category_id' => $category->id,
            'name' => 'Chips',
            'price' => 2.00,
            'discount_price' => 3.00,
            'stock_qty' => 10,
        ])->assertStatus(422)
            ->assertJsonValidationErrors(['discount_price']);
    }
}

