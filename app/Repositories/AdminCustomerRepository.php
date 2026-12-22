<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Models\User;
use Illuminate\Database\Eloquent\Collection;

class AdminCustomerRepository
{
    /**
     * @return Collection<int, User>
     */
    public function listCustomers(?string $search = null): Collection
    {
        return User::query()
            ->where('role', 'customer')
            ->withCount('orders')
            ->withSum('orders as total_spent', 'total_amount')
            ->when($search !== null && trim($search) !== '', function ($query) use ($search): void {
                $term = '%' . mb_strtolower(trim($search)) . '%';
                $query->where(function ($q) use ($term): void {
                    $q->whereRaw('LOWER(name) LIKE ?', [$term])
                        ->orWhereRaw('LOWER(email) LIKE ?', [$term])
                        ->orWhereRaw('LOWER(COALESCE(phone, \'\')) LIKE ?', [$term]);
                });
            })
            ->latest('id')
            ->get();
    }

    public function findCustomer(int $customerId): ?User
    {
        return User::query()
            ->where('role', 'customer')
            ->withCount('orders')
            ->withSum('orders as total_spent', 'total_amount')
            ->with([
                'addresses',
                'orders' => fn ($query) => $query->latest('id')->limit(10),
            ])
            ->find($customerId);
    }

    public function hasOrders(User $customer): bool
    {
        return $customer->orders()->exists();
    }

    public function delete(User $customer): bool
    {
        return (bool) $customer->delete();
    }
}

