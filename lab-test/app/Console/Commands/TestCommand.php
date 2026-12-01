<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Symfony\Component\Process\Process;

class TestCommand extends Command
{
    protected $signature = 'test {path? : The test file or directory to run} {--filter= : Run tests whose names match the filter}';

    protected $description = 'Run the application tests';

    public function handle(): int
    {
        $phpunit = base_path('vendor/bin/phpunit');

        if (! is_file($phpunit)) {
            $this->error('PHPUnit is not installed. Run "composer install" first.');

            return self::FAILURE;
        }

        $arguments = [PHP_BINARY, $phpunit, '--testdox'];

        if ($path = $this->argument('path')) {
            $arguments[] = $path;
        }

        if ($filter = $this->option('filter')) {
            $arguments[] = '--filter';
            $arguments[] = $filter;
        }

        $process = new Process($arguments, base_path());
        $process->run(function (string $type, string $output): void {
            $this->output->write($output);
        });

        return $process->getExitCode() ?? self::FAILURE;
    }
}
