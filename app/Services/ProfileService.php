<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\User;
use App\Repositories\ProfileRepository;

class ProfileService
{
    public function __construct(
        private readonly ProfileRepository $profiles,
    ) {}

    public function getProfile(User $user): User
    {
        return $user;
    }

    /**
     * @param array<string, mixed> $data
     */
    public function updateProfile(User $user, array $data): User
    {
        return $this->profiles->update($user, $data);
    }
}

