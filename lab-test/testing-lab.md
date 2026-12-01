# Testing Lab

## What is testing?

Software testing means checking that a program behaves as expected. A test runs code with chosen inputs and compares the result with an expected result. For example, adding `3` and `5` should return `8`.

## Why do we use tests?

Tests help us find mistakes early and confirm that a change has not broken behavior that used to work. They make it easier to change or improve code because we can run the checks again and see which expected behaviors still work.

In this lab, the calculator has unit tests: each test checks one calculation independently. PHPUnit runs the tests, and Laravel lets us start them with an Artisan command.

## Run the tests

From the `lab-test` directory, run:

```powershell
php artisan test
```

Each test is listed by name. A checkmark means it passed; a failure includes details about the expected and actual values.

## Read a test

For example, `tests/Unit/CalculatorTest.php` contains:

```php
self::assertSame(15.0, $calculator->multiply(3, 5));
```

This checks that multiplying `3` by `5` returns exactly `15.0`. The first argument is the expected value; the second is the actual result from the calculator. `assertSame` also checks that the value has the same type.

## Exercise: see a test find a bug

1. Open `app/Support/Calculator.php`.
2. In `multiply`, temporarily change `*` to `+`.
3. Run only the calculator tests:

   ```powershell
   php artisan test tests/Unit/CalculatorTest.php
   ```

4. Find the failed multiplication test and compare the expected result with the actual result.
5. Change `+` back to `*` and rerun the command. Confirm that the multiplication test passes.

Restore the correct multiplication function when you finish.

## Next step

A better way to build and verify features is Test-Driven Development (TDD).
