<?php

declare(strict_types=1);

namespace App\Tests;

use App\Container;
use MiniPaviService\Minitel\FunctionKey;
use MiniPaviService\Testing\ServiceTester;
use PHPUnit\Framework\TestCase;

/**
 * A user's session on the service, as served (config/container.php), without the gateway
 */
final class HomeTest extends TestCase
{
    private ServiceTester $tester;

    protected function setUp(): void
    {
        // The context isn't signed: the tests need no CONTEXT_SECRET
        $this->tester = ServiceTester::for(Container::build()->kernelBuilder()->withUnsignedContext());
    }

    public function testAsksForTheNameOnConnection(): void
    {
        $this->tester
            ->connect()
            ->assertRoute('home')
            ->assertScreenContains('MON SERVICE')
            ->assertScreenContains('Votre nom :')
            ->assertScreenNotContains('Bonjour');
    }

    public function testGreetsTheUser(): void
    {
        $this->tester->connect()->type('Ada')->press(FunctionKey::Send)->assertScreenContains('Bonjour Ada !');
    }

    public function testAsksAgainWithoutName(): void
    {
        $this->tester->connect()->press(FunctionKey::Send)->assertLine0('Tapez votre nom puis Envoi');
    }
}
