<?php

namespace Randika\LaravelAudit\Tests\Check;

use Randika\LaravelAudit\Checks\ConfigCachedCheck;
use Randika\LaravelAudit\Result;
use Randika\LaravelAudit\Tests\TestCase;

class ConfigCachedCheckTest extends TestCase
{
    public function test_warns_when_config_is_not_cached(): void
    {
        $result = (new ConfigCachedCheck())->run();

        $this->assertSame(Result::WARN, $result->status);
    }
}