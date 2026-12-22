<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\User;
use App\Repositories\AdminCustomerRepository;
use Illuminate\Database\Eloquent\Collection;

class AdminCustomerService
{
    public function __construct(
        private readonly AdminCustomerRepository $customers,
    ) {}

    /**
     * @return Collection<int, User>
     */
    public function list(?string $search = null): Collection
    {
        return $this->customers->listCustomers($search);
    }

    public function show(int $customerId): User
    {
        $customer = $this->customers->findCustomer($customerId);
        if ($customer === null) {
            abort(404, 'Customer not found.');
        }

        return $customer;
    }

    public function delete(int $customerId): void
    {
        $customer = $this->show($customerId);

        if ($this->customers->hasOrders($customer)) {
            abort(409, 'Cannot delete a customer with existing orders.');
        }

        $this->customers->delete($customer);
    }
}

