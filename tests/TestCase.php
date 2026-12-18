<?php

namespace Randika\LaravelAudit\Tests;

use Orchestra\Testbench\TestCase as Orchestra;
use Randika\LaravelAudit\AuditServiceProvider;

abstract class TestCase extends Orchestra
{
    protected function getPackageProviders($app): array
    {
        return[AuditServiceProvider::class];
    }

    protected function defineEnvironment($app): void
    {
        $app['config']->set('app.key', 'base64:'.base64_encode(str_repeat('a', 32)));
        $app['config']->set('app.debug', false);
        $app['config']->set('queue.default', 'redis');
        $app['config']->set('cache.default', 'redis');
    }
}