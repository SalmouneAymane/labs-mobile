---
marp: true
theme: default
paginate: true
size: 16:9
---

# Testing Lab

### Student: ____________________  ·  Supervisor: ____________________

Laravel calculator · PHP · PHPUnit

---

## Presentation plan

1. What software testing checks
2. Why tests are useful
3. Read a PHPUnit assertion
4. Break multiplication and watch its test fail
5. Fix the function and rerun the test

---

## Introduction & technical stack

This lab uses a small calculator to show how tests check program behavior.

- **PHP** implements the calculator.
- **PHPUnit** runs automated tests.
- **Laravel Artisan** starts the test command.

Quick start, from the `lab-test` directory:

```powershell
php artisan test
```

---

## Definitions: testing

Software testing checks whether a program behaves as expected.

Give the program an input, observe its result, and compare it with the expected result.

**Example:** `3 + 5` should return `8`.

---

## Definitions: unit test

A unit test checks one small piece of code independently.

In this lab, tests check addition, multiplication, and subtraction separately.

**Why test?** Find mistakes early and check that code changes have not broken behavior that already worked.

---

## Read the assertion

From `tests/Unit/CalculatorTest.php`:

```php
self::assertSame(15.0, $calculator->multiply(3, 5));
```

- `15.0` is the expected value.
- The method call produces the actual value.
- `assertSame` checks value and type.

---

## Problem: multiplication is broken

Temporarily change the multiplication method in `app/Support/Calculator.php` from `*` to `+`:

```php
return $firstNumber + $secondNumber;
```

Now `multiply(3, 5)` returns `8` instead of `15`.

---

## Solution: let the test show the bug

Run the focused test from `lab-test`:

```powershell
php artisan test tests/Unit/CalculatorTest.php
```

The multiplication test fails and shows the expected and actual values. Change `+` back to `*` and run the command again. The test passes.

---

## Deliverable

You have seen a test detect a bug and confirm its fix.

**Next step:** Test-Driven Development (TDD).
