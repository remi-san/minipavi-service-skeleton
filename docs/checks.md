# Checks

A created service has four checks, as Composer scripts:

```sh
composer test      # functional tests (the framework's ServiceTester)
composer lint      # its pages (the framework's minipavi lint)
composer cs        # formatting (Mago); composer cs-fix formats
composer analyse   # Mago's linter and static analyzer (mago.toml)
```

- **`composer test`** runs PHPUnit (`phpunit.xml.dist`) on `tests/`, which fails on any
  warning, notice, deprecation or risky test. The tests script users' sessions with the
  framework's `ServiceTester`, on the container's `KernelBuilder`:
  [Testing a service](https://github.com/remi-san/minipavi-service/blob/main/docs/testing.md).
- **`composer lint`** runs the framework's `minipavi lint` on `config/`: each page against
  the page format, with the service's messages (`--messages config/messages.xml`), as the
  service would parse it:
  [Command line](https://github.com/remi-san/minipavi-service/blob/main/docs/cli.md).
- **`composer cs`** checks the formatting with [Mago](https://mago.carthage.software)'s
  formatter (PER Coding Style), as the framework's; `composer cs-fix` formats the files.
- **`composer analyse`** runs Mago's linter and static analyzer, set in `mago.toml` as the
  framework's, on `src/`, `tests/`, `config/` and `public/`. Both fail on any issue, notes
  included.

## Updating the framework

The service requires the framework as `^0.N` (e.g. `^0.4`). In 0.x, a new minor version may
bring breaking changes, a patch version only features and fixes: `composer update` stays
within the minor version required. To move to the next one, read its
[release notes](https://github.com/remi-san/minipavi-service/releases), which list the
breaking changes first, then require it (`composer require remi-san/minipavi-service:^0.5`),
and run the checks.

## Working on the framework and the service together

To change the framework while trying it in the service, point the service at a local clone
of [remi-san/minipavi-service](https://github.com/remi-san/minipavi-service) with a `path`
repository in its `composer.json`. Composer symlinks the clone into `vendor/`, so edits to the
framework apply without reinstalling. Require the clone's branch (`dev-main`: a release's
`^0.N` doesn't match it), run `composer update remi-san/minipavi-service`, and don't commit
either change:

```json
{
    "require": { "remi-san/minipavi-service": "dev-main" },
    "repositories": [{ "type": "path", "url": "../minipavi-service" }]
}
```

In the Docker stack ([Running it locally](running-locally.md)), `vendor/` is mounted with the
service's folder, but a symlink to a folder outside it isn't: copy the clone instead
(`"options": {"symlink": false}`, and `composer update remi-san/minipavi-service` again after
each change), or mount it in `compose.yaml` at the path the symlink points to.

Working on the framework itself (its checks and tests):
[CONTRIBUTING.md](https://github.com/remi-san/minipavi-service/blob/main/CONTRIBUTING.md).
