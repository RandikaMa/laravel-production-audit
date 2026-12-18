<?php 

namespace Randika\LaravelAudit\Checks;

use Randika\LaravelAudit\Result;

class CacheDriverCheck extends AbstractCheck
{
    public function id(): string
    {
        return 'cache.default';
    }

    public function title(): string
    {
        return 'Cache driver is not array';
    }

    public function run(): Result
    {
        $driver = config('cache.default');

        if ($driver === 'array') {
            return Result::FAIL(
                'Cache driver is "array". Cache is not shared across requests.',
                'Set CACHE_STORE = redis (or database, file) in your .env'
            );
        }

        return Result::PASS('Cache driver is "'.$driver.'".');
    }
}