<?php

interface StatusTrackable
{
    public function getStatus(): string;

    public function moveTo(string $status): void;
}

final class ProjectTaskStatus implements StatusTrackable
{
    private string $status = 'todo';

    public function getStatus(): string
    {
        return $this->status;
    }

    public function moveTo(string $status): void
    {
        $allowedStatuses = ['todo', 'in progress', 'done'];

        if (!in_array($status, $allowedStatuses, true)) {
            throw new InvalidArgumentException('Unknown task status.');
        }

        $this->status = $status;
    }
}

$task = new ProjectTaskStatus();
$task->moveTo('in progress');
echo 'Task status: ' . $task->getStatus() . PHP_EOL;
