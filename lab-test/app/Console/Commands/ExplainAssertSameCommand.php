<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class ExplainAssertSameCommand extends Command
{
    protected $signature = 'explain:assert-same';

    protected $description = 'Explain PHPUnit’s self::assertSame assertion';

    public function handle(): int
    {
        $this->line('self::assertSame($expected, $actual) checks that the actual result is exactly the expected value, including its type.');
        $this->newLine();
        $this->line('Example from this lab: self::assertSame(8.0, $calculator->add(3, 5));');
        $this->line('The test passes when add(3, 5) returns the float 8.0. It fails if the value or type differs.');

        return self::SUCCESS;
    }
}
