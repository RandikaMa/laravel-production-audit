# laravel-production-audit

[![Latest Version on Packagist](https://img.shields.io/packagist/v/randikama/laravel-production-audit.svg)](https://packagist.org/packages/randikama/laravel-production-audit)
[![License: MIT](https://img.shields.io/badge/license-MIT-blue.svg)](LICENSE)

Laravel has good tools for *running* in production — Horizon, Pulse, Telescope —
but nothing that tells you whether your app is *configured* for it. This package
adds `php artisan app:audit`, which boots your app and checks the things that
break silently after deploy.

## Install

```bash
composer require randikama/laravel-production-audit
```

Requires PHP 8.2+ and Laravel 10, 11, or 12. The service provider is auto-discovered.

## Usage

```bash
php artisan app:audit
```

Sample output (run against a testbench app — hence the failures):

```
+---+------------------------------------+-----------------------------------------------------------+
|   | Check                              | Message                                                   |
+---+------------------------------------+-----------------------------------------------------------+
| ✘ | APP_DEBUG is disabled              | APP_DEBUG is enabled. Stack traces and environment...     |
| ✔ | APP_KEY is set                     | APP_KEY is set.                                           |
| ✘ | Queue driver is not sync           | Queue connection is "sync". Jobs run inline inside...     |
| ✘ | Cache driver is not array          | Cache driver is "array". Cache is not shared...           |
| ⚠ | Configuration is cached            | Configuration is not cached.                              |
| ✔ | Queued jobs define $tries          | No app/Jobs directory found.                              |
+---+------------------------------------+-----------------------------------------------------------+
  → app.debug: Set APP_DEBUG=false in your production .env
  → queue.sync: Set QUEUE_CONNECTION=database or redis in your .env
  → cache.default: Set CACHE_STORE=redis (or database, file) in your .env
  → config.cached: Run php artisan config:cache during deployment
```

### Options

```
--format=table|json     Output format (default: table)
--only=app.debug,...    Run only specific check ids
--fail-on-warning       Exit non-zero if any warning is present
```

### Exit codes

`0` — all checks pass
`1` — at least one check failed, or a warning was found with `--fail-on-warning`

## What it checks

| id | title | why it matters |
|---|---|---|
| `app.debug` | APP_DEBUG is disabled | Stack traces and env values leak to users |
| `app.key` | APP_KEY is set | Missing key breaks encryption and sessions |
| `queue.sync` | Queue driver is not sync | Sync jobs run inline, blocking the request |
| `cache.default` | Cache driver is not array | Array cache doesn't persist between requests |
| `config.cached` | Configuration is cached | Config is re-parsed on every request without cache |
| `queue.jobs.tries` | Queued jobs define $tries | Unbounded retries fill the queue on failure |

## CI usage

```bash
php artisan app:audit --format=json --fail-on-warning
```

The JSON output is an array of objects, each with `id`, `title`, `status`,
`message`, and `hint`:

```json
[
    {
        "id": "app.debug",
        "title": "APP_DEBUG is disabled",
        "status": "fail",
        "message": "APP_DEBUG is enabled. Stack traces and environment values can leak to users.",
        "hint": "Set APP_DEBUG=false in your production .env"
    }
]
```

## Disabling checks

```bash
php artisan vendor:publish --tag=audit-config
```

Then edit `config/audit.php`:

```php
return [
    'disabled' => [
        // 'queue.sync',
    ],
];
```

## Known limitations

- `queue.jobs.tries` only scans top-level `app/Jobs`; subdirectories aren't
  checked yet, and only classes in the `App\Jobs` namespace are inspected.
- `config.cached` is only tested on its warning path. The pass path needs an
  actually-cached config, which testbench doesn't provide.
- Custom check registration is planned for v0.2 — checks are currently
  registered in `AuditServiceProvider`.
- The tool reads current runtime config. If you run it outside the environment
  you're auditing (for example, locally against a production `.env`), you'll
  get results for the config that's loaded, not the one deployed.

## License

MIT — see [LICENSE](LICENSE).
