<?php

declare(strict_types=1);

use HelgeSverre\Firecrawl\Builders\ScrapeOptionsBuilder;
use HelgeSverre\Firecrawl\DTO\Actions\ClickAction;
use HelgeSverre\Firecrawl\DTO\LocationConfig;
use HelgeSverre\Firecrawl\DTO\ScrapeOptions;
use HelgeSverre\Firecrawl\Enums\Format;
use HelgeSverre\Firecrawl\Enums\ProxyType;

test('create returns new instance', function () {
    $builder = ScrapeOptionsBuilder::create();

    expect($builder)->toBeInstanceOf(ScrapeOptionsBuilder::class);
});

test('build creates scrape options instance', function () {
    $builder = ScrapeOptionsBuilder::create()
        ->addFormat(Format::Markdown)
        ->timeout(30000)
        ->mobile(true);

    $options = $builder->build();

    expect($options)->toBeInstanceOf(ScrapeOptions::class);
});

describe('ScrapeOptionsBuilder formats', function () {
    test('formats sets formats array', function () {
        $builder = ScrapeOptionsBuilder::create()
            ->formats([Format::Markdown, Format::Html]);

        $options = $builder->build();

        expect($options->formats)->toHaveCount(2)
            ->and($options->formats[0])->toBe(Format::Markdown)
            ->and($options->formats[1])->toBe(Format::Html);
    });

    test('addFormat appends format', function () {
        $builder = ScrapeOptionsBuilder::create()
            ->addFormat(Format::Markdown)
            ->addFormat(Format::Html)
            ->addFormat(Format::Links);

        $options = $builder->build();

        expect($options->formats)->toHaveCount(3)
            ->toContain(Format::Markdown)
            ->toContain(Format::Html)
            ->toContain(Format::Links);
    });
});

describe('ScrapeOptionsBuilder headers', function () {
    test('headers sets headers array', function () {
        $headers = ['User-Agent' => 'Test', 'X-Custom' => 'Value'];

        $builder = ScrapeOptionsBuilder::create()->headers($headers);
        $options = $builder->build();

        expect($options->headers)->toBe($headers);
    });

    test('addHeader appends single header', function () {
        $builder = ScrapeOptionsBuilder::create()
            ->addHeader('User-Agent', 'Test')
            ->addHeader('X-Custom', 'Value');

        $options = $builder->build();

        expect($options->headers['User-Agent'])->toBe('Test')
            ->and($options->headers['X-Custom'])->toBe('Value');
    });
});

describe('ScrapeOptionsBuilder setters', function () {
    test('includeTags sets tags', function () {
        $builder = ScrapeOptionsBuilder::create()
            ->includeTags(['h1', 'p', 'div']);

        $options = $builder->build();

        expect($options->includeTags)->toBe(['h1', 'p', 'div']);
    });

    test('excludeTags sets tags', function () {
        $builder = ScrapeOptionsBuilder::create()
            ->excludeTags(['script', 'style']);

        $options = $builder->build();

        expect($options->excludeTags)->toBe(['script', 'style']);
    });

    test('onlyMainContent sets value', function () {
        $builder = ScrapeOptionsBuilder::create()->onlyMainContent(true);
        $options = $builder->build();

        expect($options->onlyMainContent)->toBeTrue();
    });

    test('onlyMainContent defaults to true', function () {
        $builder = ScrapeOptionsBuilder::create()->onlyMainContent();
        $options = $builder->build();

        expect($options->onlyMainContent)->toBeTrue();
    });

    test('timeout sets value in milliseconds', function () {
        $builder = ScrapeOptionsBuilder::create()->timeout(30000);
        $options = $builder->build();

        expect($options->timeout)->toBe(30000);
    });

    test('waitFor sets value in milliseconds', function () {
        $builder = ScrapeOptionsBuilder::create()->waitFor(2000);
        $options = $builder->build();

        expect($options->waitFor)->toBe(2000);
    });

    test('mobile sets value', function () {
        $builder = ScrapeOptionsBuilder::create()->mobile(true);
        $options = $builder->build();

        expect($options->mobile)->toBeTrue();
    });

    test('mobile defaults to true', function () {
        $builder = ScrapeOptionsBuilder::create()->mobile();
        $options = $builder->build();

        expect($options->mobile)->toBeTrue();
    });
});

describe('ScrapeOptionsBuilder actions', function () {
    test('actions sets actions array', function () {
        $action1 = new ClickAction(selector: 'button.submit');
        $action2 = new ClickAction(selector: 'a.link');

        $builder = ScrapeOptionsBuilder::create()
            ->actions([$action1, $action2]);

        $options = $builder->build();

        expect($options->actions)->toHaveCount(2);
    });

    test('addAction appends action', function () {
        $action1 = new ClickAction(selector: 'button.submit');
        $action2 = new ClickAction(selector: 'a.link');

        $builder = ScrapeOptionsBuilder::create()
            ->addAction($action1)
            ->addAction($action2);

        $options = $builder->build();

        expect($options->actions)->toHaveCount(2);
    });
});

describe('ScrapeOptionsBuilder advanced options', function () {
    test('location sets location config', function () {
        $location = new LocationConfig(country: 'US');

        $builder = ScrapeOptionsBuilder::create()->location($location);
        $options = $builder->build();

        expect($options->location)->toBeInstanceOf(LocationConfig::class)
            ->and($options->location->country)->toBe('US');
    });

    test('skipTlsVerification sets value', function () {
        $builder = ScrapeOptionsBuilder::create()->skipTlsVerification(true);
        $options = $builder->build();

        expect($options->skipTlsVerification)->toBeTrue();
    });

    test('removeBase64Images sets value', function () {
        $builder = ScrapeOptionsBuilder::create()->removeBase64Images(true);
        $options = $builder->build();

        expect($options->removeBase64Images)->toBeTrue();
    });

    test('fastMode sets value', function () {
        $builder = ScrapeOptionsBuilder::create()->fastMode(true);
        $options = $builder->build();

        expect($options->fastMode)->toBeTrue();
    });

    test('useMock sets value', function () {
        $builder = ScrapeOptionsBuilder::create()->useMock('test-mock');
        $options = $builder->build();

        expect($options->useMock)->toBe('test-mock');
    });

    test('blockAds sets value', function () {
        $builder = ScrapeOptionsBuilder::create()->blockAds(true);
        $options = $builder->build();

        expect($options->blockAds)->toBeTrue();
    });

    test('proxy sets proxy type enum', function () {
        $builder = ScrapeOptionsBuilder::create()->proxy(ProxyType::Stealth);
        $options = $builder->build();

        expect($options->proxy)->toBe(ProxyType::Stealth);
    });

    test('proxy sets custom proxy string', function () {
        $builder = ScrapeOptionsBuilder::create()
            ->proxy('https://custom-proxy.com:8080');

        $options = $builder->build();

        expect($options->proxy)->toBe('https://custom-proxy.com:8080');
    });

    test('maxAge sets value', function () {
        $builder = ScrapeOptionsBuilder::create()->maxAge(3600);
        $options = $builder->build();

        expect($options->maxAge)->toBe(3600);
    });

    test('storeInCache sets value', function () {
        $builder = ScrapeOptionsBuilder::create()->storeInCache(true);
        $options = $builder->build();

        expect($options->storeInCache)->toBeTrue();
    });

    test('integration sets value', function () {
        $builder = ScrapeOptionsBuilder::create()->integration('test-integration');
        $options = $builder->build();

        expect($options->integration)->toBe('test-integration');
    });
});

test('fluent interface returns self', function () {
    $builder = ScrapeOptionsBuilder::create();

    expect($builder->formats([Format::Markdown]))->toBe($builder)
        ->and($builder->addFormat(Format::Html))->toBe($builder)
        ->and($builder->headers(['X-Test' => 'Value']))->toBe($builder)
        ->and($builder->addHeader('X-Custom', 'Value'))->toBe($builder)
        ->and($builder->timeout(30000))->toBe($builder)
        ->and($builder->mobile(true))->toBe($builder)
        ->and($builder->onlyMainContent(true))->toBe($builder);
});

test('complex builder chain', function () {
    $location = new LocationConfig(country: 'US');
    $action = new ClickAction(selector: 'button');

    $options = ScrapeOptionsBuilder::create()
        ->addFormat(Format::Markdown)
        ->addFormat(Format::Html)
        ->addHeader('User-Agent', 'Test')
        ->includeTags(['h1', 'p'])
        ->excludeTags(['script'])
        ->onlyMainContent()
        ->timeout(30000)
        ->waitFor(1000)
        ->mobile()
        ->addAction($action)
        ->location($location)
        ->skipTlsVerification()
        ->removeBase64Images()
        ->fastMode()
        ->blockAds()
        ->proxy(ProxyType::Stealth)
        ->maxAge(3600)
        ->storeInCache()
        ->integration('test')
        ->build();

    expect($options)->toBeInstanceOf(ScrapeOptions::class)
        ->and($options->formats)->toHaveCount(2)
        ->and($options->headers)->toHaveCount(1)
        ->and($options->includeTags)->toBe(['h1', 'p'])
        ->and($options->excludeTags)->toBe(['script'])
        ->and($options->onlyMainContent)->toBeTrue()
        ->and($options->timeout)->toBe(30000)
        ->and($options->waitFor)->toBe(1000)
        ->and($options->mobile)->toBeTrue()
        ->and($options->actions)->toHaveCount(1)
        ->and($options->location->country)->toBe('US')
        ->and($options->skipTlsVerification)->toBeTrue()
        ->and($options->removeBase64Images)->toBeTrue()
        ->and($options->fastMode)->toBeTrue()
        ->and($options->blockAds)->toBeTrue()
        ->and($options->proxy)->toBe(ProxyType::Stealth)
        ->and($options->maxAge)->toBe(3600)
        ->and($options->storeInCache)->toBeTrue()
        ->and($options->integration)->toBe('test');
});

test('build returns null for empty arrays', function () {
    $options = ScrapeOptionsBuilder::create()->build();

    expect($options->formats)->toBeNull()
        ->and($options->headers)->toBeNull()
        ->and($options->includeTags)->toBeNull()
        ->and($options->excludeTags)->toBeNull()
        ->and($options->actions)->toBeNull();
});
