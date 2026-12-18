<?php

namespace Randika\LaravelAudit\Tests\Checks;

use Randika\LaravelAudit\Checks\JobTriesCheck;
use Randika\LaravelAudit\Result;
use Randika\LaravelAudit\Tests\TestCase;

class JobTriesCheckTest extends TestCase
{
    public function test_passes_when_no_jobs_directory_exists(): void
    {
        $result = (new JobTriesCheck())->run();

        $this->assertSame(Result::PASS, $result->status);
    }
}