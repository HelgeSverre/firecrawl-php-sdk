<?php

declare(strict_types=1);

use HelgeSverre\Firecrawl\DTO\Actions\ClickAction;
use HelgeSverre\Firecrawl\DTO\Actions\ExecuteJavascriptAction;
use HelgeSverre\Firecrawl\DTO\Actions\PdfAction;
use HelgeSverre\Firecrawl\DTO\Actions\PressAction;
use HelgeSverre\Firecrawl\DTO\Actions\ScrapeAction;
use HelgeSverre\Firecrawl\DTO\Actions\ScreenshotAction;
use HelgeSverre\Firecrawl\DTO\Actions\ScrollAction;
use HelgeSverre\Firecrawl\DTO\Actions\WaitAction;
use HelgeSverre\Firecrawl\DTO\Actions\WriteAction;
use HelgeSverre\Firecrawl\DTO\Viewport;
use HelgeSverre\Firecrawl\Enums\PdfFormat;
use HelgeSverre\Firecrawl\Enums\ScrollDirection;

describe('ClickAction', function () {
    test('creates action with selector', function () {
        $action = new ClickAction(selector: '.button');

        expect($action->selector)->toBe('.button');
    });

    test('toArray returns correct structure', function () {
        $action = new ClickAction(selector: '#submit');

        $array = $action->toArray();

        expect($array)->toEqual([
            'type' => 'click',
            'selector' => '#submit',
        ]);
    });
});

describe('ExecuteJavascriptAction', function () {
    test('creates action with script', function () {
        $script = 'console.log("Hello World");';
        $action = new ExecuteJavascriptAction(script: $script);

        expect($action->script)->toBe($script);
    });

    test('toArray returns correct structure', function () {
        $script = 'document.title = "New Title";';
        $action = new ExecuteJavascriptAction(script: $script);

        $array = $action->toArray();

        expect($array)->toEqual([
            'type' => 'executeJavascript',
            'script' => $script,
        ]);
    });
});

describe('PdfAction', function () {
    test('creates action with format', function () {
        $action = new PdfAction(format: PdfFormat::A4);

        expect($action->format)->toBe(PdfFormat::A4);
    });

    test('toArray returns correct structure', function () {
        $action = new PdfAction(format: PdfFormat::Letter);

        $array = $action->toArray();

        expect($array)->toEqual([
            'type' => 'pdf',
            'format' => 'Letter',
        ]);
    });
});

describe('PressAction', function () {
    test('creates action with key', function () {
        $action = new PressAction(key: 'Enter');

        expect($action->key)->toBe('Enter');
    });

    test('toArray returns correct structure', function () {
        $action = new PressAction(key: 'Escape');

        $array = $action->toArray();

        expect($array)->toEqual([
            'type' => 'press',
            'key' => 'Escape',
        ]);
    });
});

describe('ScrapeAction', function () {
    test('creates action', function () {
        $action = new ScrapeAction();

        expect($action)->toBeInstanceOf(ScrapeAction::class);
    });

    test('toArray returns correct structure', function () {
        $action = new ScrapeAction();

        $array = $action->toArray();

        expect($array)->toEqual([
            'type' => 'scrape',
        ]);
    });
});

describe('ScreenshotAction', function () {
    test('creates action with all parameters', function () {
        $viewport = new Viewport(width: 1920, height: 1080);
        $action = new ScreenshotAction(fullPage: true, quality: 90, viewport: $viewport);

        expect($action->fullPage)->toBeTrue()
            ->and($action->quality)->toBe(90)
            ->and($action->viewport)->toBe($viewport);
    });

    test('creates action with nullable fields', function () {
        $action = new ScreenshotAction();

        expect($action->fullPage)->toBeNull()
            ->and($action->quality)->toBeNull()
            ->and($action->viewport)->toBeNull();
    });

    test('toArray excludes null values', function () {
        $action = new ScreenshotAction();

        $array = $action->toArray();

        expect($array)->toEqual([
            'type' => 'screenshot',
        ]);
    });

    test('toArray includes non-null values', function () {
        $action = new ScreenshotAction(fullPage: false, quality: 80);

        $array = $action->toArray();

        expect($array)->toEqual([
            'type' => 'screenshot',
            'fullPage' => false,
            'quality' => 80,
        ]);
    });

    test('toArray includes viewport when provided', function () {
        $viewport = new Viewport(width: 1024, height: 768);
        $action = new ScreenshotAction(viewport: $viewport);

        $array = $action->toArray();

        expect($array)->toEqual([
            'type' => 'screenshot',
            'viewport' => ['width' => 1024, 'height' => 768],
        ]);
    });
});

describe('ScrollAction', function () {
    test('creates action with direction', function () {
        $action = new ScrollAction(direction: ScrollDirection::Down);

        expect($action->direction)->toBe(ScrollDirection::Down)
            ->and($action->selector)->toBeNull();
    });

    test('creates action with direction and selector', function () {
        $action = new ScrollAction(direction: ScrollDirection::Up, selector: '#content');

        expect($action->direction)->toBe(ScrollDirection::Up)
            ->and($action->selector)->toBe('#content');
    });

    test('toArray returns correct structure without selector', function () {
        $action = new ScrollAction(direction: ScrollDirection::Down);

        $array = $action->toArray();

        expect($array)->toEqual([
            'type' => 'scroll',
            'direction' => 'down',
        ]);
    });

    test('toArray returns correct structure with selector', function () {
        $action = new ScrollAction(direction: ScrollDirection::Up, selector: '.container');

        $array = $action->toArray();

        expect($array)->toEqual([
            'type' => 'scroll',
            'direction' => 'up',
            'selector' => '.container',
        ]);
    });
});

describe('WaitAction', function () {
    test('creates action with milliseconds', function () {
        $action = new WaitAction(milliseconds: 5000);

        expect($action->milliseconds)->toBe(5000)
            ->and($action->selector)->toBeNull();
    });

    test('creates action with selector', function () {
        $action = new WaitAction(selector: '.loading');

        expect($action->selector)->toBe('.loading')
            ->and($action->milliseconds)->toBeNull();
    });

    test('creates action with both parameters', function () {
        $action = new WaitAction(milliseconds: 2000, selector: '#modal');

        expect($action->milliseconds)->toBe(2000)
            ->and($action->selector)->toBe('#modal');
    });

    test('toArray returns correct structure with milliseconds only', function () {
        $action = new WaitAction(milliseconds: 3000);

        $array = $action->toArray();

        expect($array)->toEqual([
            'type' => 'wait',
            'milliseconds' => 3000,
        ]);
    });

    test('toArray returns correct structure with selector only', function () {
        $action = new WaitAction(selector: '.element');

        $array = $action->toArray();

        expect($array)->toEqual([
            'type' => 'wait',
            'selector' => '.element',
        ]);
    });

    test('toArray returns correct structure with both parameters', function () {
        $action = new WaitAction(milliseconds: 1500, selector: '#spinner');

        $array = $action->toArray();

        expect($array)->toEqual([
            'type' => 'wait',
            'milliseconds' => 1500,
            'selector' => '#spinner',
        ]);
    });
});

describe('WriteAction', function () {
    test('creates action with text', function () {
        $action = new WriteAction(text: 'Hello World');

        expect($action->text)->toBe('Hello World');
    });

    test('toArray returns correct structure', function () {
        $action = new WriteAction(text: 'Test Input');

        $array = $action->toArray();

        expect($array)->toEqual([
            'type' => 'write',
            'text' => 'Test Input',
        ]);
    });
});
