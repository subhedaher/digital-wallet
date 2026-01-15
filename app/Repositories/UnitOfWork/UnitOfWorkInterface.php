<?php

namespace App\Repositories\UnitOfWork;

use App\Repositories\Interfaces\UserRepositoryInterface;

interface UnitOfWorkInterface
{
    public function users(): UserRepositoryInterface;

    public function beginTransaction(): void;

    public function commit(): void;

    public function rollback(): void;
}
