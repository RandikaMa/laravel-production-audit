<?php

namespace Randika\LaravelAudit;

use Illuminate\Support\ServiceProvider;
use Randika\LaravelAudit\Checks\AppKeyCheck;
use Randika\LaravelAudit\Checks\CacheDriverCheck;
use Randika\LaravelAudit\Checks\ConfigCachedCheck;
use Randika\LaravelAudit\Checks\DebugModeCheck;
use Randika\LaravelAudit\Commands\AuditCommand;
use Randika\LaravelAudit\Checks\JobTriesCheck;
use Randika\LaravelAudit\Checks\QueueSyncCheck;

class AuditServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../config/audit.php', 'audit');

        $this->app->singleton(AuditRunner::class, function () {
            $checks = [
                new DebugModeCheck(),
                new AppKeyCheck(),
                new QueueSyncCheck(),
                new CacheDriverCheck(),
                new ConfigCachedCheck(),
                new JobTriesCheck(),
            ];

            $disabled = config('audit.disabled', []);

            $checks = array_values(array_filter(
                $checks,
                fn ($check) => ! in_array($check->id(), $disabled, true)
            ));

            return new AuditRunner($checks);
        });
    }

    public function boot(): void
    {
        if($this->app->runningInConsole()) {
            $this->commands([AuditCommand::class]);
        }

        $this->publishes([
            __DIR__.'/../config/audit.php' => config_path('audit.php'),
        ], 'audit-config');
    }
}