# Running it locally

A MiniPavi gateway calls the service at the URL of its `public/` folder. To run it on your
machine with a local gateway and Minitel emulator, run it in its own Docker stack beside
[minipavi-stack](https://github.com/remi-san/minipavi-stack), which proxies it.

| Path | Role |
|---|---|
| `compose.yaml` | nginx (`web`) and PHP-FPM (`php`), joined to the stack's `minipavi` network under the project's name, and published on `localhost:8383` |
| `Dockerfile` | the PHP-FPM image (PHP 8.4), which runs the service's folder, mounted as it is |
| `docker/nginx.conf` | sends every request to `public/index.php`, with the host and path the stack's proxy was asked for |

## Starting it

1. Start minipavi-stack first (it creates the `minipavi` network), then the service:
   ```sh
   echo "CONTEXT_SECRET=$(openssl rand -hex 32)" > .env   # key signing the context
   docker compose up -d --build
   ```
   The service's folder is mounted as it is, `vendor/` included: what you change (code,
   pages, `composer install`/`update`) is served right away, without rebuilding.
   On the stack's network, it's named after its folder, in lowercase (Compose's project name:
   `MyService` gives `myservice`), unless `COMPOSE_PROJECT_NAME` is set in `.env`.
2. List it in the stack's `config/local-services.xml`, with a code and that name, then restart
   the stack's `services` container (`docker compose up -d --force-recreate services`):
   ```xml
   <services>
   	<service code="MYSERVICE">
   		<description>My service</description>
   		<url>http://myservice/</url>
   	</service>
   </services>
   ```

## `.env`

`compose.yaml` gives PHP these variables, read from `.env` beside it (git-ignored), which
`config/container.php` reads:

| Variable | For |
|---|---|
| `CONTEXT_SECRET` | the key signing the context the service gives the gateway, so that a user can't change it. The service fails without it. Give each service its own, of 32 bytes or more ([The context and its secret](https://github.com/remi-san/minipavi-service/blob/main/docs/service.md#the-context-and-its-secret)) |
| `SERVICE_URL` | the service's public URL. Leave it unset here: the service then builds its URLs from each request's host, as the gateway and browsers reach it at different hosts (and logs a warning on each request) |
| `TRUSTED_PROXIES` | without `SERVICE_URL`, the reverse proxies whose `X-Forwarded-Proto` is believed (IP addresses or ranges, separated by commas) |
| `SERVICE_PORT` | the port it's published on, on this computer (default `8383`) |
| `COMPOSE_PROJECT_NAME` | its name on the stack's network (default: the folder's, in lowercase) |

## Opening it

The gateway then reaches it at `http://services/MYSERVICE/`, and a browser at
http://localhost:8083/MYSERVICE/ opens it in the local emulator. On the Minitel, type its code
on the home page, pick it in the directory (*Guide*), or make it the gateway's default service
(`MINIPAVI_DEFAULT_URL=http://services/MYSERVICE/` in the stack's `.env`).

It's also published on this computer only, at http://localhost:8383/, where
http://localhost:8383/web shows its pages in HTML (the framework's `HtmlClient`:
[Clients](https://github.com/remi-san/minipavi-service/blob/main/docs/service.md#clients)).
Another port is given when starting it (`SERVICE_PORT=8384 docker compose up -d`), or in
`.env` (`SERVICE_PORT=8384`). This works while the stack is stopped, as long as its
`minipavi` network exists (it's removed by the stack's `docker compose down`).

## The proxy

The stack's proxy strips `/MYSERVICE` and sends the host and path it was asked for in
`X-Forwarded-Host` and `X-Forwarded-Prefix`. nginx gives them back to PHP (`HTTP_HOST`,
`PHP_SELF`, `REQUEST_URI`), so the next URL the service gives the gateway is
`http://services/MYSERVICE/index.php`. It trusts these headers only from Docker's private
networks. minipavi-stack's README
([Your own services](https://github.com/remi-san/minipavi-stack#your-own-services))
describes the proxy.

## Logs

Errors, connections and disconnections go to PHP's error log, which PHP-FPM sends to the
container's output: `docker compose logs php` (`-f` to follow it). In minipavi-stack's folder,
`docker compose logs services` shows its proxy, `docker compose logs minipavi` its gateway,
and VisuWeb (http://localhost:8080/) the sessions.
