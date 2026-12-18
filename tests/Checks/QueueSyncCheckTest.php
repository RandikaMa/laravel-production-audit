<?php

namespace Randika\LaravelAudit\Tests\Checks;

use Randika\LaravelAudit\Checks\QueueSyncCheck;
use Randika\LaravelAudit\Result;
use Randika\LaravelAudit\Tests\TestCase;

class QueueSyncCheckTest extends TestCase
{
    public function test_fails_when_driver_is_sync(): void
    {
        config(['queue.default' => 'sync']);

        $result = (new QueueSyncCheck())->run();

        $this->assertSame(Result::FAIL, $result->status);
        $this->assertNotNull($result->hint);
    }

    public function test_passes_when_driver_is_not_sync(): void
    {
        config(['queue.default' => 'redis']);

        $result = (new QueueSyncCheck())->run();

        $this->assertSame(Result::PASS, $result->status);
    }
}