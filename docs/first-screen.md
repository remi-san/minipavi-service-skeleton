# Your first screen

A walkthrough adding an "about" screen to a service created from the skeleton: the home
screen opens it with *Guide*, and *Sommaire* goes back. It takes a page, its controller, its
route, a message and a test; each step links to the framework's docs for the whole topic.

## 1. The page

A screen is a page described in XML, in `config/pages/`. This one has no placeholder, so it
is a static page; create `config/pages/about.xml`:

```xml
<?xml version="1.0" encoding="utf-8"?>
<!-- About page: what the service is, and how to go back home -->
<page type="static"
	xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance"
	xsi:noNamespaceSchemaLocation="../../vendor/remi-san/minipavi-service/schema/page.xsd">
	<text row="1" bg="blue" fill="yes"> MON SERVICE : A PROPOS</text>
	<line row="2"/>
	<text row="5" col="2">Un service Minitel fait avec</text>
	<text row="6" col="2">minipavi-service.</text>
	<text row="20" col="2">Retour au menu</text>
	<key row="20" col="31">Sommaire</key>
	<endkey/>
</page>
```

`composer lint` checks it, and `vendor/bin/minipavi preview config/pages/about.xml` shows it
in the terminal. The elements, template pages (placeholders, loops, conditions) and input
fields:
[Pages](https://github.com/remi-san/minipavi-service/blob/main/docs/pages.md); the
command line: [Command line](https://github.com/remi-san/minipavi-service/blob/main/docs/cli.md).

## 2. The message

What a controller shows outside its page is a message, read by name: the about screen tells
a user pressing another key than *Sommaire* how to go back. Add it to `config/messages.xml`:

```xml
<message name="back.summary">Sommaire pour revenir au menu</message>
```

and to the service's enum of messages, `src/AppMessage.php`, which the container checks
against `config/messages.xml` when it builds the messages (a message missing from either
fails there, and in the tests):

```php
enum AppMessage: string implements Message
{
    // Envoi without a name
    case NameMissing = 'name.missing';

    // Another key than Sommaire on the about screen
    case BackWithSummary = 'back.summary';
}
```

A page can redefine a message for its screen, with `<message name>`:
[Messages](https://github.com/remi-san/minipavi-service/blob/main/docs/messages.md).

## 3. The controller

The controller shows the page, then handles the key the user presses. Create
`src/Controller/AboutController.php`:

```php
<?php

declare(strict_types=1);

namespace App\Controller;

use App\AppMessage;
use MiniPaviService\Controller\AbstractController;
use MiniPaviService\Controller\Parameters\NoParameters;
use MiniPaviService\Controller\Parameters\ParametersType;
use MiniPaviService\Controller\Request;
use MiniPaviService\Controller\Response;
use MiniPaviService\Controller\Response\ChangePage;
use MiniPaviService\Controller\Response\DisplayPage;
use MiniPaviService\Minitel\FunctionKey;
use MiniPaviService\Page;
use MiniPaviService\Vdt\Vdt;

/**
 * About screen: what the service is; Sommaire goes back home
 *
 * @extends AbstractController<NoParameters>
 */
final class AboutController extends AbstractController
{
    public const NAME = 'about';

    public function __construct(
        private Page $page,
    ) {}

    public function parametersType(): ParametersType
    {
        return ParametersType::none();
    }

    protected function onDisplay(Request $request): Response
    {
        return new DisplayPage($this->page->display($request->terminal));
    }

    protected function onReadInput(Request $request): Response
    {
        if ($request->functionKey() === FunctionKey::Summary) {
            return new ChangePage(HomeController::NAME);
        }

        return new DisplayPage(Vdt::line0($this->page->message(AppMessage::BackWithSummary)));
    }
}
```

`onDisplay()` shows the page: it has no input field, so `DisplayPage` sends it alone, and
the next key comes back to `onReadInput()`. `ChangePage` runs another route's controller at
once. The responses, the states and parameters a controller keeps between requests, and
pagination: [Controllers](https://github.com/remi-san/minipavi-service/blob/main/docs/controllers.md).

## 4. The route

Give the page and the controller to the container, and the controller a route, in
`config/container.php` (with `use App\Controller\AboutController;`):

```php
    'page.home' => factory([PageXmlParser::class, 'parseFile'])->parameter('file', "{$config}/pages/home.xml"),
    'controller.home' => create(HomeController::class)->constructor(get('page.home'))->lazy(),
    'page.about' => factory([PageXmlParser::class, 'parseFile'])->parameter('file', "{$config}/pages/about.xml"),
    'controller.about' => create(AboutController::class)->constructor(get('page.about'))->lazy(),

    RouterBuilder::class => create()
        ->constructor(HomeController::NAME)
        ->method('addRoute', HomeController::NAME, get('controller.home'))
        ->method('addRoute', AboutController::NAME, get('controller.about')),
```

`->lazy()` makes it a lazy controller: it is built, and its page parsed, only when its route
runs ([Lazy controllers](https://github.com/remi-san/minipavi-service/blob/main/docs/service.md#lazy-controllers)).

## 5. Opening it from the home screen

The home page reads the name with an input field validated by *Envoi*: let *Guide* validate
it too, and say so, in `config/pages/home.xml`:

```xml
	<input row="20" col="14" length="18" lines="1" validwith="envoi guide"/>
	<key row="20" col="34">Envoi</key>
	<text row="22" col="2">A propos</text>
	<key row="22" col="34">Guide</key>
```

Then `HomeController::onReadInput()` changes page on *Guide* (with
`use MiniPaviService\Controller\Response\ChangePage;`):

```php
    protected function onReadInput(Request $request): Response
    {
        if ($request->functionKey() === FunctionKey::Guide) {
            return new ChangePage(AboutController::NAME);
        }
        if ($request->functionKey() !== FunctionKey::Send) {
            return $this->onDisplay($request);
        }
        // ...
```

## 6. The test

Script the screen with the framework's `ServiceTester`, as `tests/HomeTest.php` does, in
`tests/AboutTest.php`:

```php
<?php

declare(strict_types=1);

namespace App\Tests;

use App\Container;
use MiniPaviService\Minitel\FunctionKey;
use MiniPaviService\Testing\ServiceTester;
use PHPUnit\Framework\TestCase;

/**
 * The about screen, from the home screen and back
 */
final class AboutTest extends TestCase
{
    private ServiceTester $tester;

    protected function setUp(): void
    {
        $this->tester = ServiceTester::for(Container::build()->kernelBuilder()->withUnsignedContext());
    }

    public function testGuideShowsTheAboutScreen(): void
    {
        $this->tester->connect()->press(FunctionKey::Guide)->assertRoute('about')->assertScreenContains('A PROPOS');
    }

    public function testSummaryGoesBackHome(): void
    {
        $this->tester
            ->connect()
            ->press(FunctionKey::Guide)
            ->press(FunctionKey::Summary)
            ->assertRoute('home')
            ->assertScreenContains('Votre nom :');
    }

    public function testAnotherKeySaysHowToGoBack(): void
    {
        $this->tester
            ->connect()
            ->press(FunctionKey::Guide)
            ->press(FunctionKey::Send)
            ->assertRoute('about')
            ->assertLine0('Sommaire pour revenir au menu');
    }
}
```

Then run the checks ([Checks](checks.md)): `composer test`, `composer lint` for the new
page, `composer cs` and `composer analyse`. The tester's actions and assertions:
[Testing a service](https://github.com/remi-san/minipavi-service/blob/main/docs/testing.md).
To see the screen on the Minitel emulator, or in HTML at `/web`:
[Running it locally](running-locally.md).
