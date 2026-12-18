<?php

namespace Randika\LaravelAudit\Tests;

use Illuminate\Support\Facades\Artisan;

class AuditCommandTest extends TestCase
{
    public function test_returns_failure_when_a_check_fails(): void
    {
        config(['app.debug' => true]);

        $this->artisan('app:audit', ['--only' => 'app.debug'])
            ->assertExitCode(1);
    }

    public function test_returns_success_when_all_selected_checks_pass(): void
    {
        config(['app.debug' => false]);

        $this->artisan('app:audit', ['--only' => 'app.debug'])
            ->assertExitCode(0);
    }

    public function test_only_option_filters_checks(): void
    {
        config(['app.debug' => true]);

        Artisan::call('app:audit', ['--only' => 'app.key']);
        $output = Artisan::output();

        $this->assertStringContainsString('APP_KEY', $output);
        $this->assertStringNotContainsString('APP_DEBUG', $output);
    }

    public function test_json_output_is_valid(): void
    {
        config(['app.debug' => true]);

        Artisan::call('app:audit', ['--format' => 'json', '--only' => 'app.debug']);
        $payload = json_decode(Artisan::output(), true);

        $this->assertIsArray($payload);
        $this->assertSame('app.debug', $payload[0]['id']);
        $this->assertSame('fail', $payload[0]['status']);
        $this->assertArrayHasKey('hint', $payload[0]);
        $this->assertNotNull($payload[0]['hint']);
    }
    public function test_fail_on_warning_returns_failure(): void
    {
        config([
            'app.debug' => false,
            'queue.default' => 'redis',
            'cache.default' => 'redis,'
        ]);

        $this->artisan('app:audit', ['--fail-on-warning' => true])
            ->assertExitCode(1);
    }

    public function test_fail_on_warning_returns_success(): void
    {
        config([
            'app.debug' => false,
            'queue.default' => 'redis',
            'cache.default' => 'redis',
        ]);

        $this->artisan('app:audit')
            ->assertExitCode(0);
    }

    public function test_disabled_checks_are_skipped(): void
    {
        config(['audit.disabled' => ['app.debug', 'queue.sync', 'cache.default']]);

        \Illuminate\Support\Facades\Artisan::call('app:audit', ['--format' => 'json']);
        $payload = json_decode(\Illuminate\Support\Facades\Artisan::output(), true);
        $ids = array_column($payload, 'id');

        $this->assertNotContains('app.debug', $ids);
        $this->assertNotContains('queue.sync', $ids);
        $this->assertNotContains('cache.default', $ids);
        $this->assertContains('app.key', $ids);
    }
}