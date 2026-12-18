<?php

namespace Randika\LaravelAudit\Checks;

use Randika\LaravelAudit\Result;

class DebugModeCheck extends AbstractCheck
{
    public function id(): string
    {
        return 'app.debug';
    }

    public function title(): string
    {
        return 'APP_DEBUG is disabled';
    }

    public function run(): Result
    {
        if(config('app.debug') === true){
            return Result::fail(
                'APP_DEBUG is enabled. Stack traces and environment values can leak to users.',
                'Set APP_DEBUG=false in your production .env'
            );
        }

        return Result::pass('APP_DEBUG is disabled.');
    }
}