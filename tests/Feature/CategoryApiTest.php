<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CategoryApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_list_create_show_update_and_delete_categories(): void
    {
        // Create
        $createResponse = $this->postJson('/api/categories', [
            'name' => 'Fresh Produce',
            'description' => 'Fruits and vegetables',
            'is_active' => true,
        ]);

        $createResponse->assertStatus(201)
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('data.name', 'Fresh Produce')
            ->assertJsonPath('data.slug', 'fresh-produce')
            ->assertJsonPath('data.is_active', true);

        $categoryId = $createResponse->json('data.id');

        // List
        $this->getJson('/api/categories')
            ->assertStatus(200)
            ->assertJsonPath('status', 'success')
            ->assertJsonCount(1, 'data');

        // Show
        $this->getJson("/api/categories/{$categoryId}")
            ->assertStatus(200)
            ->assertJsonPath('data.slug', 'fresh-produce');

        // Update (same name allowed, new name updates slug)
        $this->putJson("/api/categories/{$categoryId}", [
            'name' => 'Organic Produce',
            'description' => 'Updated description',
            'is_active' => false,
        ])
            ->assertStatus(200)
            ->assertJsonPath('data.name', 'Organic Produce')
            ->assertJsonPath('data.slug', 'organic-produce')
            ->assertJsonPath('data.is_active', false);

        // Delete
        $this->deleteJson("/api/categories/{$categoryId}")
            ->assertStatus(200)
            ->assertJsonPath('status', 'success');

        $this->assertDatabaseMissing('categories', ['id' => $categoryId]);
    }

    public function test_category_name_must_be_unique(): void
    {
        Category::query()->create([
            'name' => 'Beverages',
            'slug' => 'beverages',
            'is_active' => true,
        ]);

        $this->postJson('/api/categories', [
            'name' => 'Beverages',
        ])->assertStatus(422)
            ->assertJsonValidationErrors(['name']);
    }

    public function test_cannot_delete_category_with_existing_products(): void
    {
        $category = Category::query()->create([
            'name' => 'Dairy',
            'slug' => 'dairy',
            'is_active' => true,
        ]);

        Product::query()->create([
            'category_id' => $category->id,
            'name' => 'Fresh Milk',
            'slug' => 'fresh-milk',
            'price' => 3.50,
            'stock_qty' => 10,
            'min_stock_qty' => 2,
            'is_active' => true,
        ]);

        $this->deleteJson("/api/categories/{$category->id}")
            ->assertStatus(409);
    }
}

