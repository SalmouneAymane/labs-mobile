<?php

namespace Tests\Unit;


use App\Support\Calculator;
use PHPUnit\Framework\TestCase;

class CalculatorTest extends TestCase
{
    public function test_it_adds_two_numbers(): void
    {
        $calculator = new Calculator();

        self::assertSame(8.0, $calculator->add(3, 5));
    }

    public function test_it_multiplies_two_numbers(): void
    {
        $calculator = new Calculator();

        self::assertSame(15.0, $calculator->multiply(3, 5));
    }

    public function test_it_subtracts_the_second_number_from_the_first(): void
    {
        $calculator = new Calculator();

        self::assertSame(2.0, $calculator->subtract(5, 3));
    }
}
