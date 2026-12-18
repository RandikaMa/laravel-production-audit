<?php

namespace Randika\LaravelAudit\Tests\Checks;

use Randika\LaravelAudit\Checks\DebugModeCheck;
use Randika\LaravelAudit\Result;
use Randika\LaravelAudit\Tests\TestCase;

class DebugModeCheckTest extends TestCase
{
    public function test_fails_when_debug_is_enabled(): void
    {
        config(['app.debug' => true]);

        $result = (new DebugModeCheck())->run();

        $this->assertSame(Result::FAIL, $result->status);
    }

    public function test_passes_when_debug_is_disabled(): void
    {
        config(['app.debug' => false]);

        $result = (new DebugModeCheck())->run();

        $this->assertSame(Result::PASS, $result->status);
    }
}