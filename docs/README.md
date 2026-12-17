# Documentation

For developers building a Minitel service from the skeleton, from `composer create-project`
to a service of their own. Read them in this order:

1. [Structure](structure.md): the skeleton's files and what each does, and renaming the
   service and its namespace.
2. [Your first screen](first-screen.md): adding a page, its controller, its route and its
   messages, and testing it.
3. [Checks](checks.md): `composer test`, `lint`, `cs` and `analyse`, and working on the
   framework and the service together.
4. [Running it locally](running-locally.md): the service in its own Docker stack, beside
   minipavi-stack's gateway and Minitel emulator.
5. [Deploying](deploying.md): what the service needs behind a real MiniPavi gateway.

These pages cover what is specific to a service built from the skeleton. The framework,
[remi-san/minipavi-service](https://github.com/remi-san/minipavi-service), documents the rest
in its [`docs/`](https://github.com/remi-san/minipavi-service/blob/main/docs/README.md),
which a created service also has in `vendor/remi-san/minipavi-service/docs/`, for the
version it installed:

- [Getting started](https://github.com/remi-san/minipavi-service/blob/main/docs/getting-started.md):
  the concepts, how a request flows, the namespaces
- [Writing a service](https://github.com/remi-san/minipavi-service/blob/main/docs/service.md):
  `KernelBuilder`, the clients, the context and its secret, logging
- [Controllers](https://github.com/remi-san/minipavi-service/blob/main/docs/controllers.md):
  requests, responses, states and parameters, pagination, keys
- [Pages](https://github.com/remi-san/minipavi-service/blob/main/docs/pages.md): the page
  XML format
- [Messages](https://github.com/remi-san/minipavi-service/blob/main/docs/messages.md): the
  texts shown on screen, and reading files
- [Videotex content](https://github.com/remi-san/minipavi-service/blob/main/docs/videotex.md):
  `Vdt`
- [Testing a service](https://github.com/remi-san/minipavi-service/blob/main/docs/testing.md):
  `ServiceTester`
- [Errors and XML files](https://github.com/remi-san/minipavi-service/blob/main/docs/errors.md)
- [Command line](https://github.com/remi-san/minipavi-service/blob/main/docs/cli.md): `lint`,
  `preview`, `vdt-offset`
