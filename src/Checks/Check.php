<?php

namespace Randika\LaravelAudit\Checks;

use Randika\LaravelAudit\Result;

interface Check
{
    public function id(): string;
    public function title(): string;
    public function run(): Result;
}