# MiniPavi service skeleton

A Minitel service to start from, built on the
[MiniPavi service framework](https://github.com/remi-san/minipavi-service)
(`remi-san/minipavi-service`): a home page asking for the user's name and greeting them, with
its controller, messages, container and functional test, ready to run beside a local MiniPavi
stack.

## Creating a service

```sh
composer create-project remi-san/minipavi-service-skeleton MyService
```

It comes from [Packagist](https://packagist.org/packages/remi-san/minipavi-service-skeleton),
at the skeleton's latest release, numbered after the framework's (`v0.4.x` requires
`minipavi-service` `^0.4`). The service needs PHP 8.4 or later (lazy
objects), with the `mbstring` and `xml` extensions.

To run it with a local gateway and Minitel emulator, beside
[minipavi-stack](https://github.com/remi-san/minipavi-stack):

```sh
echo "CONTEXT_SECRET=$(openssl rand -hex 32)" > .env   # key signing the context
docker compose up -d --build
```

then list it in the stack's `config/local-services.xml`
([Running it locally](docs/running-locally.md)).

## Checks

```sh
composer test      # functional tests (the framework's ServiceTester)
composer lint      # its pages (the framework's minipavi lint)
composer cs        # formatting (Mago); composer cs-fix formats
composer analyse   # Mago's linter and static analyzer (mago.toml)
```

## Documentation

[`docs/`](docs/README.md), for developers building a service from the skeleton, in reading
order:

- [Structure](docs/structure.md): its files and what each does, renaming the service
- [Your first screen](docs/first-screen.md): a page, its controller, route, messages and test
- [Checks](docs/checks.md): the checks, updating the framework, working on both together
- [Running it locally](docs/running-locally.md): its Docker stack beside minipavi-stack,
  `.env`, the emulator and `/web`, the proxy, the logs
- [Deploying](docs/deploying.md): what it needs behind a real MiniPavi gateway

The framework documents the rest (pages, controllers, messages, Videotex, `ServiceTester`,
the command line) in its [`docs/`](https://github.com/remi-san/minipavi-service/blob/main/docs/README.md).
