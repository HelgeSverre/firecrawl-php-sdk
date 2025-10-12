<?php

declare(strict_types=1);

use HelgeSverre\Firecrawl\DTO\Actions\ClickAction;
use HelgeSverre\Firecrawl\DTO\LocationConfig;
use HelgeSverre\Firecrawl\DTO\ScrapeOptions;
use HelgeSverre\Firecrawl\Enums\Format;
use HelgeSverre\Firecrawl\Enums\ProxyType;

describe('ScrapeOptions construction', function () {
    test('constructor creates options with all fields', function () {
        $location = new LocationConfig(country: 'US');
        $action = new ClickAction(selector: 'button');

        $options = new ScrapeOptions(
            formats: [Format::Markdown, Format::Html],
            headers: ['User-Agent' => 'Test'],
            includeTags: ['h1', 'p'],
            excludeTags: ['script', 'style'],
            onlyMainContent: true,
            timeout: 30000,
            waitFor: 1000,
            mobile: true,
            parsers: ['llm'],
            actions: [$action],
            location: $location,
            skipTlsVerification: true,
            removeBase64Images: true,
            fastMode: true,
            useMock: 'test-mock',
            blockAds: true,
            proxy: ProxyType::Stealth,
            maxAge: 3600,
            storeInCache: true,
            integration: 'test-integration',
        );

        expect($options->formats)->toHaveCount(2)
            ->and($options->formats[0])->toBe(Format::Markdown)
            ->and($options->headers)->toBe(['User-Agent' => 'Test'])
            ->and($options->includeTags)->toBe(['h1', 'p'])
            ->and($options->excludeTags)->toBe(['script', 'style'])
            ->and($options->onlyMainContent)->toBeTrue()
            ->and($options->timeout)->toBe(30000)
            ->and($options->waitFor)->toBe(1000)
            ->and($options->mobile)->toBeTrue()
            ->and($options->parsers)->toBe(['llm'])
            ->and($options->actions)->toHaveCount(1)
            ->and($options->location)->toBeInstanceOf(LocationConfig::class)
            ->and($options->skipTlsVerification)->toBeTrue()
            ->and($options->removeBase64Images)->toBeTrue()
            ->and($options->fastMode)->toBeTrue()
            ->and($options->useMock)->toBe('test-mock')
            ->and($options->blockAds)->toBeTrue()
            ->and($options->proxy)->toBe(ProxyType::Stealth)
            ->and($options->maxAge)->toBe(3600)
            ->and($options->storeInCache)->toBeTrue()
            ->and($options->integration)->toBe('test-integration');
    });

    test('constructor creates minimal options', function () {
        $options = new ScrapeOptions();

        expect($options->formats)->toBeNull()
            ->and($options->headers)->toBeNull()
            ->and($options->includeTags)->toBeNull()
            ->and($options->excludeTags)->toBeNull()
            ->and($options->onlyMainContent)->toBeNull()
            ->and($options->timeout)->toBeNull()
            ->and($options->waitFor)->toBeNull()
            ->and($options->mobile)->toBeNull();
    });
});

describe('ScrapeOptions serialization', function () {
    test('toArray serializes all fields', function () {
        $location = new LocationConfig(country: 'US');
        $action = new ClickAction(selector: 'button');

        $options = new ScrapeOptions(
            formats: [Format::Markdown, Format::Html],
            headers: ['X-Custom' => 'Value'],
            includeTags: ['h1'],
            excludeTags: ['script'],
            onlyMainContent: true,
            timeout: 30000,
            waitFor: 2000,
            mobile: false,
            actions: [$action],
            location: $location,
            skipTlsVerification: true,
            removeBase64Images: false,
            fastMode: true,
            useMock: 'mock-name',
            blockAds: true,
            proxy: ProxyType::Stealth,
            maxAge: 3600,
            storeInCache: false,
            integration: 'test',
        );

        $array = $options->toArray();

        expect($array)
            ->toHaveKeys(['formats', 'headers', 'includeTags', 'excludeTags', 'actions', 'location'])
            ->and($array['formats'])->toBe(['markdown', 'html'])
            ->and($array['headers'])->toBe(['X-Custom' => 'Value'])
            ->and($array['includeTags'])->toBe(['h1'])
            ->and($array['excludeTags'])->toBe(['script'])
            ->and($array['onlyMainContent'])->toBeTrue()
            ->and($array['timeout'])->toBe(30000)
            ->and($array['waitFor'])->toBe(2000)
            ->and($array['mobile'])->toBeFalse()
            ->and($array['actions'])->toHaveCount(1)
            ->and($array['skipTlsVerification'])->toBeTrue()
            ->and($array['removeBase64Images'])->toBeFalse()
            ->and($array['fastMode'])->toBeTrue()
            ->and($array['useMock'])->toBe('mock-name')
            ->and($array['blockAds'])->toBeTrue()
            ->and($array['proxy'])->toBe('stealth')
            ->and($array['maxAge'])->toBe(3600)
            ->and($array['storeInCache'])->toBeFalse()
            ->and($array['integration'])->toBe('test');
    });

    test('toArray excludes null fields', function () {
        $options = new ScrapeOptions(
            formats: [Format::Markdown],
            timeout: 30000,
        );

        $array = $options->toArray();

        expect($array)
            ->toHaveKeys(['formats', 'timeout'])
            ->not->toHaveKey('headers')
            ->not->toHaveKey('mobile')
            ->not->toHaveKey('waitFor');
    });

    test('toArray handles string proxy', function () {
        $options = new ScrapeOptions(proxy: 'https://custom-proxy.com:8080');

        $array = $options->toArray();

        expect($array)
            ->toHaveKey('proxy')
            ->and($array['proxy'])->toBe('https://custom-proxy.com:8080');
    });

    test('toArray handles proxy type enum', function () {
        $options = new ScrapeOptions(proxy: ProxyType::Basic);

        $array = $options->toArray();

        expect($array)
            ->toHaveKey('proxy')
            ->and($array['proxy'])->toBe('basic');
    });

    test('toArray serializes formats as strings', function () {
        $options = new ScrapeOptions(
            formats: [Format::Markdown, Format::Html, Format::RawHtml],
        );

        $array = $options->toArray();

        expect($array)
            ->toHaveKey('formats')
            ->and($array['formats'])->toBeArray()
            ->and($array['formats'])->toBe(['markdown', 'html', 'rawHtml']);
    });

    test('toArray serializes actions', function () {
        $action1 = new ClickAction(selector: 'button.submit');
        $action2 = new ClickAction(selector: 'a.link');

        $options = new ScrapeOptions(actions: [$action1, $action2]);

        $array = $options->toArray();

        expect($array)
            ->toHaveKey('actions')
            ->and($array['actions'])->toBeArray()
            ->and($array['actions'])->toHaveCount(2)
            ->and($array['actions'][0])->toBeArray()
            ->and($array['actions'][1])->toBeArray();
    });
});

test('ScrapeOptions is readonly', function () {
    $options = new ScrapeOptions(timeout: 30000);

    $options->timeout = 60000;
})->throws(Error::class);
