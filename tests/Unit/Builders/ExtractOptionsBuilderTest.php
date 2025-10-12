<?php

declare(strict_types=1);

use HelgeSverre\Firecrawl\Builders\ExtractOptionsBuilder;
use HelgeSverre\Firecrawl\DTO\ExtractOptions;
use HelgeSverre\Firecrawl\DTO\ScrapeOptions;
use HelgeSverre\Firecrawl\Enums\Format;

test('create returns new instance', function () {
    $builder = ExtractOptionsBuilder::create();

    expect($builder)->toBeInstanceOf(ExtractOptionsBuilder::class);
});

test('build creates extract options instance', function () {
    $options = ExtractOptionsBuilder::create()
        ->urls(['https://example.com'])
        ->build();

    expect($options)->toBeInstanceOf(ExtractOptions::class);
});

describe('ExtractOptionsBuilder URLs', function () {
    test('urls sets all URLs', function () {
        $urls = ['https://example.com', 'https://example.org'];

        $options = ExtractOptionsBuilder::create()
            ->urls($urls)
            ->build();

        expect($options->urls)->toBe($urls)
            ->and($options->urls)->toHaveCount(2);
    });

    test('addUrl appends single URL', function () {
        $options = ExtractOptionsBuilder::create()
            ->addUrl('https://example.com')
            ->addUrl('https://example.org')
            ->build();

        expect($options->urls)->toBe(['https://example.com', 'https://example.org']);
    });

    test('urls can be mixed with addUrl', function () {
        $options = ExtractOptionsBuilder::create()
            ->urls(['https://example.com'])
            ->addUrl('https://example.org')
            ->build();

        expect($options->urls)->toBe(['https://example.com', 'https://example.org']);
    });
});

describe('ExtractOptionsBuilder setters', function () {
    test('prompt sets prompt value', function () {
        $options = ExtractOptionsBuilder::create()
            ->urls(['https://example.com'])
            ->prompt('Extract product information')
            ->build();

        expect($options->prompt)->toBe('Extract product information');
    });

    test('schema sets schema value', function () {
        $schema = ['title' => 'string', 'price' => 'number'];

        $options = ExtractOptionsBuilder::create()
            ->urls(['https://example.com'])
            ->schema($schema)
            ->build();

        expect($options->schema)->toBe($schema);
    });

    test('enableWebSearch sets value', function () {
        $options = ExtractOptionsBuilder::create()
            ->urls(['https://example.com'])
            ->enableWebSearch()
            ->build();

        expect($options->enableWebSearch)->toBeTrue();
    });

    test('enableWebSearch accepts explicit value', function () {
        $options = ExtractOptionsBuilder::create()
            ->urls(['https://example.com'])
            ->enableWebSearch(false)
            ->build();

        expect($options->enableWebSearch)->toBeFalse();
    });

    test('ignoreSitemap sets value', function () {
        $options = ExtractOptionsBuilder::create()
            ->urls(['https://example.com'])
            ->ignoreSitemap()
            ->build();

        expect($options->ignoreSitemap)->toBeTrue();
    });

    test('includeSubdomains sets value', function () {
        $options = ExtractOptionsBuilder::create()
            ->urls(['https://example.com'])
            ->includeSubdomains()
            ->build();

        expect($options->includeSubdomains)->toBeTrue();
    });

    test('showSources sets value', function () {
        $options = ExtractOptionsBuilder::create()
            ->urls(['https://example.com'])
            ->showSources()
            ->build();

        expect($options->showSources)->toBeTrue();
    });

    test('scrapeOptions sets scrape options', function () {
        $scrapeOptions = new ScrapeOptions(formats: [Format::Markdown]);

        $options = ExtractOptionsBuilder::create()
            ->urls(['https://example.com'])
            ->scrapeOptions($scrapeOptions)
            ->build();

        expect($options->scrapeOptions)->toBe($scrapeOptions);
    });

    test('ignoreInvalidURLs sets value', function () {
        $options = ExtractOptionsBuilder::create()
            ->urls(['https://example.com'])
            ->ignoreInvalidURLs()
            ->build();

        expect($options->ignoreInvalidURLs)->toBeTrue();
    });
});

test('fluent interface returns self', function () {
    $builder = ExtractOptionsBuilder::create();

    expect($builder->urls(['https://example.com']))->toBe($builder)
        ->and($builder->addUrl('https://example.org'))->toBe($builder)
        ->and($builder->prompt('test'))->toBe($builder)
        ->and($builder->schema([]))->toBe($builder)
        ->and($builder->enableWebSearch())->toBe($builder)
        ->and($builder->ignoreSitemap())->toBe($builder)
        ->and($builder->includeSubdomains())->toBe($builder)
        ->and($builder->showSources())->toBe($builder)
        ->and($builder->ignoreInvalidURLs())->toBe($builder);
});

test('complex builder chain', function () {
    $schema = ['title' => 'string', 'description' => 'string'];
    $scrapeOptions = new ScrapeOptions(
        formats: [Format::Markdown, Format::Html],
        onlyMainContent: true,
    );

    $options = ExtractOptionsBuilder::create()
        ->addUrl('https://example.com')
        ->addUrl('https://example.org')
        ->prompt('Extract all product data')
        ->schema($schema)
        ->enableWebSearch()
        ->ignoreSitemap(false)
        ->includeSubdomains()
        ->showSources()
        ->scrapeOptions($scrapeOptions)
        ->ignoreInvalidURLs()
        ->build();

    expect($options)->toBeInstanceOf(ExtractOptions::class)
        ->and($options->urls)->toHaveCount(2)
        ->and($options->prompt)->toBe('Extract all product data')
        ->and($options->schema)->toBe($schema)
        ->and($options->enableWebSearch)->toBeTrue()
        ->and($options->ignoreSitemap)->toBeFalse()
        ->and($options->includeSubdomains)->toBeTrue()
        ->and($options->showSources)->toBeTrue()
        ->and($options->scrapeOptions)->toBe($scrapeOptions)
        ->and($options->ignoreInvalidURLs)->toBeTrue();
});

test('build with minimal configuration', function () {
    $options = ExtractOptionsBuilder::create()
        ->urls(['https://example.com'])
        ->build();

    expect($options)->toBeInstanceOf(ExtractOptions::class)
        ->and($options->urls)->toBe(['https://example.com'])
        ->and($options->prompt)->toBeNull()
        ->and($options->schema)->toBeNull()
        ->and($options->enableWebSearch)->toBeNull()
        ->and($options->scrapeOptions)->toBeNull();
});
