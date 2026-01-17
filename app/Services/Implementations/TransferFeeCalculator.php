<?php

namespace App\Services\Implementations;

use App\Services\Interfaces\FeeCalculatorInterface;

class TransferFeeCalculator implements FeeCalculatorInterface
{
    public function calculate(float $amount): float
    {
        return 1;
    }
}
