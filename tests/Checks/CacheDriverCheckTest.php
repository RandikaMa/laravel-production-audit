<?php

namespace Randika\LaravelAudit\Tests\Checks;

use Randika\LaravelAudit\Checks\CacheDriverCheck;
use Randika\LaravelAudit\Result;
use Randika\LaravelAudit\Tests\TestCase;

class CacheDriverCheckTest extends TestCase
{
    public function test_fails_when_driver_is_array(): void
    {
        config(['cache.default' => 'array']);

        $result = (new CacheDriverCheck())->run();

        $this->assertSame(Result::FAIL, $result->status);
    }

    public function test_passes_when_driver_is_not_array(): void
    {
        config(['cache.default' => 'redis']);

        $result = (new CacheDriverCheck())->run();

        $this->assertSame(Result::PASS, $result->status);
    }
}