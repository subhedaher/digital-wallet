<?php

namespace App\Repositories\Implementations;

use App\Models\Wallet;
use App\Repositories\Interfaces\WalletRepositoryInterface;

class WalletRepository implements WalletRepositoryInterface
{
    public function findByUserId(int $userId): Wallet
    {
        return Wallet::where('user_id', $userId)->firstOrFail();
    }

    public function findByUserPhone(string $phone): Wallet
    {
        return Wallet::whereHas('user', function ($query) use ($phone) {
            $query->where('phone', $phone);
        })->firstOrFail();
    }
}
