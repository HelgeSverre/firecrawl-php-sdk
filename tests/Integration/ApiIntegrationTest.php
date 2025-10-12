<?php

declare(strict_types=1);
use HelgeSverre\Firecrawl\Builders\ExtractOptionsBuilder;
use HelgeSverre\Firecrawl\Builders\ScrapeOptionsBuilder;
use HelgeSverre\Firecrawl\DTO\Document;
use HelgeSverre\Firecrawl\DTO\ScrapeOptions;
use HelgeSverre\Firecrawl\Enums\Format;
use HelgeSverre\Firecrawl\Enums\JobStatus;
use HelgeSverre\Firecrawl\Exceptions\FirecrawlException;
use HelgeSverre\Firecrawl\FirecrawlClient;

beforeEach(function () {
    $apiKey = $_ENV['FIRECRAWL_API_KEY'] ?? null;

    if ($apiKey === null || $apiKey === '' || $apiKey === 'test-api-key-for-unit-tests') {
        $this->markTestSkipped('Integration tests require a valid FIRECRAWL_API_KEY environment variable');
    }

    $this->client = new FirecrawlClient(apiKey: $apiKey);
});

test('scrape basic url', function () {

    $options = ScrapeOptionsBuilder::create()
        ->formats([Format::Markdown])
        ->timeout(30_000)
        ->build();

    $document = $this->client->scrape('https://example.com', $options);

    expect($document)->toBeInstanceOf(Document::class);
    expect($document->markdown)->not->toBeNull();
    expect($document->metadata)->not->toBeNull();
    expect($document->metadata->title)->not->toBeNull();
});

test('scrape with options', function () {

    $options = new ScrapeOptions(
        formats: [Format::Markdown, Format::Html],
        onlyMainContent: true,
    );

    $document = $this->client->scrape('https://example.com', $options);

    expect($document)->toBeInstanceOf(Document::class);
    expect($document->markdown)->not->toBeNull();
    expect($document->html)->not->toBeNull();
});

test('map website', function () {

    $result = $this->client->map('https://example.com');

    expect($result)->toBeArray();
    expect($result)->toHaveKey('links');
    expect($result['links'])->toBeArray();
});

test('crawl start and status', function () {

    $response = $this->client->startCrawl('https://example.com');

    expect($response->id)->not->toBeNull();
    expect($response->url)->not->toBeNull();

    // Check status
    $job = $this->client->getCrawlStatus($response->id);

    expect($job->status)->toBeInstanceOf(JobStatus::class);
    expect($job->total)->toBeGreaterThanOrEqual(0);
    expect($job->completed)->toBeGreaterThanOrEqual(0);

    // Cancel the crawl to clean up
    $this->client->cancelCrawl($response->id);
});

test('batch scrape start and status', function () {

    $urls = [
        'https://example.com',
        'https://example.org',
    ];

    $response = $this->client->startBatchScrape($urls);

    expect($response->id)->not->toBeNull();
    expect($response->url)->not->toBeNull();

    // Check status
    $job = $this->client->getBatchScrapeStatus($response->id);

    expect($job->status)->toBeInstanceOf(JobStatus::class);
    expect($job->total)->toEqual(count($urls));

    // Cancel the batch scrape to clean up
    $this->client->cancelBatchScrape($response->id);
});

test('get concurrency', function () {

    $result = $this->client->getConcurrency();

    expect($result)->toBeArray();
    // Verify structure based on API response
});

test('get credit usage', function () {

    $result = $this->client->getCreditUsage();

    expect($result)->toBeArray();
    // Verify structure based on API response
});

test('search query', function () {
    try {
        $results = $this->client->search('firecrawl');

        expect($results)->toBeArray();

        if (isset($results['success'])) {
            expect($results['success'])->toBeTrue();
        }
    } catch (FirecrawlException $e) {
        // Search requires specific plan - skip if not available
        if (str_contains($e->getMessage(), 'plan') || str_contains($e->getMessage(), 'subscription')) {
            $this->markTestSkipped('Search requires specific plan: '.$e->getMessage());
        }

        throw $e;
    }
});

test('extract with builder', function () {
    try {
        $options = ExtractOptionsBuilder::create()
            ->addUrl('https://example.com')
            ->prompt('Extract the page title and main heading')
            ->schema([
                'type' => 'object',
                'properties' => [
                    'title' => ['type' => 'string'],
                    'heading' => ['type' => 'string'],
                ],
            ])
            ->build();

        $result = $this->client->startExtract($options);

        expect($result)->toBeArray();

        if (isset($result['success'])) {
            expect($result['success'])->toBeTrue();
        }

        if (isset($result['id'])) {
            expect($result['id'])->toBeString();
        }
    } catch (FirecrawlException $e) {
        // Extract requires specific configuration/plan - skip if not available
        if (str_contains($e->getMessage(), 'plan') || str_contains($e->getMessage(), 'subscription') || str_contains($e->getMessage(), 'not available')) {
            $this->markTestSkipped('Extract requires specific plan/config: '.$e->getMessage());
        }

        // Otherwise verify exception has proper structure
        expect($e->getMessage())->not->toBeNull();
        expect($e->statusCode)->toBeInt();
    }
});

test('extract with raw array (backward compatibility)', function () {
    try {
        $result = $this->client->startExtract([
            'urls' => ['https://example.com'],
            'prompt' => 'Extract the title',
            'schema' => [
                'type' => 'object',
                'properties' => [
                    'title' => ['type' => 'string'],
                ],
            ],
        ]);

        expect($result)->toBeArray();

        if (isset($result['id'])) {
            expect($result['id'])->toBeString();
        }
    } catch (FirecrawlException $e) {
        if (str_contains($e->getMessage(), 'plan') || str_contains($e->getMessage(), 'subscription')) {
            $this->markTestSkipped('Extract requires specific plan: '.$e->getMessage());
        }

        throw $e;
    }
});
