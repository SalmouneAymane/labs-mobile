<?php

// The function we want to check.
function add(int $firstNumber, int $secondNumber): int
{
    return $firstNumber + $secondNumber;
}

// A tiny test: compare the expected answer with the actual answer.
$expected = 8;
$actual = add(3, 5);

if ($actual === $expected) {
    echo "PASS: 3 + 5 = 8\n";
} else {
    echo "FAIL: expected {$expected}, got {$actual}\n";
    exit(1);
}
