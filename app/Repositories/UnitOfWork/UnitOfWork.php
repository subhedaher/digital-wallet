<?php

namespace App\Repositories\UnitOfWork;

use App\Repositories\Interfaces\TransactionRepositoryInterface;
use App\Repositories\Interfaces\UserRepositoryInterface;
use App\Repositories\Interfaces\WalletRepositoryInterface;
use Illuminate\Support\Facades\DB;

class UnitOfWork implements UnitOfWorkInterface
{
    public function __construct(
        private UserRepositoryInterface $userRepo,
        private WalletRepositoryInterface $walletRepo,
        private TransactionRepositoryInterface $transactionRepo,
    ) {}

    public function users(): UserRepositoryInterface
    {
        return $this->userRepo;
    }

    public function wallets(): WalletRepositoryInterface
    {
        return $this->walletRepo;
    }

    public function transactions(): TransactionRepositoryInterface
    {
        return $this->transactionRepo;
    }

    public function beginTransaction(): void
    {
        DB::beginTransaction();
    }

    public function commit(): void
    {
        DB::commit();
    }

    public function rollback(): void
    {
        DB::rollBack();
    }
}
