# dply serverless Symfony demo

A minimal **Symfony application for DigitalOcean Functions** — the one-click
demo behind dply's serverless create flow.

This is a plain Symfony app. There is no serverless boilerplate in it, and no
`main()` handler: dply injects its OpenWhisk↔Symfony adapter as a repo-root
`index.php` at build time and overwrites it on every deploy. What you see here
is what you would write anyway.

## Deploy it

From dply: **Serverless → "Symfony demo"**. dply checks out this repo, runs
`composer install`, injects the adapter, deploys to a DigitalOcean Functions
namespace, and hands back an HTTPS URL.

## What it does

`GET /` renders a page reporting the Symfony and PHP versions it booted with.

`GET /api/hello?name=dply` →

```json
{
  "message": "Hello, dply!",
  "framework": "symfony",
  "symfony_version": "7.4.17",
  "php_version": "8.3.x",
  "powered_by": "dply serverless",
  "time": "2026-08-25T00:00:00+00:00"
}
```

## Running it locally

```bash
composer install
php -S localhost:8000 -t public
```

## How it runs on Functions

DigitalOcean Functions invokes a `main($args)` web action, and the action
filesystem is read-only apart from `/tmp`. The injected adapter handles both:

- it translates the raw web-action event into a Symfony `Request` and maps the
  `Response` back to `{statusCode, headers, body}`
- it points `APP_CACHE_DIR` and `APP_LOG_DIR` at `/tmp` **before** the Kernel
  is constructed, so the container compiles somewhere writable
- it serves files under `public/` directly, the way a webserver would in front
  of Symfony
- it keeps the booted Kernel warm across invocations in the same container

Two things this app does because of that, which are worth copying:

- **`framework.session: false`** — each invocation is isolated and there is no
  writable session store.
- **`APP_SECRET` comes from the environment.** dply generates and persists one
  on first deploy, so CSRF tokens and signed URIs stay stable across deploys.

## License

MIT
