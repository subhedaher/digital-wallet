<?php

namespace App\Services\Interfaces;

interface FeeCalculatorInterface
{
    public function calculate(float $amount): float;
}
