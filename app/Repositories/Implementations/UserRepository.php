<?php

namespace App\Repositories\Implementations;

use App\Models\User;
use App\Repositories\Interfaces\UserRepositoryInterface;

class UserRepository implements UserRepositoryInterface
{
    public function findById(int $id): User
    {
        return User::findOrFail($id);
    }

    public function create(array $data): User
    {
        return User::create($data);
    }

    public function findByEmailOrPhone(string $emailOrPhone): ?User
    {
        return User::where('email', $emailOrPhone)
            ->orWhere('phone', $emailOrPhone)
            ->first();
    }
}
