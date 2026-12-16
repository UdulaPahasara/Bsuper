<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Models\InventoryAdjustment;
use App\Models\Product;
use Illuminate\Database\Eloquent\Collection;

class InventoryRepository
{
    /**
     * @param array<string, mixed> $filters
     * @return Collection<int, Product>
     */
    public function getProductsForOverview(array $filters = []): Collection
    {
        $query = Product::query()->with('category:id,name,slug');

        if (! empty($filters['search'])) {
            $search = mb_strtolower(trim((string) $filters['search']));
            $query->whereRaw('LOWER(name) LIKE ?', ["%{$search}%"]);
        }

        if (($filters['filter'] ?? null) === 'low_stock') {
            $query->where('stock_qty', '>', 0)
                ->whereColumn('stock_qty', '<=', 'min_stock_qty');
        } elseif (($filters['filter'] ?? null) === 'out_of_stock') {
            $query->where('stock_qty', '<=', 0);
        }

        return $query->orderBy('stock_qty')->orderBy('name')->get();
    }

    /**
     * @return Collection<int, Product>
     */
    public function getLowStockProducts(): Collection
    {
        return Product::query()
            ->with('category:id,name,slug')
            ->whereColumn('stock_qty', '<=', 'min_stock_qty')
            ->orderBy('stock_qty')
            ->get();
    }

    public function lockProduct(int $productId): ?Product
    {
        return Product::query()->lockForUpdate()->find($productId);
    }

    /**
     * @param array<string, mixed> $data
     */
    public function createAdjustment(array $data): InventoryAdjustment
    {
        return InventoryAdjustment::query()
            ->create($data)
            ->load(['product:id,name,slug', 'user:id,name', 'order:id,order_number']);
    }

    /**
     * @return Collection<int, InventoryAdjustment>
     */
    public function listAdjustments(?int $productId = null): Collection
    {
        return InventoryAdjustment::query()
            ->with(['product:id,name,slug', 'user:id,name', 'order:id,order_number'])
            ->when($productId !== null, fn ($query) => $query->where('product_id', $productId))
            ->latest('id')
            ->get();
    }
}

