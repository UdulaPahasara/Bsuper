<?php

declare(strict_types=1);

namespace App\Services\Concerns;

use Illuminate\Support\Str;

trait GeneratesUniqueSlug
{
    /**
     * Generate a unique URL-safe slug using the provided existence check callback.
     *
     * @param callable(string): bool $existsCheck
     */
    protected function generateUniqueSlug(string $source, callable $existsCheck): string
    {
        $baseSlug = Str::slug($source);
        if ($baseSlug === '') {
            $baseSlug = 'item';
        }

        $slug = $baseSlug;
        $counter = 2;

        while ($existsCheck($slug)) {
            $slug = "{$baseSlug}-{$counter}";
            $counter++;
        }

        return $slug;
    }
}

