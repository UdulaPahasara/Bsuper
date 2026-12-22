<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class CleanupCatalogData extends Command
{
    /**
     * @var string
     */
    protected $signature = 'catalog:cleanup {--dry-run : Preview counts without deleting anything}';

    /**
     * @var string
     */
    protected $description = 'Remove duplicate products, seeded test products, empty categories, and test users safely.';

    public function handle(): int
    {
        $dryRun = (bool) $this->option('dry-run');
        if ($dryRun) {
            $this->warn('DRY-RUN MODE: No records will be deleted.');
        }

        $testSlugs = [
            'fresh-red-apples-1kg',
            'organic-bananas-1kg',
            'full-cream-milk-1l',
            'free-range-eggs-12-pack',
            'wholemeal-loaf-bread',
            'orange-juice-1l',
            'sea-salt-potato-chips-150g',
        ];

        $duplicatesRemoved = 0;
        $duplicatesDeactivated = 0;
        $testProductsRemoved = 0;
        $emptyCategoriesRemoved = 0;
        $testUsersRemoved = 0;

        DB::transaction(function () use (
            $dryRun,
            $testSlugs,
            &$duplicatesRemoved,
            &$duplicatesDeactivated,
            &$testProductsRemoved,
            &$emptyCategoriesRemoved,
            &$testUsersRemoved
        ): void {
            // 1. Duplicate products (keep lowest ID per normalized name)
            $groups = DB::table('products')
                ->selectRaw('LOWER(TRIM(name)) as normalized_name, MIN(id) as keep_id')
                ->groupBy('normalized_name')
                ->havingRaw('COUNT(*) > 1')
                ->get();

            foreach ($groups as $group) {
                $dups = Product::query()
                    ->whereRaw('LOWER(TRIM(name)) = ?', [$group->normalized_name])
                    ->where('id', '!=', $group->keep_id)
                    ->get();

                foreach ($dups as $dup) {
                    $hasOrders = DB::table('order_items')->where('product_id', $dup->id)->exists();
                    if (! $hasOrders) {
                        if (! $dryRun) {
                            DB::table('cart_items')->where('product_id', $dup->id)->delete();
                            DB::table('wishlists')->where('product_id', $dup->id)->delete();
                            $dup->delete();
                        }
                        $duplicatesRemoved++;
                    } else {
                        if (! $dryRun) {
                            $dup->update(['is_active' => false]);
                        }
                        $duplicatesDeactivated++;
                    }
                }
            }

            // 2. Old seeded/inactive test products not referenced by orders
            $testProducts = Product::query()
                ->whereIn('slug', $testSlugs)
                ->orWhere('is_active', false)
                ->get();

            foreach ($testProducts as $product) {
                if (! DB::table('order_items')->where('product_id', $product->id)->exists()) {
                    if (! $dryRun) {
                        DB::table('cart_items')->where('product_id', $product->id)->delete();
                        DB::table('wishlists')->where('product_id', $product->id)->delete();
                        $product->delete();
                    }
                    $testProductsRemoved++;
                }
            }

            // 3. Empty categories
            if ($dryRun) {
                $emptyCategoriesRemoved = Category::query()->doesntHave('products')->count();
            } else {
                $emptyCategoriesRemoved = Category::query()->doesntHave('products')->delete();
            }

            // 4. Test users without orders
            $testUsersQuery = User::query()
                ->where(function ($q): void {
                    $q->where('email', 'test@example.com')
                        ->orWhere('email', 'like', '%@bsuper.test');
                })
                ->doesntHave('orders');

            if ($dryRun) {
                $testUsersRemoved = $testUsersQuery->count();
            } else {
                $testUsersRemoved = $testUsersQuery->delete();
            }
        });

        $this->info("Duplicate products removed: {$duplicatesRemoved} (deactivated due to orders: {$duplicatesDeactivated})");
        $this->info("Test/inactive products removed: {$testProductsRemoved}");
        $this->info("Empty categories removed: {$emptyCategoriesRemoved}");
        $this->info("Test users removed: {$testUsersRemoved}");

        return self::SUCCESS;
    }
}

