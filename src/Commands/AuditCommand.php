<?php

namespace Randika\LaravelAudit\Commands;

use Illuminate\Console\Command;
use Randika\LaravelAudit\AuditRunner;
use Randika\LaravelAudit\Result;

class AuditCommand extends Command

{
    protected $signature = 'app:audit
    {--format=table : Output format (table|json)}
    {--only= : Comma-separated check ids to run}
    {--fail-on-warning : Return a non-zero exit code if warnings are present}';

    protected $description = 'Audit the Application for production readliness';

    public function handle(AuditRunner $runner): int
    {
        $results = $runner->run();

        $only = $this->option('only');
        if ($only !== null && $only !== '') {
            $ids = array_map('trim', explode(',', $only));
            $results = array_values(array_filter(
                $results,
                fn (array $r) => in_array($r['check']->id(), $ids, true)
            ));
        }

        if ($this->option('format') === 'json') {
            $this->outputJson($results);
        } else {
            $this->outputTable($results);
        }

        $failures = count(array_filter(
            $results,
            fn (array $r) => $r['result']->status === Result::FAIL
        ));

        $warnings = count(array_filter(
            $results,
            fn (array $r) => $r['result']->status === Result::WARN
        ));

        if ($failures > 0) {
            return self::FAILURE;
        }

        if ($this->option('fail-on-warning') && $warnings > 0){
            return self::FAILURE;
        }

        return self::SUCCESS;
    }

    private function outputTable(array $results): void
    {
        $rows = [];
        $hints = [];

        foreach ($results as $r) {
            $icon = match ($r['result']->status) {
                Result::PASS => '<info>✓</info>',
                RESULT::FAIL => '<info>✕</info>',
                default => '<comment>⌂</comment>',
            };

            $rows[] = [$icon, $r['check']->title(), $r['result']->message];

            if ($r['result']->hint !== null && $r['result']->status !== RESULT::PASS) {
                $hints[] = "-> {$r['check']->id()}: {$r['result']->hint}";
            }
        }

        $this->table(['', 'Check', 'Message'], $rows);

        foreach ($hints as $hint) {
            $this->line($hint);
        }
    }

    private function outputJson(array $results): void
    {
     
            $payload = array_map(fn (array $r) => [
                'id' => $r['check']->id(),
                'title' => $r['check']->title(),
                'status' => $r['result']->status,
                'message' => $r['result']->message,
                'hint' => $r['result']->hint,
            ], $results);

            $this->output->writeln(
                json_encode($payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
            );
    }
}