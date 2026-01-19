<?php

namespace App\Repositories\UnitOfWork;

use App\Repositories\Interfaces\TransactionRepositoryInterface;
use App\Repositories\Interfaces\UserRepositoryInterface;
use App\Repositories\Interfaces\WalletRepositoryInterface;

interface UnitOfWorkInterface
{
    public function users(): UserRepositoryInterface;

    public function wallets(): WalletRepositoryInterface;

    public function transactions(): TransactionRepositoryInterface;

    public function beginTransaction(): void;

    public function commit(): void;

    public function rollback(): void;
}
