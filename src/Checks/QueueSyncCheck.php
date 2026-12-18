<?php

namespace Randika\LaravelAudit\Checks;

use Randika\LaravelAudit\Result;

class QueueSyncCheck extends AbstractCheck
{
    public function id(): string
    {
        return 'queue.sync';
    }

    public function title(): string
    {
        return 'Queue driver is not sync';
    }

    public function run(): Result
    {
        if (config('queue.default') === 'sync') {
            return Result::FAIL(
                'Queue connection is "sync". Jobs run inline inside the request.',
                'Set QUEUE_CONNECTION=database or redis in your .env'
            );
        }

        return Result::PASS('Queue connection is "'.config('queue.default').'".');
    }
}