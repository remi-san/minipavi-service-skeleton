# Structure

A service created from the skeleton is a home page asking for the user's name and greeting
them, with its controller, messages, container and functional test. It needs PHP 8.4 or later
(PHP-DI's lazy controllers use PHP 8.4's lazy objects), with the `mbstring` and `xml`
extensions.

## Its files

| Path | Role |
|---|---|
| `public/index.php` | entry point: the container's `KernelBuilder`, with the logger (PHP's error log, through Monolog) |
| `config/container.php` | the PHP-DI container's definitions: the framework's `KernelBuilder` from the environment (`CONTEXT_SECRET`, `SERVICE_URL`...), the routes and controllers (lazy), the pages, the messages |
| `src/Container.php` | the container, typed: `Container::build()->kernelBuilder()` |
| `config/pages/home.xml` | the home page (`type="template"`, its `{{name}}` given by the controller) |
| `config/messages.xml`, `src/AppMessage.php` | the texts shown on screen, and their enum |
| `src/Controller/HomeController.php` | the home screen's logic |
| `tests/HomeTest.php` | a user's session, with the framework's `ServiceTester` |
| `composer.json` | the dependencies (the framework as `^0.N`), and the checks' scripts ([Checks](checks.md)) |
| `mago.toml`, `phpunit.xml.dist` | the configuration of Mago and PHPUnit |
| `compose.yaml`, `Dockerfile`, `docker/nginx.conf` | the service in its own Docker stack ([Running it locally](running-locally.md)) |

### `public/index.php`

The only folder the web server serves is `public/`. Its `index.php` keeps PHP's errors off
the Minitel, makes a Monolog logger writing to PHP's error log, and runs the `Kernel` built
by the container's `KernelBuilder`, with that logger:

```php
Container::build()
    ->kernelBuilder()
    ->withLogger(new Logger('service', [$errorLog]))
    ->build()
    ->run();
```

`build()` throws there, at the first request, without `CONTEXT_SECRET`. The framework's
[Writing a service](https://github.com/remi-san/minipavi-service/blob/main/docs/service.md)
describes the `Kernel` and its clients.

### `config/container.php`

The service's objects are built by [PHP-DI](https://php-di.org/) from the definitions in
`config/container.php`, which both `public/index.php` and the tests use, so the tests run the
service as it is served:

- `KernelBuilder`: the framework's wiring, from the web server's environment, read here (the
  framework doesn't read it itself): the context signed with `CONTEXT_SECRET`, the service's
  URL (`SERVICE_URL`, or each request's host without it, with `TRUSTED_PROXIES`), the emulator
  (`EMULATOR_URL`, `GATEWAY_URL`, `SERVICES_INTERNAL_HOST`). `public/index.php` adds its
  logger, the tests leave the context unsigned.
- `Messages`: `config/messages.xml` over the framework's, checked to have every message of
  the framework (`FrameworkMessage`) and of the service (`AppMessage`).
- `page.<name>`, `controller.<name>`: each page parsed from its XML file, and its controller.
  The controllers are lazy: the router gets proxies, and a controller is only built, and its
  page parsed, when its route runs.
- `RouterBuilder`, `Router`: the routes, the first one given to the constructor being the
  default route, where connections start; `build()` fails if it isn't one of them.

`src/Container.php` reads the container's `KernelBuilder` with its type
(`Container::build()->kernelBuilder()`): add a method there for another object the service
needs out of it.

### Pages, messages and controllers

A screen is a page described in XML (`config/pages/`), and a controller showing it and
handling the keys (`src/Controller/`), on a route (`config/container.php`). The texts a
controller shows outside its page are messages (`config/messages.xml`), named by an enum
(`src/AppMessage.php`). [Your first screen](first-screen.md) adds one, and the framework
documents each of them:
[Pages](https://github.com/remi-san/minipavi-service/blob/main/docs/pages.md),
[Controllers](https://github.com/remi-san/minipavi-service/blob/main/docs/controllers.md),
[Messages](https://github.com/remi-san/minipavi-service/blob/main/docs/messages.md).

The XML files name the framework's XML Schemas (`xsi:noNamespaceSchemaLocation`, in
`vendor/remi-san/minipavi-service/schema/`), so an editor reading them completes and checks
them.

### Tests

`tests/HomeTest.php` scripts a user's session with the framework's `ServiceTester`, on the
container's `KernelBuilder` with an unsigned context (the context never leaves the test, so
it needs no `CONTEXT_SECRET`):

```php
$this->tester = ServiceTester::for(Container::build()->kernelBuilder()->withUnsignedContext());
```

The framework's
[Testing a service](https://github.com/remi-san/minipavi-service/blob/main/docs/testing.md)
documents its actions and assertions.

## Renaming the service

The skeleton's names are placeholders:

- In `composer.json`, give the service its own `name` (`vendor/my-service`) and
  `description`, and remove or change its `license` (the skeleton's is GPL-3.0-or-later).
- The `App\` namespace (`src/`) and `App\Tests\` (`tests/`) can stay. To change them,
  change `autoload` and `autoload-dev` in `composer.json`, the `namespace` and `use` lines of
  `src/`, `tests/` and `config/container.php`, then run `composer dump-autoload`.
- The page's title (`MON SERVICE`, in `config/pages/home.xml`, and in the test asserting it)
  and the logger's channel (`service`, in `public/index.php`) are the service's to change.

`composer analyse` finds a class still named with the old namespace, and `composer test` a
screen that changed.
