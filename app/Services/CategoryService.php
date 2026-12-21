<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Category;
use App\Repositories\CategoryRepository;
use App\Services\Concerns\GeneratesUniqueSlug;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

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
    public function create(array $data, ?UploadedFile $image = null): Category
    {
        unset($data['image']);

        $data['slug'] = $this->generateUniqueSlug(
            (string) $data['name'],
            fn (string $slug): bool => $this->categories->slugExists($slug),
        );
        $data['is_active'] = $data['is_active'] ?? true;

        if ($image !== null) {
            $data['image_path'] = Storage::disk('public')->putFile('categories', $image);
        }

        return $this->categories->create($data);
    }

    /**
     * @param array<string, mixed> $data
     */
    public function update(Category $category, array $data, ?UploadedFile $image = null): Category
    {
        unset($data['image']);

        if (isset($data['name']) && $data['name'] !== $category->name) {
            $data['slug'] = $this->generateUniqueSlug(
                (string) $data['name'],
                fn (string $slug): bool => $this->categories->slugExists($slug, $category->id),
            );
        }

        if ($image !== null) {
            $newPath = Storage::disk('public')->putFile('categories', $image);
            $this->deleteImageFile($category->image_path);
            $data['image_path'] = $newPath;
        }

        return $this->categories->update($category, $data);
    }

    public function delete(Category $category): void
    {
        if ($this->categories->hasProducts($category)) {
            abort(409, 'Cannot delete category with existing products.');
        }

        $this->deleteImageFile($category->image_path);
        $this->categories->delete($category);
    }

    private function deleteImageFile(?string $imagePath): void
    {
        if (! empty($imagePath) && ! str_starts_with($imagePath, 'image/')) {
            Storage::disk('public')->delete($imagePath);
        }
    }
}

