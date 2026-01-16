<?php

namespace App\Services\Implementations;

use App\Services\Interfaces\FeeCalculatorInterface;

class WithdrawalFeeCalculator implements FeeCalculatorInterface
{
    private const RATE = 0.01;

    public function calculate(float $amount): float
    {
        return round($amount * self::RATE, 2);
    }
}
