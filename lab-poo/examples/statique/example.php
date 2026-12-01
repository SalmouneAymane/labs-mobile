<?php

final class ProjectTask
{
    private static int $createdCount = 0;
    private int $id;

    public function __construct(
        private string $title
    ) {
        self::$createdCount++;
        $this->id = self::$createdCount;
    }

    public static function createdCount(): int
    {
        return self::$createdCount;
    }

    public function description(): string
    {
        return sprintf('#%d %s', $this->id, $this->title);
    }
}

$firstTask = new ProjectTask('Write the project brief');
$secondTask = new ProjectTask('Review the project brief');

echo $firstTask->description() . PHP_EOL;
echo $secondTask->description() . PHP_EOL;
echo 'Tasks created: ' . ProjectTask::createdCount() . PHP_EOL;
