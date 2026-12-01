<?php

namespace App\Http\Controllers;

use App\Support\Calculator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CalculatorController
{
    public function index(): View
    {
        return view('calculator');
    }

    public function calculate(Request $request, Calculator $calculator): View|RedirectResponse
    {
        $validated = $request->validate([
            'first_number' => ['required', 'numeric'],
            'operation' => ['required', 'in:add,multiply,subtract'],
            'second_number' => ['required', 'numeric'],
        ]);

        $firstNumber = (float) $validated['first_number'];
        $secondNumber = (float) $validated['second_number'];

        $result = match ($validated['operation']) {
            'add' => $calculator->add($firstNumber, $secondNumber),
            'multiply' => $calculator->multiply($firstNumber, $secondNumber),
            'subtract' => $calculator->subtract($firstNumber, $secondNumber),
        };

        return view('calculator', [
            'firstNumber' => $firstNumber,
            'secondNumber' => $secondNumber,
            'operation' => $validated['operation'],
            'result' => $result,
        ]);
    }
}
