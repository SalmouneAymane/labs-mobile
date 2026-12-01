<?php

namespace App\Support;

class Calculator
{
    public function add(float $firstNumber, float $secondNumber): float
    {
        return $firstNumber + $secondNumber;
    }

    public function multiply(float $firstNumber, float $secondNumber): float
    {
        return $firstNumber * $secondNumber;
    }

    public function subtract(float $firstNumber, float $secondNumber): float
    {
        return $firstNumber - $secondNumber;
    }
}
