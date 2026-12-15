<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Product;
use App\Repositories\ProductRepository;
use App\Services\Concerns\GeneratesUniqueSlug;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class ProductService
{
    use GeneratesUniqueSlug;

    public function __construct(
        private readonly ProductRepository $products,
    ) {}

    /**
     * @param array<string, mixed> $filters
     * @return Collection<int, Product>
     */
    public function list(array $filters = []): Collection
    {
        return $this->products->list($filters);
    }

    /**
     * @param array<string, mixed> $data
     */
    public function create(array $data, ?UploadedFile $image = null): Product
    {
        unset($data['image']);

        $data['slug'] = $this->generateUniqueSlug(
            (string) $data['name'],
            fn (string $slug): bool => $this->products->slugExists($slug),
        );
        $data['min_stock_qty'] = $data['min_stock_qty'] ?? 0;
        $data['is_active'] = $data['is_active'] ?? true;

        if ($image !== null) {
            $data['image_path'] = Storage::disk('public')->putFile('products', $image);
        }

        return $this->products->create($data);
    }

    /**
     * @param array<string, mixed> $data
     */
    public function update(Product $product, array $data, ?UploadedFile $image = null): Product
    {
        unset($data['image']);

        if (isset($data['name']) && $data['name'] !== $product->name) {
            $data['slug'] = $this->generateUniqueSlug(
                (string) $data['name'],
                fn (string $slug): bool => $this->products->slugExists($slug, $product->id),
            );
        }

        if ($image !== null) {
            $newPath = Storage::disk('public')->putFile('products', $image);
            $this->deleteImageFile($product->image_path);
            $data['image_path'] = $newPath;
        }

        return $this->products->update($product, $data);
    }

    public function delete(Product $product): void
    {
        $this->deleteImageFile($product->image_path);
        $this->products->delete($product);
    }

    private function deleteImageFile(?string $imagePath): void
    {
        if (! empty($imagePath)) {
            Storage::disk('public')->delete($imagePath);
        }
    }
}

