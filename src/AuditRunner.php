<?php

namespace Randika\LaravelAudit;

use Randika\LaravelAudit\checks\check;

class AuditRunner
{
    /** @param array<Check> $checks */
    public function __construct(private array $checks) {}

    /**
     * @return array<array{check: Check, result: Result}>
     */
    public function run(): array
    {
        $results = [];

        foreach ($this->checks as $check) {
            $results[] = [
                'check' => $check,
                'result' => $check->run(),
            ];
        }

        return $results;
    }
}