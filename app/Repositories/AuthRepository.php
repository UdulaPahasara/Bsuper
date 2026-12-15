<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Models\User;

class AuthRepository
{
    /**
     * @param array<string, mixed> $data
     */
    public function createUser(array $data): User
    {
        return User::query()->create($data);
    }

    public function findByEmail(string $email): ?User
    {
        return User::query()->where('email', $email)->first();
    }

    public function updatePassword(User $user, string $hashedPassword): User
    {
        $user->update(['password' => $hashedPassword]);

        return $user->refresh();
    }
}

