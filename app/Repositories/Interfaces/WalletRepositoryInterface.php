<?php

namespace App\Repositories\Interfaces;

use App\Models\Wallet;

interface WalletRepositoryInterface
{
    public function findByUserId(int $userId): Wallet;

    public function findByUserPhone(string $phoneId): Wallet;
}
