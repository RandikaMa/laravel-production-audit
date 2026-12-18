<?php

namespace Randika\LaravelAudit;

class Result
{
    public const PASS = 'pass';
    public const FAIL = 'fail';
    public const WARN = 'warn';

    public function __construct(
        public readonly string $status,
        public readonly string $message,
        public readonly ?string $hint = null,
    ) {}

    public static function pass(string $message): self
    {
        return new self(self::PASS, $message);
    }

    public static function fail(string $message, ?string $hint = null): self
    {
        return new self(self::FAIL, $message, $hint);
    } 

    public static function warn(string $message, ?string $hint = null): self
    {
        return new self(self::WARN, $message, $hint);
    }
}