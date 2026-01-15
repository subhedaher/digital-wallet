<?php

namespace App\Repositories\UnitOfWork;

use App\Repositories\Interfaces\UserRepositoryInterface;
use Illuminate\Support\Facades\DB;

class UnitOfWork implements UnitOfWorkInterface
{
    public function __construct(
        private UserRepositoryInterface $userRepo
    ) {}

    public function users(): UserRepositoryInterface
    {
        return $this->userRepo;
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
