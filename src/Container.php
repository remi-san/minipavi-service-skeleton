<?php

declare(strict_types=1);

namespace App;

use DI\ContainerBuilder;
use MiniPaviService\Http\KernelBuilder;

/**
 * The service's objects, built by PHP-DI from config/container.php, typed: its KernelBuilder,
 * which public/index.php and the tests need
 */
final readonly class Container
{
    private function __construct(
        private \DI\Container $container,
    ) {}

    public static function build(): self
    {
        return new self(
            new ContainerBuilder()
                ->addDefinitions(__DIR__ . '/../config/container.php')
                ->build(),
        );
    }

    /**
     * The framework's wiring of the service, from the environment: public/index.php adds its
     * logger, the tests leave the context unsigned
     */
    public function kernelBuilder(): KernelBuilder
    {
        $builder = $this->container->get(KernelBuilder::class);

        return $builder instanceof KernelBuilder
            ? $builder
            : throw new \LogicException('No KernelBuilder in the container');
    }
}
