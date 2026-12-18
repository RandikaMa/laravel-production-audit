<?php

namespace Randika\LaravelAudit\Checks;

use Illuminate\Contracts\Queue\ShouldQueue;
use Randika\LaravelAudit\Result;
use ReflectionClass;

class JobTriesCheck extends AbstractCheck
{
    public function id(): string
    {
        return 'queue.jobs.tries';
    }

    public function title(): string
    {
        return 'Queued jobs define $tries';
    }

    public function run(): Result
    {
        $dir = app_path('Jobs');

        if(! is_dir($dir)) {
            return Result::PASS('No app/Jobs directory found.');
        }

        $missing = [];

        foreach (glob($dir.'/*.php') as $file) {
            $class = 'App\\Jobs\\'.basename($file, '.php');

            if (! class_exists($class)) {
                continue;
            }

            if (! is_subclass_of($class, ShouldQueue::class)) {
                continue;
            }

            $reflection = new ReflectionClass($class);

            if (! $reflection->hasProperty('tries')) {
                $missing[] = $class;
            }
        }

        if ($missing !== []) {
            return Result::FAIL(
                'Jobs without $tries: '.implode(', ', $missing),
                'Add "public $tries = 3;" to each job so failed attempts are bounded'
            );
        }

        return Result::PASS('All queued jobs define $tries.');
    }
}