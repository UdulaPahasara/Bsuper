<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Collection;

class ProductRepository
{
    /**
     * @param array<string, mixed> $filters
     * @return Collection<int, Product>
     */
    public function list(array $filters = []): Collection
    {
        $query = Product::query()->with('category');

        if (! empty($filters['search'])) {
            $search = mb_strtolower(trim((string) $filters['search']));
            $query->whereRaw('LOWER(name) LIKE ?', ["%{$search}%"]);
        }

        if (isset($filters['category_id']) && $filters['category_id'] !== '') {
            $query->where('category_id', (int) $filters['category_id']);
        }

        if (isset($filters['min_price']) && $filters['min_price'] !== '') {
            $query->whereRaw(
                'CAST(COALESCE(discount_price, price) AS DECIMAL(10, 2)) >= CAST(? AS DECIMAL(10, 2))',
                [(float) $filters['min_price']]
            );
        }

        if (isset($filters['max_price']) && $filters['max_price'] !== '') {
            $query->whereRaw(
                'CAST(COALESCE(discount_price, price) AS DECIMAL(10, 2)) <= CAST(? AS DECIMAL(10, 2))',
                [(float) $filters['max_price']]
            );
        }

        if (($filters['sort_by'] ?? null) === 'price') {
            $direction = strtolower((string) ($filters['sort_dir'] ?? 'asc')) === 'desc' ? 'desc' : 'asc';
            $query->orderByRaw("CAST(COALESCE(discount_price, price) AS DECIMAL(10, 2)) {$direction}");
        } else {
            $query->latest('id');
        }

        if (isset($filters['limit']) && is_numeric($filters['limit'])) {
            $query->limit(max(1, min(50, (int) $filters['limit'])));
        }

        return $query->get();
    }

    public function findById(int $id): ?Product
    {
        return Product::query()->with('category')->find($id);
    }

    /**
     * @param array<string, mixed> $data
     */
    public function create(array $data): Product
    {
        return Product::query()->create($data)->load('category');
    }

    /**
     * @param array<string, mixed> $data
     */
    public function update(Product $product, array $data): Product
    {
        $product->update($data);

        return $product->refresh()->load('category');
    }

    public function delete(Product $product): bool
    {
        return (bool) $product->delete();
    }

    public function slugExists(string $slug, ?int $ignoreId = null): bool
    {
        return Product::query()
            ->where('slug', $slug)
            ->when($ignoreId !== null, fn ($query) => $query->where('id', '!=', $ignoreId))
            ->exists();
    }
}

