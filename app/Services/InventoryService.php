<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\InventoryAdjustment;
use App\Models\Product;
use App\Models\User;
use App\Repositories\InventoryRepository;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class InventoryService
{
    public function __construct(
        private readonly InventoryRepository $inventory,
    ) {}

    /**
     * @param array<string, mixed> $filters
     * @return array<string, mixed>
     */
    public function overview(array $filters = []): array
    {
        $products = $this->inventory->getProductsForOverview($filters);

        return [
            'summary' => [
                'total_products' => $products->count(),
                'in_stock_count' => $products->where('availability_status', 'in_stock')->count(),
                'low_stock_count' => $products->where('availability_status', 'low_stock')->count(),
                'out_of_stock_count' => $products->where('availability_status', 'out_of_stock')->count(),
            ],
            'products' => $products,
        ];
    }

    /**
     * @return Collection<int, Product>
     */
    public function lowStock(): Collection
    {
        return $this->inventory->getLowStockProducts();
    }

    /**
     * @return Collection<int, InventoryAdjustment>
     */
    public function adjustments(?int $productId = null): Collection
    {
        return $this->inventory->listAdjustments($productId);
    }

    /**
     * @param array<string, mixed> $data
     */
    public function adjustStock(User $admin, array $data): InventoryAdjustment
    {
        return DB::transaction(function () use ($admin, $data): InventoryAdjustment {
            $product = $this->inventory->lockProduct((int) $data['product_id']);
            if ($product === null) {
                abort(404, 'Product not found.');
            }

            $normalizedType = $this->normalizeType((string) $data['type']);
            $rawQty = (int) $data['quantity_change'];

            $changeQty = match ($normalizedType) {
                'in' => abs($rawQty),
                'out' => -abs($rawQty),
                default => $rawQty,
            };

            $previousStock = $product->stock_qty;
            $newStock = $previousStock + $changeQty;

            if ($newStock < 0) {
                abort(422, "Resulting stock cannot be negative. Current stock: {$previousStock}.");
            }

            $product->update(['stock_qty' => $newStock]);

            return $this->inventory->createAdjustment([
                'product_id' => $product->id,
                'user_id' => $admin->id,
                'order_id' => null,
                'type' => $normalizedType,
                'change_qty' => $changeQty,
                'previous_qty' => $previousStock,
                'updated_qty' => $newStock,
                'reason' => $data['reason'] ?? null,
            ]);
        });
    }

    private function normalizeType(string $type): string
    {
        return match ($type) {
            'stock_in', 'restock', 'in' => 'in',
            'stock_out', 'out' => 'out',
            default => 'adjustment',
        };
    }
}

