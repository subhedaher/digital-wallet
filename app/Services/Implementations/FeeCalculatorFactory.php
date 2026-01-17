<?php

namespace App\Services\Implementations;

use App\Enums\TransactionTypeEnum;
use App\Services\Interfaces\FeeCalculatorInterface;

class FeeCalculatorFactory
{
    public static function make(TransactionTypeEnum $type): FeeCalculatorInterface
    {
        return match ($type) {
            TransactionTypeEnum::WITHDRAWAL => new WithdrawalFeeCalculator,
            TransactionTypeEnum::TRANSFER => new TransferFeeCalculator,
        };
    }
}
