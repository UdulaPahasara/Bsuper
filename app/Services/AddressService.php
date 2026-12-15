<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\CustomerAddress;
use App\Models\User;
use App\Repositories\AddressRepository;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class AddressService
{
    public function __construct(
        private readonly AddressRepository $addresses,
    ) {}

    /**
     * @return Collection<int, CustomerAddress>
     */
    public function listForUser(User $user): Collection
    {
        return $this->addresses->listForUser($user);
    }

    /**
     * @param array<string, mixed> $data
     */
    public function createForUser(User $user, array $data): CustomerAddress
    {
        return DB::transaction(function () use ($user, $data): CustomerAddress {
            $isDefault = (bool) ($data['is_default'] ?? false);

            if ($isDefault) {
                $this->addresses->clearDefaultForUser($user->id);
            }

            $data['user_id'] = $user->id;
            $data['is_default'] = $isDefault;

            return $this->addresses->create($data);
        });
    }

    /**
     * @param array<string, mixed> $data
     */
    public function updateForUser(User $user, CustomerAddress $address, array $data): CustomerAddress
    {
        $this->ensureOwnership($user, $address);

        return DB::transaction(function () use ($user, $address, $data): CustomerAddress {
            $isDefault = (bool) ($data['is_default'] ?? $address->is_default);

            if ($isDefault) {
                $this->addresses->clearDefaultForUser($user->id, $address->id);
            }

            $data['is_default'] = $isDefault;

            return $this->addresses->update($address, $data);
        });
    }

    public function deleteForUser(User $user, CustomerAddress $address): void
    {
        $this->ensureOwnership($user, $address);

        $this->addresses->delete($address);
    }

    public function setDefaultForUser(User $user, CustomerAddress $address): CustomerAddress
    {
        $this->ensureOwnership($user, $address);

        return DB::transaction(function () use ($user, $address): CustomerAddress {
            $this->addresses->clearDefaultForUser($user->id, $address->id);

            return $this->addresses->update($address, ['is_default' => true]);
        });
    }

    private function ensureOwnership(User $user, CustomerAddress $address): void
    {
        if ($address->user_id !== $user->id) {
            abort(403, 'You do not have permission to access this address.');
        }
    }
}

