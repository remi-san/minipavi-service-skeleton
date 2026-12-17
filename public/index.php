<?php

declare(strict_types=1);

use App\Container;
use Monolog\Formatter\LineFormatter;
use Monolog\Handler\ErrorLogHandler;
use Monolog\Logger;

// Only this public/ folder is served by the web server, the rest is in the parent folder
require __DIR__ . '/../vendor/autoload.php';

// Errors go to the log, not to the Minitel: PHP's display_errors is off (php.ini-production,
// and the stack's PHP configuration)
error_reporting(E_ERROR);

// Errors and connections go to PHP's error log (docker compose logs services), with Monolog: a
// line per record, the exception's trace included (error_log() adds the date)
$errorLog = new ErrorLogHandler();
$errorLog->setFormatter(
    new LineFormatter(
        '%channel%.%level_name%: %message% %context% %extra%',
        ignoreEmptyContextAndExtra: true,
        includeStacktraces: true,
    ),
);

// The framework's wiring of the service, from the environment (config/container.php, shared
// with the tests: it fails without CONTEXT_SECRET), with the service's logger
Container::build()
    ->kernelBuilder()
    ->withLogger(new Logger('service', [$errorLog]))
    ->build()
    ->run();
