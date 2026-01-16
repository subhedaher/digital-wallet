<?php

namespace App\DTOs;

use App\Http\Requests\DepositRequest;

class DepositDTO
{
    public function __construct(
        public float $amount,
    ) {}

    public static function fromRequest(DepositRequest $request): self
    {
        return new self(
            $request->amount,
        );
    }
}
