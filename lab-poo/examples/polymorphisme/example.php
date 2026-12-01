<?php

interface Estimable
{
    public function label(): string;

    public function estimateHours(): int;
}

final class ResearchTask implements Estimable
{
    public function label(): string
    {
        return 'Research';
    }

    public function estimateHours(): int
    {
        return 2;
    }
}

final class DevelopmentTask implements Estimable
{
    public function label(): string
    {
        return 'Development';
    }

    public function estimateHours(): int
    {
        return 5;
    }
}

function printEstimate(Estimable $task): void
{
    echo $task->label() . ': ' . $task->estimateHours() . ' hours' . PHP_EOL;
}

$tasks = [new ResearchTask(), new DevelopmentTask()];

foreach ($tasks as $task) {
    printEstimate($task);
}
