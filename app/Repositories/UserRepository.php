<?php

namespace App\Repositories;

use App\Models\User;
use Illuminate\Pagination\LengthAwarePaginator;

class UserRepository
{
    public function paginate(array $filters = [], int $perPage = 20): LengthAwarePaginator
    {
        return User::where('role', User::ROLE_CUSTOMER)
            ->when($filters['search'] ?? null, fn($q, $s) => $q->where(fn($q) => $q->where('name', 'like', "%{$s}%")->orWhere('email', 'like', "%{$s}%")))
            ->latest()
            ->paginate($perPage)
            ->withQueryString();
    }

    public function find(int $id): User
    {
        return User::findOrFail($id);
    }

    public function totalCustomers(): int
    {
        return User::where('role', User::ROLE_CUSTOMER)->count();
    }
}
