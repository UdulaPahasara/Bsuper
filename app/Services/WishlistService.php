<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\User;
use App\Models\Wishlist;
use App\Repositories\WishlistRepository;
use Illuminate\Database\Eloquent\Collection;

class WishlistService
{
    public function __construct(
        private readonly WishlistRepository $wishlists,
    ) {}

    /**
     * @return Collection<int, Wishlist>
     */
    public function listForUser(User $user): Collection
    {
        return $this->wishlists->listForUser($user);
    }

    public function addForUser(User $user, int $productId): Wishlist
    {
        return $this->wishlists->add($user->id, $productId);
    }

    public function removeForUser(User $user, int $productId): void
    {
        $deleted = $this->wishlists->remove($user->id, $productId);

        if ($deleted === 0) {
            abort(404, 'Wishlist item not found.');
        }
    }
}

