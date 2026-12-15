<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Category;
use App\Repositories\CategoryRepository;
use App\Services\Concerns\GeneratesUniqueSlug;
use Illuminate\Database\Eloquent\Collection;

class CategoryService
{
    use GeneratesUniqueSlug;

    public function __construct(
        private readonly CategoryRepository $categories,
    ) {}

    /**
     * @return Collection<int, Category>
     */
    public function list(): Collection
    {
        return $this->categories->all();
    }

    /**
     * @param array<string, mixed> $data
     */
    public function create(array $data): Category
    {
        $data['slug'] = $this->generateUniqueSlug(
            (string) $data['name'],
            fn (string $slug): bool => $this->categories->slugExists($slug),
        );
        $data['is_active'] = $data['is_active'] ?? true;

        return $this->categories->create($data);
    }

    /**
     * @param array<string, mixed> $data
     */
    public function update(Category $category, array $data): Category
    {
        if (isset($data['name']) && $data['name'] !== $category->name) {
            $data['slug'] = $this->generateUniqueSlug(
                (string) $data['name'],
                fn (string $slug): bool => $this->categories->slugExists($slug, $category->id),
            );
        }

        return $this->categories->update($category, $data);
    }

    public function delete(Category $category): void
    {
        if ($this->categories->hasProducts($category)) {
            abort(409, 'Cannot delete category with existing products.');
        }

        $this->categories->delete($category);
    }
}

