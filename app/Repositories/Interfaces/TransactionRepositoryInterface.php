<?php

namespace App\Repositories\Interfaces;

use App\DTOs\TransactionFilterDTO;

interface TransactionRepositoryInterface
{
    public function paginateByWalletId(int $walletId, TransactionFilterDTO $filters);
}
