<?php

abstract class ProjectTask
{
    public function __construct(
        private string $title,
        private int $estimateHours
    ) {
        if ($estimateHours < 0) {
            throw new InvalidArgumentException('The estimate cannot be negative.');
        }
    }

    abstract protected function category(): string;

    public function summary(): string
    {
        return sprintf(
            '%s task: %s (%d hours)',
            $this->category(),
            $this->title,
            $this->estimateHours
        );
    }
}

final class DevelopmentTask extends ProjectTask
{
    protected function category(): string
    {
        return 'Development';
    }
}

$task = new DevelopmentTask('Build the task list page', 4);
echo $task->summary() . PHP_EOL;
