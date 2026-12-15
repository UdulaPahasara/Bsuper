<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Models\User;
use App\Models\Wishlist;
use Illuminate\Database\Eloquent\Collection;

class WishlistRepository
{
    /**
     * @return Collection<int, Wishlist>
     */
    public function listForUser(User $user): Collection
    {
        return Wishlist::query()
            ->with('product.category')
            ->where('user_id', $user->id)
            ->latest('id')
            ->get();
    }

    public function add(int $userId, int $productId): Wishlist
    {
        return Wishlist::query()
            ->firstOrCreate([
                'user_id' => $userId,
                'product_id' => $productId,
            ])
            ->load('product.category');
    }

    public function remove(int $userId, int $productId): int
    {
        return Wishlist::query()
            ->where('user_id', $userId)
            ->where('product_id', $productId)
            ->delete();
    }
}

