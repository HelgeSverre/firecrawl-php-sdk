<?php

declare(strict_types=1);

use HelgeSverre\Firecrawl\DTO\ExtractOptions;
use HelgeSverre\Firecrawl\DTO\ScrapeOptions;
use HelgeSverre\Firecrawl\Enums\Format;

describe('ExtractOptions construction', function () {
    test('constructor creates options with all fields', function () {
        $scrapeOptions = new ScrapeOptions(formats: [Format::Markdown]);
        $schema = ['title' => 'string', 'description' => 'string'];

        $options = new ExtractOptions(
            urls: ['https://example.com'],
            prompt: 'Extract product information',
            schema: $schema,
            enableWebSearch: true,
            ignoreSitemap: true,
            includeSubdomains: false,
            showSources: true,
            scrapeOptions: $scrapeOptions,
            ignoreInvalidURLs: false,
        );

        expect($options->urls)->toBe(['https://example.com'])
            ->and($options->prompt)->toBe('Extract product information')
            ->and($options->schema)->toBe($schema)
            ->and($options->enableWebSearch)->toBeTrue()
            ->and($options->ignoreSitemap)->toBeTrue()
            ->and($options->includeSubdomains)->toBeFalse()
            ->and($options->showSources)->toBeTrue()
            ->and($options->scrapeOptions)->toBe($scrapeOptions)
            ->and($options->ignoreInvalidURLs)->toBeFalse();
    });

    test('constructor creates minimal options', function () {
        $options = new ExtractOptions(urls: ['https://example.com']);

        expect($options->urls)->toBe(['https://example.com'])
            ->and($options->prompt)->toBeNull()
            ->and($options->schema)->toBeNull()
            ->and($options->enableWebSearch)->toBeNull()
            ->and($options->ignoreSitemap)->toBeNull()
            ->and($options->includeSubdomains)->toBeNull()
            ->and($options->showSources)->toBeNull()
            ->and($options->scrapeOptions)->toBeNull()
            ->and($options->ignoreInvalidURLs)->toBeNull();
    });

    test('constructor accepts multiple URLs', function () {
        $urls = ['https://example.com', 'https://example.org', 'https://example.net'];
        $options = new ExtractOptions(urls: $urls);

        expect($options->urls)->toBe($urls)
            ->and($options->urls)->toHaveCount(3);
    });
});

describe('ExtractOptions serialization', function () {
    test('toArray serializes all fields', function () {
        $scrapeOptions = new ScrapeOptions(formats: [Format::Markdown]);
        $schema = ['title' => 'string'];

        $options = new ExtractOptions(
            urls: ['https://example.com'],
            prompt: 'Extract data',
            schema: $schema,
            enableWebSearch: true,
            ignoreSitemap: false,
            includeSubdomains: true,
            showSources: true,
            scrapeOptions: $scrapeOptions,
            ignoreInvalidURLs: true,
        );

        $array = $options->toArray();

        expect($array)->toHaveKeys([
            'urls',
            'prompt',
            'schema',
            'enableWebSearch',
            'ignoreSitemap',
            'includeSubdomains',
            'showSources',
            'scrapeOptions',
            'ignoreInvalidURLs',
        ])
            ->and($array['urls'])->toBe(['https://example.com'])
            ->and($array['prompt'])->toBe('Extract data')
            ->and($array['schema'])->toBe($schema)
            ->and($array['enableWebSearch'])->toBeTrue()
            ->and($array['ignoreSitemap'])->toBeFalse()
            ->and($array['includeSubdomains'])->toBeTrue()
            ->and($array['showSources'])->toBeTrue()
            ->and($array['scrapeOptions'])->toBeArray()
            ->and($array['ignoreInvalidURLs'])->toBeTrue();
    });

    test('toArray excludes null fields', function () {
        $options = new ExtractOptions(
            urls: ['https://example.com'],
            prompt: 'Test prompt',
        );

        $array = $options->toArray();

        expect($array)->toHaveKeys(['urls', 'prompt'])
            ->and($array)->not->toHaveKey('schema')
            ->and($array)->not->toHaveKey('enableWebSearch')
            ->and($array)->not->toHaveKey('scrapeOptions');
    });

    test('toArray serializes scrapeOptions correctly', function () {
        $scrapeOptions = new ScrapeOptions(
            formats: [Format::Markdown, Format::Html],
            onlyMainContent: true,
        );

        $options = new ExtractOptions(
            urls: ['https://example.com'],
            scrapeOptions: $scrapeOptions,
        );

        $array = $options->toArray();

        expect($array['scrapeOptions'])->toBeArray()
            ->and($array['scrapeOptions'])->toHaveKey('formats')
            ->and($array['scrapeOptions'])->toHaveKey('onlyMainContent');
    });

    test('toArray includes only URLs when minimal', function () {
        $options = new ExtractOptions(urls: ['https://example.com']);

        $array = $options->toArray();

        expect($array)->toBe(['urls' => ['https://example.com']]);
    });
});

it('is readonly', function () {
    $options = new ExtractOptions(urls: ['https://example.com']);

    $options->urls = ['https://different.com'];
})->throws(Error::class);
