<?php

namespace App\DTOs;

use App\Enums\TransactionTypeEnum;
use App\Http\Requests\TransactionRequest;
use Carbon\Carbon;

class TransactionFilterDTO
{
    public function __construct(
        public readonly ?TransactionTypeEnum $type,
        public readonly ?Carbon $from,
        public readonly ?Carbon $to,
        public readonly int $perPage,
    ) {}

    public static function fromRequest(TransactionRequest $request): self
    {
        return new self(
            type: $request->filled('type')
                ? TransactionTypeEnum::from($request->type)
                : null,

            from: $request->filled('from')
                ? Carbon::parse($request->from)->startOfDay()
                : null,

            to: $request->filled('to')
                ? Carbon::parse($request->to)->endOfDay()
                : null,

            perPage: (int) $request->input('per_page', 15),
        );
    }
}
