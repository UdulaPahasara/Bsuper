<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        Model::unguard();

        // 1. Admin user
        User::updateOrCreate(
            ['email' => 'admin@bsuper.com'],
            [
                'name' => 'Admin User',
                'phone' => '0123456789',
                'role' => 'admin',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );

        // 2. Sample categories
        $categories = [
            [
                'name' => 'Fruits & Vegetables',
                'slug' => 'fruits-vegetables',
                'description' => 'Fresh organic fruits and vegetables.',
                'is_active' => true,
            ],
            [
                'name' => 'Dairy & Eggs',
                'slug' => 'dairy-eggs',
                'description' => 'Milk, cheese, yogurt, and farm-fresh eggs.',
                'is_active' => true,
            ],
            [
                'name' => 'Bakery',
                'slug' => 'bakery',
                'description' => 'Freshly baked bread, pastries, and cakes.',
                'is_active' => true,
            ],
            [
                'name' => 'Beverages',
                'slug' => 'beverages',
                'description' => 'Juices, soft drinks, tea, and coffee.',
                'is_active' => true,
            ],
            [
                'name' => 'Snacks',
                'slug' => 'snacks',
                'description' => 'Chips, biscuits, nuts, and chocolates.',
                'is_active' => true,
            ],
        ];

        $categoryMap = [];
        foreach ($categories as $data) {
            $category = Category::updateOrCreate(['slug' => $data['slug']], $data);
            $categoryMap[$data['slug']] = $category->id;
        }

        // 3. Sample products
        $products = [
            [
                'category_id' => $categoryMap['fruits-vegetables'],
                'name' => 'Fresh Red Apples (1kg)',
                'slug' => 'fresh-red-apples-1kg',
                'description' => 'Crisp and sweet red apples.',
                'image_path' => null,
                'price' => 4.50,
                'discount_price' => 3.99,
                'stock_qty' => 100,
                'min_stock_qty' => 15,
                'is_active' => true,
            ],
            [
                'category_id' => $categoryMap['fruits-vegetables'],
                'name' => 'Organic Bananas (1kg)',
                'slug' => 'organic-bananas-1kg',
                'description' => 'Ripe organic bananas.',
                'image_path' => null,
                'price' => 2.80,
                'discount_price' => null,
                'stock_qty' => 120,
                'min_stock_qty' => 20,
                'is_active' => true,
            ],
            [
                'category_id' => $categoryMap['dairy-eggs'],
                'name' => 'Full Cream Milk (1L)',
                'slug' => 'full-cream-milk-1l',
                'description' => 'Pasteurized fresh full cream milk.',
                'image_path' => null,
                'price' => 3.20,
                'discount_price' => null,
                'stock_qty' => 80,
                'min_stock_qty' => 10,
                'is_active' => true,
            ],
            [
                'category_id' => $categoryMap['dairy-eggs'],
                'name' => 'Free Range Eggs (12 Pack)',
                'slug' => 'free-range-eggs-12-pack',
                'description' => 'Grade A free range brown eggs.',
                'image_path' => null,
                'price' => 5.50,
                'discount_price' => 4.90,
                'stock_qty' => 60,
                'min_stock_qty' => 10,
                'is_active' => true,
            ],
            [
                'category_id' => $categoryMap['bakery'],
                'name' => 'Wholemeal Loaf Bread',
                'slug' => 'wholemeal-loaf-bread',
                'description' => 'Soft wholemeal sandwich bread.',
                'image_path' => null,
                'price' => 2.50,
                'discount_price' => null,
                'stock_qty' => 50,
                'min_stock_qty' => 10,
                'is_active' => true,
            ],
            [
                'category_id' => $categoryMap['beverages'],
                'name' => 'Orange Juice (1L)',
                'slug' => 'orange-juice-1l',
                'description' => '100% pure squeezed orange juice.',
                'image_path' => null,
                'price' => 4.00,
                'discount_price' => 3.50,
                'stock_qty' => 70,
                'min_stock_qty' => 12,
                'is_active' => true,
            ],
            [
                'category_id' => $categoryMap['snacks'],
                'name' => 'Sea Salt Potato Chips (150g)',
                'slug' => 'sea-salt-potato-chips-150g',
                'description' => 'Crispy kettle-cooked potato chips.',
                'image_path' => null,
                'price' => 2.99,
                'discount_price' => null,
                'stock_qty' => 90,
                'min_stock_qty' => 15,
                'is_active' => true,
            ],
        ];

        foreach ($products as $data) {
            Product::updateOrCreate(['slug' => $data['slug']], $data);
        }

        $this->call(DeliverySlotAndPromoSeeder::class);
    }
}
