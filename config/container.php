<?php

declare(strict_types=1);

// Definitions of the service's PHP-DI container (App\Container): its KernelBuilder, with the
// Router having every route. Used by public/index.php, and by the tests (tests/), so they run
// the service as served.

use App\AppMessage;
use App\Controller\HomeController;
use MiniPaviService\Core\Routing\Router;
use MiniPaviService\Core\Routing\RouterBuilder;
use MiniPaviService\Http\Emulator\EmulatorConfig;
use MiniPaviService\Http\KernelBuilder;
use MiniPaviService\Message\FrameworkMessage;
use MiniPaviService\Message\Messages;
use MiniPaviService\Message\MessagesXmlParser;
use MiniPaviService\Page\Parser\PageXmlParser;

use function DI\create;
use function DI\factory;
use function DI\get;

$config = __DIR__;

// A variable of the environment, null when it isn't set or is empty
$env = static function (string $name): ?string {
    $value = getenv($name);

    return \is_string($value) && $value !== '' ? $value : null;
};

// Controllers are lazy: the router gets proxies, and a controller is only built, and its pages
// parsed, when its route runs (PHP 8.4's native lazy objects)
return [
    // The framework's wiring (gateway, browsers asking /web, the emulator for the others), from
    // the web server's environment, read here: the framework doesn't read it itself.
    // The context is signed with CONTEXT_SECRET: build() fails without it (tests leave it
    // unsigned). The service's URL is SERVICE_URL or, without it, each request's host (local
    // development, where the gateway and browsers reach the service at different hosts)
    KernelBuilder::class => factory(static function (Router $router, Messages $messages, EmulatorConfig $emulator) use (
        $env,
    ): KernelBuilder {
        $builder = KernelBuilder::for($router, $messages)->withContextKey($env('CONTEXT_SECRET') ?? '')->withEmulator(
            $emulator,
        );
        $serviceUrl = $env('SERVICE_URL');

        return $serviceUrl !== null
            ? $builder->withServiceUrl($serviceUrl)
            : $builder->withServiceUrlFromRequest($env('TRUSTED_PROXIES') ?? '');
    }),
    EmulatorConfig::class => factory(static fn() => EmulatorConfig::fromValues(
        $env('EMULATOR_URL'),
        $env('GATEWAY_URL'),
        $env('SERVICES_INTERNAL_HOST'),
    )),

    // The texts shown on screen: config/messages.xml over the framework's, checked to have every
    // message of the framework and of the service
    Messages::class => factory(static function () use ($config): Messages {
        $parser = new MessagesXmlParser();

        return $parser->parseFile("{$config}/messages.xml", $parser->defaults())->check(
            ...FrameworkMessage::cases(),
            ...AppMessage::cases(),
        );
    }),
    PageXmlParser::class => create()->constructor(get(Messages::class)),

    'page.home' => factory([PageXmlParser::class, 'parseFile'])->parameter('file', "{$config}/pages/home.xml"),
    'controller.home' => create(HomeController::class)->constructor(get('page.home'))->lazy(),

    RouterBuilder::class => create()
        ->constructor(HomeController::NAME)
        ->method('addRoute', HomeController::NAME, get('controller.home')),
    // Fails if the default route isn't a route
    Router::class => factory([RouterBuilder::class, 'build']),
];
