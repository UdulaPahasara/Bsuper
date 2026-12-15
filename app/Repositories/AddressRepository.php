<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Models\CustomerAddress;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;

class AddressRepository
{
    /**
     * @return Collection<int, CustomerAddress>
     */
    public function listForUser(User $user): Collection
    {
        return CustomerAddress::query()
            ->where('user_id', $user->id)
            ->orderByDesc('is_default')
            ->latest('id')
            ->get();
    }

    /**
     * @param array<string, mixed> $data
     */
    public function create(array $data): CustomerAddress
    {
        return CustomerAddress::query()->create($data);
    }

    /**
     * @param array<string, mixed> $data
     */
    public function update(CustomerAddress $address, array $data): CustomerAddress
    {
        $address->update($data);

        return $address->refresh();
    }

    public function delete(CustomerAddress $address): bool
    {
        return (bool) $address->delete();
    }

    public function clearDefaultForUser(int $userId, ?int $exceptAddressId = null): void
    {
        CustomerAddress::query()
            ->where('user_id', $userId)
            ->when($exceptAddressId !== null, fn ($query) => $query->where('id', '!=', $exceptAddressId))
            ->update(['is_default' => false]);
    }
}

