<?php

namespace App\DTOs;

use App\Http\Requests\WithdrawalRequest;

class WithdrawalDTO
{
    public function __construct(
        public float $amount,
    ) {}

    public static function fromRequest(WithdrawalRequest $request): self
    {
        return new self(
            $request->amount,
        );
    }
}
