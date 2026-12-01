<?php

class Task
{
    public function __construct(
        protected string $title
    ) {
    }

    public function title(): string
    {
        return $this->title;
    }
}

final class DevelopmentTask extends Task
{
    public function description(): string
    {
        return 'Development task: ' . $this->title();
    }
}

$task = new DevelopmentTask('Add task filtering');
echo $task->description() . PHP_EOL;
