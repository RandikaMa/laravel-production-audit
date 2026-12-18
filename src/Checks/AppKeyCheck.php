<?php

namespace Randika\LaravelAudit\Checks;

use Randika\LaravelAudit\Result;

class AppKeyCheck extends AbstractCheck
{
    public function id(): string
    {
        return 'app.key';
    }

    public function title(): string
    {
        return 'APP_KEY is set';
    }

    public function run(): Result
    {
        if (empty(config('app.key'))){
            return Result::fail(
                'APP_KEY is not set.',
                'Run php artisan key:generate'
            );
        }

        return Result::pass('APP_KEY is set');
    }
}