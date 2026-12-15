<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Models\User;

class ProfileRepository
{
    /**
     * @param array<string, mixed> $data
     */
    public function update(User $user, array $data): User
    {
        $user->update($data);

        return $user->refresh();
    }
}

