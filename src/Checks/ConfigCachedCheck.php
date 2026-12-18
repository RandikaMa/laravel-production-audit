<?php 

namespace Randika\LaravelAudit\Checks;

use Randika\LaravelAudit\Result;

class ConfigCachedCheck extends AbstractCheck
{
    public function id(): string
    {
        return 'config.cached';
    }

    public function title(): string
    {
        return 'Configuration is cached';
    }

    public function run(): Result
    {
        if(! app()->configurationIsCached()) {
            return Result::warn(
                'Configuration is not cached.',
                'Run php artisan config:cache during deployment'
            );
        }

        return Result::PASS('configuration is cached');
    }
}