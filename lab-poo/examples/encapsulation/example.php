<?php

final class Task
{
    private string $status = 'todo';

    public function start(): void
    {
        if ($this->status !== 'todo') {
            throw new LogicException('Only a todo task can be started.');
        }

        $this->status = 'in progress';
    }

    public function complete(): void
    {
        if ($this->status !== 'in progress') {
            throw new LogicException('A task must be started before it can be completed.');
        }

        $this->status = 'done';
    }

    public function status(): string
    {
        return $this->status;
    }
}

$task = new Task();

try {
    $task->complete();
} catch (LogicException $exception) {
    echo 'Rejected: ' . $exception->getMessage() . PHP_EOL;
}

$task->start();
$task->complete();
echo 'Task status: ' . $task->status() . PHP_EOL;
