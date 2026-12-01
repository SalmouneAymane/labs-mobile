# Calculator Lab

A small Laravel 12 app for adding, multiplying, and subtracting two numbers. Requires PHP 8.2+ and Composer.

## Run the app

From this directory, install dependencies and start Laravel:

```powershell
composer install
Copy-Item .env.example .env # only if .env does not exist
php artisan key:generate    # only when setting up the app
php artisan serve
```

Open the URL shown by Artisan (usually `http://127.0.0.1:8000`), choose an operation, enter two numbers, and select **Calculate**.

## Run tests

For the quickest introduction, start with the standalone one-file example. It contains both the `add` function and its test, and needs no Laravel or PHPUnit setup:

```powershell
php one-file-test.php
```

It prints `PASS` when `add(3, 5)` returns `8`. Change the `+` in the function to `-` and rerun it to see the test fail. Change it back afterward.

The rest of this lab shows the same idea using PHPUnit in separate files:

```powershell
php artisan test
```

Tests are listed by name with a pass or failure result. To run one file, pass its path:

```powershell
php artisan test tests/Unit/CalculatorTest.php
```

To see what `self::assertSame` means in the unit tests, run:

```powershell
php artisan explain:assert-same
```

## See a test catch a bug

In `app/Support/Calculator.php`, temporarily break multiplication by changing `*` to `+`:

```php
return $firstNumber + $secondNumber;
```

Run the calculator tests:

```powershell
php artisan test tests/Unit/CalculatorTest.php
```

The multiplication test fails because `3 × 5` returns `8` instead of `15`. Fix the function by changing `+` back to `*`, then run the command again to see the test pass. This is a temporary exercise; restore the correct code when you are done.

## Code map

- `app/Support/Calculator.php` — calculation methods
- `app/Http/Controllers/CalculatorController.php` — form handling
- `resources/views/calculator.blade.php` — calculator page
- `tests/Unit/CalculatorTest.php` — unit tests
