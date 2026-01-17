<?php

namespace App\DTOs;

use App\Http\Requests\TransferRequest;

class TransferDTO
{
    public function __construct(
        public float $amount,
        public string $phone,
        public ?string $note,
    ) {}

    public static function fromRequest(TransferRequest $request): self
    {
        return new self(
            $request->amount,
            $request->phone,
            $request->note,
        );
    }
}
