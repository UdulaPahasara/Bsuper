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
                'image_path' => 'image/Category/q1raflaomo2obikro7p1.webp',
                'is_active' => true,
            ],
            [
                'name' => 'Dairy & Eggs',
                'slug' => 'dairy-eggs',
                'description' => 'Milk, cheese, yogurt, and farm-fresh eggs.',
                'image_path' => 'image/Category/rvzzb2epzg4hohe5gqj4.webp',
                'is_active' => true,
            ],
            [
                'name' => 'Bakery',
                'slug' => 'bakery',
                'description' => 'Freshly baked bread, pastries, and cakes.',
                'image_path' => 'image/Category/nnclvfi18ia4dulsokjg.webp',
                'is_active' => true,
            ],
            [
                'name' => 'Beverages',
                'slug' => 'beverages',
                'description' => 'Juices, soft drinks, tea, and coffee.',
                'image_path' => 'image/Category/vlz7ihl2emzwnvnmarly.webp',
                'is_active' => true,
            ],
            [
                'name' => 'Snacks',
                'slug' => 'snacks',
                'description' => 'Chips, biscuits, nuts, and chocolates.',
                'image_path' => 'image/Category/p9jhs81dpfgfls3ky3wh.webp',
                'is_active' => true,
            ],
            [
                'name' => 'Meat & Seafood',
                'slug' => 'meat-seafood',
                'description' => 'Fresh chicken, beef, and seafood.',
                'image_path' => 'image/Category/iaokmvqvyb9lvqvq4xct.webp',
                'is_active' => true,
            ],
            [
                'name' => 'Personal Care',
                'slug' => 'personal-care',
                'description' => 'Soaps, shampoos, and daily personal care.',
                'image_path' => 'image/Category/azduqum3mbw8kbtvczqw.webp',
                'is_active' => true,
            ],
            [
                'name' => 'Household',
                'slug' => 'household',
                'description' => 'Laundry detergents and home cleaning essentials.',
                'image_path' => 'image/Category/mdunkikfuthvoiogiufm.webp',
                'is_active' => true,
            ],
            [
                'name' => 'Grocery Essentials',
                'slug' => 'grocery-essentials',
                'description' => 'Rice, dhal, coconut milk powder, and pantry staples.',
                'image_path' => 'image/Category/og31x9l2tiov0y4z3rsi.webp',
                'is_active' => true,
            ],
        ];

        $categoryMap = [];
        foreach ($categories as $data) {
            $category = Category::updateOrCreate(['slug' => $data['slug']], $data);
            $categoryMap[$data['slug']] = $category->id;
        }

        // 3. Real B Super products matching public/image/Product/
        $products = [
            [
                'category_id' => $categoryMap['grocery-essentials'],
                'name' => 'MAGGI Coconut Milk Powder BIB, 300g',
                'slug' => 'maggi-coconut-milk-powder-bib-300g',
                'description' => 'Rich and creamy coconut milk powder.',
                'image_path' => 'image/Product/MAGGI Coconut Milk Powder BIB, 300g.webp',
                'price' => 1100.00,
                'discount_price' => 880.00,
                'stock_qty' => 100,
                'min_stock_qty' => 15,
                'is_active' => true,
            ],
            [
                'category_id' => $categoryMap['beverages'],
                'name' => 'WATAWALA Tea Pouch, 400g',
                'slug' => 'watawala-tea-pouch-400g',
                'description' => 'Pure Ceylon BOPF tea.',
                'image_path' => 'image/Product/WATAWALA Tea Pouch, 400g.webp',
                'price' => 1210.00,
                'discount_price' => 910.00,
                'stock_qty' => 80,
                'min_stock_qty' => 12,
                'is_active' => true,
            ],
            [
                'category_id' => $categoryMap['dairy-eggs'],
                'name' => 'Anchor Newdale Yoghurt Strawberry, 80G',
                'slug' => 'anchor-newdale-yoghurt-strawberry-80g',
                'description' => 'Creamy strawberry flavoured yoghurt.',
                'image_path' => 'image/Product/Anchor Newdale Yoghurt Strawberry, 80G.webp',
                'price' => 90.00,
                'discount_price' => 80.00,
                'stock_qty' => 120,
                'min_stock_qty' => 20,
                'is_active' => true,
            ],
            [
                'category_id' => $categoryMap['personal-care'],
                'name' => 'KHOMBA Soap Original 5 in 1',
                'slug' => 'khomba-soap-original-5-in-1',
                'description' => 'Herbal neem bath soap family pack.',
                'image_path' => 'image/Product/KHOMBASoapOriginal5In1-3010649 1.webp',
                'price' => 675.00,
                'discount_price' => 540.00,
                'stock_qty' => 60,
                'min_stock_qty' => 10,
                'is_active' => true,
            ],
            [
                'category_id' => $categoryMap['household'],
                'name' => 'Surf Excel with Comfort Powder, 1kg',
                'slug' => 'surf-excel-with-comfort-powder-1kg',
                'description' => 'Stain removal detergent with Comfort freshness.',
                'image_path' => 'image/Product/Surf Excel with Comfort Powder, 1kg.webp',
                'price' => 590.00,
                'discount_price' => 430.00,
                'stock_qty' => 50,
                'min_stock_qty' => 10,
                'is_active' => true,
            ],
            [
                'category_id' => $categoryMap['beverages'],
                'name' => 'COCA COLA, 1.5l',
                'slug' => 'coca-cola-1-5l',
                'description' => 'Refreshing sparkling soft drink.',
                'image_path' => 'image/Product/COCA COLA, 1.5l.webp',
                'price' => 420.00,
                'discount_price' => 335.00,
                'stock_qty' => 90,
                'min_stock_qty' => 15,
                'is_active' => true,
            ],
            [
                'category_id' => $categoryMap['grocery-essentials'],
                'name' => 'SPAR SAVEMOR Red Dhal, 1kg',
                'slug' => 'spar-savemor-red-dhal-1kg',
                'description' => 'Premium quality red split lentils.',
                'image_path' => 'image/Product/ReadDhal 1.webp',
                'price' => 332.00,
                'discount_price' => null,
                'stock_qty' => 110,
                'min_stock_qty' => 15,
                'is_active' => true,
            ],
            [
                'category_id' => $categoryMap['dairy-eggs'],
                'name' => 'AMBEWELA Set Yoghurt, 80g',
                'slug' => 'ambewela-set-yoghurt-80g',
                'description' => 'Fresh farm set yoghurt.',
                'image_path' => 'image/Product/AMBEWELA Set Yoghurt, 80g.webp',
                'price' => 80.00,
                'discount_price' => null,
                'stock_qty' => 140,
                'min_stock_qty' => 20,
                'is_active' => true,
            ],
            [
                'category_id' => $categoryMap['meat-seafood'],
                'name' => 'CHICKEN Breast Bone-In',
                'slug' => 'chicken-breast-bone-in',
                'description' => 'Fresh chilled chicken breast.',
                'image_path' => 'image/Product/ChickenBreast_Bonein 1.webp',
                'price' => 1790.00,
                'discount_price' => 1590.00,
                'stock_qty' => 40,
                'min_stock_qty' => 8,
                'is_active' => true,
            ],
            [
                'category_id' => $categoryMap['beverages'],
                'name' => 'SUNQUICK Orange,700ml',
                'slug' => 'sunquick-orange-700ml',
                'description' => 'Concentrated orange fruit drink.',
                'image_path' => 'image/Product/SUNQUICK Orange,700ml.webp',
                'price' => 1420.00,
                'discount_price' => null,
                'stock_qty' => 65,
                'min_stock_qty' => 10,
                'is_active' => true,
            ],
            [
                'category_id' => $categoryMap['fruits-vegetables'],
                'name' => 'BIG Onions',
                'slug' => 'big-onions',
                'description' => 'Fresh red onions 1kg.',
                'image_path' => 'image/Product/BIG Onions.webp',
                'price' => 420.00,
                'discount_price' => null,
                'stock_qty' => 100,
                'min_stock_qty' => 15,
                'is_active' => true,
            ],
            [
                'category_id' => $categoryMap['dairy-eggs'],
                'name' => 'CHELLO Strawberry Drinking Yoghurt, 180ml',
                'slug' => 'chello-strawberry-drinking-yoghurt-180ml',
                'description' => 'Chilled strawberry drinking yoghurt.',
                'image_path' => 'image/Product/CHELLO Strawberry Drinking Yoghurt, 180ml.webp',
                'price' => 420.00,
                'discount_price' => null,
                'stock_qty' => 75,
                'min_stock_qty' => 12,
                'is_active' => true,
            ],
        ];

        Product::query()
            ->whereNotIn('slug', array_column($products, 'slug'))
            ->update(['is_active' => false]);

        foreach ($products as $data) {
            Product::updateOrCreate(['slug' => $data['slug']], $data);
        }

        $this->call(DeliverySlotAndPromoSeeder::class);
    }
}
