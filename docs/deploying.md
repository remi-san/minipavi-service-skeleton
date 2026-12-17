# Deploying

What a service built from the skeleton needs to run behind a real MiniPavi gateway, such as
minipavi.fr's, as far as it is known today. The skeleton's `compose.yaml` is for local
development ([Running it locally](running-locally.md)): it joins minipavi-stack's network and
publishes the service on this computer only.

## The server

- **PHP 8.4 or later**, with the extensions the framework requires (`composer.json`'s
  `ext-*`: `ctype`, `dom`, `filter`, `libxml`, `mbstring`, `simplexml`, `xmlreader`, which
  most PHP builds have; the official `php` images do).
- **Its dependencies, without the development ones**:
  `composer install --no-dev --optimize-autoloader`.
- **A web server serving `public/` alone**, sending every request to `public/index.php`,
  as `docker/nginx.conf` does with PHP-FPM: the gateway calls the service's URL, the
  browsers `/web` and the font it loads, and the others are sent to the emulator.
- **PHP's errors off the screen**: `display_errors` off (`php.ini-production`, as the
  `Dockerfile` does). `public/index.php` logs errors, connections and disconnections to PHP's
  error log: keep it, or give `withLogger()` another
  ([Logging](https://github.com/remi-san/minipavi-service/blob/main/docs/service.md#logging)).

## The environment

| Variable | For |
|---|---|
| `CONTEXT_SECRET` | **required**: the key signing the context, 32 bytes or more, random (`openssl rand -hex 32`), the service's own, kept out of the repository. The service fails without it. Changing it makes the sessions in progress get an error at their next key |
| `SERVICE_URL` | **set it**: the service's public URL, its scheme and host (e.g. `https://minitel.example.org`), which its URLs are built from: the next URL given to the gateway, the HTML view's. Without it, they are built from each request's `Host` header, which any client can set, and a warning is logged on each request |
| `EMULATOR_URL`, `GATEWAY_URL`, `SERVICES_INTERNAL_HOST` | leave them unset: browsers opening the service are then sent to minipavi.fr's emulator, with its URL |

The framework explains each:
[The context and its secret](https://github.com/remi-san/minipavi-service/blob/main/docs/service.md#the-context-and-its-secret),
[The service's URLs](https://github.com/remi-san/minipavi-service/blob/main/docs/service.md#the-services-urls-withurls),
[The emulator](https://github.com/remi-san/minipavi-service/blob/main/docs/service.md#the-emulator-emulatorredirect).

## What the framework doesn't do

- **The context is for navigation state only**: signing it stops a user from changing it,
  not from reading it, nor from sending back one the service signed within its lifetime (4
  hours). Authentication, payments or quotas belong in the service's own storage.
- **The gateway isn't authenticated**: MiniPavi doesn't authenticate its requests, so anyone
  can post one claiming to be the gateway, with any terminal and address. Don't use the
  request's terminal for access control unless only the gateway can reach the service (a
  firewall or a reverse proxy letting its address alone through).
- **A service only for the Minitel** can take the HTML view out
  (`withoutClient('web')`, in `config/container.php`):
  [`HtmlClient`](https://github.com/remi-san/minipavi-service/blob/main/docs/service.md#htmlclient).

## Reaching it

A MiniPavi gateway calls a service at its URL. How Minitel users reach a service through
minipavi.fr's gateway (a code, its directory) is up to its operator: see
[MiniPavi](https://www.minipavi.fr/).
