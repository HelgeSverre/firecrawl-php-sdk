<?php

declare(strict_types=1);

use HelgeSverre\Firecrawl\DTO\BatchScrapeOptions;
use HelgeSverre\Firecrawl\DTO\CrawlOptions;
use HelgeSverre\Firecrawl\DTO\Document;
use HelgeSverre\Firecrawl\DTO\MapOptions;
use HelgeSverre\Firecrawl\DTO\PaginationConfig;
use HelgeSverre\Firecrawl\DTO\ScrapeOptions;
use HelgeSverre\Firecrawl\Enums\Format;
use HelgeSverre\Firecrawl\Enums\JobStatus;
use HelgeSverre\Firecrawl\Exceptions\TimeoutException;
use HelgeSverre\Firecrawl\Exceptions\ValidationException;
use HelgeSverre\Firecrawl\FirecrawlClient;
use HelgeSverre\Firecrawl\Http\HttpClientInterface;

beforeEach(function () {
    $this->httpMock = Mockery::mock(HttpClientInterface::class);
    $this->client = new FirecrawlClient(httpClient: $this->httpMock);
});

describe('FirecrawlClient construction', function () {
    it('throws exception when API key is empty', function () {
        new FirecrawlClient(apiKey: '');
    })->throws(ValidationException::class, 'API key is required');

    it('throws exception when API URL is empty', function () {
        new FirecrawlClient(apiKey: 'test', apiUrl: '');
    })->throws(ValidationException::class, 'API URL is required');

    it('accepts valid API key and URL', function () {
        $client = new FirecrawlClient(
            apiKey: 'valid-key',
            apiUrl: 'https://api.firecrawl.dev',
        );

        expect($client)->toBeInstanceOf(FirecrawlClient::class);
    });
});

describe('FirecrawlClient scraping', function () {
    test('scrape returns document', function () {
        $this->httpMock
            ->shouldReceive('post')
            ->once()
            ->with('/v2/scrape', Mockery::on(function ($body) {
                return $body['url'] === 'https://example.com';
            }))
            ->andReturn([
                'success' => true,
                'data' => [
                    'markdown' => '# Test Page',
                    'metadata' => ['title' => 'Test'],
                ],
            ]);

        $document = $this->client->scrape('https://example.com');

        expect($document)
            ->toBeDocument()
            ->and($document->markdown)->toBe('# Test Page')
            ->and($document->metadata->title)->toBe('Test');
    });

    test('scrape with options', function () {
        $options = new ScrapeOptions(
            formats: [Format::Markdown, Format::Html],
            onlyMainContent: true,
            timeout: 30000,
        );

        $this->httpMock
            ->shouldReceive('post')
            ->once()
            ->with('/v2/scrape', Mockery::on(function ($body) {
                return $body['url'] === 'https://example.com'
                    && $body['formats'] === ['markdown', 'html']
                    && $body['onlyMainContent'] === true
                    && $body['timeout'] === 30000;
            }))
            ->andReturn([
                'data' => [
                    'markdown' => '# Test',
                    'html' => '<h1>Test</h1>',
                ],
            ]);

        $document = $this->client->scrape('https://example.com', $options);

        expect($document)
            ->toBeDocument()
            ->and($document->markdown)->toBe('# Test')
            ->and($document->html)->toBe('<h1>Test</h1>');
    });
});

describe('FirecrawlClient search', function () {
    test('search returns results', function () {
        $this->httpMock
            ->shouldReceive('post')
            ->once()
            ->with('/v2/search', Mockery::on(function ($body) {
                return $body['query'] === 'firecrawl';
            }))
            ->andReturn([
                'success' => true,
                'data' => [
                    ['url' => 'https://example1.com', 'title' => 'Result 1'],
                    ['url' => 'https://example2.com', 'title' => 'Result 2'],
                ],
            ]);

        $results = $this->client->search('firecrawl');

        expect($results)
            ->toBeArray()
            ->toHaveKey('success')
            ->and($results['success'])->toBeTrue()
            ->and($results['data'])->toHaveCount(2);
    });

    test('search with additional request params', function () {
        $this->httpMock
            ->shouldReceive('post')
            ->once()
            ->with('/v2/search', Mockery::on(function ($body) {
                return $body['query'] === 'test' && $body['limit'] === 10;
            }))
            ->andReturn(['success' => true, 'data' => []]);

        $results = $this->client->search('test', ['limit' => 10]);

        expect($results)->toBeArray();
    });
});

describe('FirecrawlClient mapping', function () {
    test('map returns links', function () {
        $this->httpMock
            ->shouldReceive('post')
            ->once()
            ->with('/v2/map', Mockery::on(function ($body) {
                return $body['url'] === 'https://example.com';
            }))
            ->andReturn([
                'success' => true,
                'links' => ['https://example.com/page1', 'https://example.com/page2'],
            ]);

        $result = $this->client->map('https://example.com');

        expect($result)
            ->toBeArray()
            ->toHaveKey('links')
            ->and($result['links'])->toHaveCount(2);
    });

    test('map with options', function () {
        $options = new MapOptions(
            includeSubdomains: true,
            limit: 100,
        );

        $this->httpMock
            ->shouldReceive('post')
            ->once()
            ->with('/v2/map', Mockery::on(function ($body) {
                return $body['url'] === 'https://example.com'
                    && $body['includeSubdomains'] === true
                    && $body['limit'] === 100;
            }))
            ->andReturn(['success' => true, 'links' => []]);

        $this->client->map('https://example.com', $options);
    })->throwsNoExceptions();
});

describe('FirecrawlClient crawling', function () {
    test('startCrawl returns crawl response', function () {
        $this->httpMock
            ->shouldReceive('post')
            ->once()
            ->with('/v2/crawl', Mockery::on(function ($body) {
                return $body['url'] === 'https://example.com';
            }))
            ->andReturn([
                'success' => true,
                'id' => 'crawl-123',
                'url' => 'https://api.firecrawl.dev/v2/crawl/crawl-123',
            ]);

        $response = $this->client->startCrawl('https://example.com');

        expect($response)
            ->toBeCrawlResponse()
            ->and($response->id)->toBe('crawl-123')
            ->and($response->url)->toBe('https://api.firecrawl.dev/v2/crawl/crawl-123');
    });

    test('startCrawl with options', function () {
        $options = new CrawlOptions(
            maxDiscoveryDepth: 3,
            limit: 100,
        );

        $this->httpMock
            ->shouldReceive('post')
            ->once()
            ->with('/v2/crawl', Mockery::on(function ($body) {
                return $body['url'] === 'https://example.com'
                    && $body['maxDiscoveryDepth'] === 3
                    && $body['limit'] === 100;
            }))
            ->andReturn([
                'id' => 'crawl-123',
                'url' => 'https://api.firecrawl.dev/v2/crawl/crawl-123',
            ]);

        $this->client->startCrawl('https://example.com', $options);
    })->throwsNoExceptions();

    test('getCrawlStatus returns job', function () {
        $this->httpMock
            ->shouldReceive('get')
            ->once()
            ->with('/v2/crawl/crawl-123')
            ->andReturn([
                'status' => 'scraping',
                'total' => 10,
                'completed' => 5,
                'creditsUsed' => 5,
                'expiresAt' => '2025-12-31T23:59:59Z',
                'data' => [],
            ]);

        $job = $this->client->getCrawlStatus('crawl-123');

        expect($job)
            ->toBeCrawlJob()
            ->and($job->status)->toBe(JobStatus::Scraping)
            ->and($job->total)->toBe(10)
            ->and($job->completed)->toBe(5);
    });

    test('cancelCrawl returns true on success', function () {
        $this->httpMock
            ->shouldReceive('delete')
            ->once()
            ->with('/v2/crawl/crawl-123')
            ->andReturn(['success' => true]);

        $result = $this->client->cancelCrawl('crawl-123');

        expect($result)->toBeTrue();
    });

    test('cancelCrawl returns false on failure', function () {
        $this->httpMock
            ->shouldReceive('delete')
            ->once()
            ->with('/v2/crawl/crawl-123')
            ->andReturn(['success' => false]);

        $result = $this->client->cancelCrawl('crawl-123');

        expect($result)->toBeFalse();
    });

    test('getCrawlErrors returns errors', function () {
        $this->httpMock
            ->shouldReceive('get')
            ->once()
            ->with('/v2/crawl/crawl-123/errors')
            ->andReturn([
                'errors' => [
                    ['url' => 'https://example.com/fail', 'error' => '404 Not Found'],
                ],
            ]);

        $errors = $this->client->getCrawlErrors('crawl-123');

        expect($errors)
            ->toBeArray()
            ->toHaveKey('errors')
            ->and($errors['errors'])->toHaveCount(1);
    });

    test('getActiveCrawls returns list', function () {
        $this->httpMock
            ->shouldReceive('get')
            ->once()
            ->with('/v2/crawls')
            ->andReturn([
                'crawls' => [
                    ['id' => 'crawl-1', 'status' => 'scraping'],
                    ['id' => 'crawl-2', 'status' => 'completed'],
                ],
            ]);

        $crawls = $this->client->getActiveCrawls();

        expect($crawls)
            ->toBeArray()
            ->toHaveKey('crawls')
            ->and($crawls['crawls'])->toHaveCount(2);
    });

    test('crawlParamsPreview returns params', function () {
        $this->httpMock
            ->shouldReceive('post')
            ->once()
            ->with('/v2/crawl/params/preview', Mockery::on(function ($body) {
                return $body['url'] === 'https://example.com'
                    && $body['prompt'] === 'scrape all blog posts';
            }))
            ->andReturn(['params' => ['maxDepth' => 2, 'limit' => 50]]);

        $result = $this->client->crawlParamsPreview('https://example.com', 'scrape all blog posts');

        expect($result)
            ->toBeArray()
            ->toHaveKey('params');
    });

    test('crawl waiter completes immediately', function () {
        $this->httpMock
            ->shouldReceive('post')
            ->once()
            ->with('/v2/crawl', Mockery::any())
            ->andReturn([
                'id' => 'crawl-123',
                'url' => 'https://api.firecrawl.dev/v2/crawl/crawl-123',
            ]);

        $this->httpMock
            ->shouldReceive('get')
            ->once()
            ->with('/v2/crawl/crawl-123')
            ->andReturn([
                'status' => 'completed',
                'total' => 10,
                'completed' => 10,
                'creditsUsed' => 10,
                'expiresAt' => '2025-12-31T23:59:59Z',
                'data' => [],
            ]);

        $job = $this->client->crawl('https://example.com', pollInterval: 1, timeout: 10);

        expect($job)
            ->toBeCrawlJob()
            ->and($job->status)->toBe(JobStatus::Completed);
    });

    test('crawl waiter throws timeout exception', function () {
        $this->httpMock
            ->shouldReceive('post')
            ->once()
            ->with('/v2/crawl', Mockery::any())
            ->andReturn([
                'id' => 'crawl-123',
                'url' => 'https://api.firecrawl.dev/v2/crawl/crawl-123',
            ]);

        $this->httpMock
            ->shouldReceive('get')
            ->with('/v2/crawl/crawl-123')
            ->andReturn([
                'status' => 'scraping',
                'total' => 100,
                'completed' => 10,
                'creditsUsed' => 10,
                'expiresAt' => '2025-12-31T23:59:59Z',
                'data' => [],
            ]);

        $this->client->crawl('https://example.com', pollInterval: 1, timeout: 2);
    })->throws(TimeoutException::class, 'timed out');
});

describe('FirecrawlClient batch scraping', function () {
    test('startBatchScrape returns response', function () {
        $urls = ['https://example.com/1', 'https://example.com/2'];

        $this->httpMock
            ->shouldReceive('post')
            ->once()
            ->with('/v2/batch/scrape', Mockery::on(function ($body) use ($urls) {
                return $body['urls'] === $urls;
            }), [])
            ->andReturn([
                'success' => true,
                'id' => 'batch-123',
                'url' => 'https://api.firecrawl.dev/v2/batch/scrape/batch-123',
            ]);

        $response = $this->client->startBatchScrape($urls);

        expect($response)
            ->toBeBatchScrapeResponse()
            ->and($response->id)->toBe('batch-123');
    });

    test('startBatchScrape with idempotency key', function () {
        $urls = ['https://example.com/1'];
        $options = new BatchScrapeOptions(idempotencyKey: 'unique-key-123');

        $this->httpMock
            ->shouldReceive('post')
            ->once()
            ->with(
                '/v2/batch/scrape',
                Mockery::any(),
                ['x-idempotency-key' => 'unique-key-123'],
            )
            ->andReturn([
                'id' => 'batch-123',
                'url' => 'https://api.firecrawl.dev/v2/batch/scrape/batch-123',
            ]);

        $this->client->startBatchScrape($urls, $options);
    })->throwsNoExceptions();

    test('getBatchScrapeStatus returns job', function () {
        $this->httpMock
            ->shouldReceive('get')
            ->once()
            ->with('/v2/batch/scrape/batch-123')
            ->andReturn([
                'status' => 'scraping',
                'total' => 10,
                'completed' => 5,
                'creditsUsed' => 5,
                'expiresAt' => '2025-12-31T23:59:59Z',
                'data' => [],
            ]);

        $job = $this->client->getBatchScrapeStatus('batch-123');

        expect($job)
            ->toBeBatchScrapeJob()
            ->and($job->status)->toBe(JobStatus::Scraping);
    });

    test('getBatchScrapeErrors returns errors', function () {
        $this->httpMock
            ->shouldReceive('get')
            ->once()
            ->with('/v2/batch/scrape/batch-123/errors')
            ->andReturn(['errors' => []]);

        $errors = $this->client->getBatchScrapeErrors('batch-123');

        expect($errors)->toBeArray();
    });

    test('cancelBatchScrape returns true on success', function () {
        $this->httpMock
            ->shouldReceive('delete')
            ->once()
            ->with('/v2/batch/scrape/batch-123')
            ->andReturn(['success' => true]);

        $result = $this->client->cancelBatchScrape('batch-123');

        expect($result)->toBeTrue();
    });

    test('batchScrape waiter completes successfully', function () {
        $this->httpMock
            ->shouldReceive('post')
            ->once()
            ->with('/v2/batch/scrape', Mockery::any(), [])
            ->andReturn([
                'id' => 'batch-123',
                'url' => 'https://api.firecrawl.dev/v2/batch/scrape/batch-123',
            ]);

        $this->httpMock
            ->shouldReceive('get')
            ->once()
            ->with('/v2/batch/scrape/batch-123')
            ->andReturn([
                'status' => 'completed',
                'total' => 5,
                'completed' => 5,
                'creditsUsed' => 5,
                'expiresAt' => '2025-12-31T23:59:59Z',
                'data' => [],
            ]);

        $job = $this->client->batchScrape(['https://example.com'], pollInterval: 1, timeout: 10);

        expect($job)
            ->toBeBatchScrapeJob()
            ->and($job->status)->toBe(JobStatus::Completed);
    });
});

describe('FirecrawlClient extraction', function () {
    test('startExtract returns response', function () {
        $args = ['url' => 'https://example.com', 'schema' => ['title' => 'string']];

        $this->httpMock
            ->shouldReceive('post')
            ->once()
            ->with('/v2/extract', Mockery::on(function ($body) use ($args) {
                return $body['url'] === $args['url'] && isset($body['schema']);
            }))
            ->andReturn(['id' => 'extract-123', 'status' => 'processing']);

        $result = $this->client->startExtract($args);

        expect($result)
            ->toBeArray()
            ->and($result['id'])->toBe('extract-123');
    });

    test('getExtractStatus returns status', function () {
        $this->httpMock
            ->shouldReceive('get')
            ->once()
            ->with('/v2/extract/extract-123')
            ->andReturn(['status' => 'completed', 'data' => ['title' => 'Test']]);

        $result = $this->client->getExtractStatus('extract-123');

        expect($result)
            ->toBeArray()
            ->and($result['status'])->toBe('completed');
    });

    test('extract waiter returns immediately when no id', function () {
        $this->httpMock
            ->shouldReceive('post')
            ->once()
            ->with('/v2/extract', Mockery::any())
            ->andReturn(['status' => 'completed', 'data' => ['title' => 'Test']]);

        $result = $this->client->extract(['url' => 'https://example.com']);

        expect($result)
            ->toBeArray()
            ->and($result['status'])->toBe('completed');
    });

    test('extract waiter polls until completion', function () {
        $this->httpMock
            ->shouldReceive('post')
            ->once()
            ->with('/v2/extract', Mockery::any())
            ->andReturn(['id' => 'extract-123', 'status' => 'processing']);

        $this->httpMock
            ->shouldReceive('get')
            ->once()
            ->with('/v2/extract/extract-123')
            ->andReturn(['status' => 'completed', 'data' => ['title' => 'Test']]);

        $result = $this->client->extract(['url' => 'https://example.com'], pollInterval: 1, timeout: 10);

        expect($result)
            ->toBeArray()
            ->and($result['status'])->toBe('completed');
    });
});

describe('FirecrawlClient usage endpoints', function () {
    test('getConcurrency returns info', function () {
        $this->httpMock
            ->shouldReceive('get')
            ->once()
            ->with('/v2/team/queue-status')
            ->andReturn(['current' => 5, 'limit' => 10]);

        $result = $this->client->getConcurrency();

        expect($result)
            ->toBeArray()
            ->toHaveKeys(['current', 'limit']);
    });

    test('getCreditUsage returns info', function () {
        $this->httpMock
            ->shouldReceive('get')
            ->once()
            ->with('/v2/team/credit-usage')
            ->andReturn(['used' => 1000, 'remaining' => 9000]);

        $result = $this->client->getCreditUsage();

        expect($result)
            ->toBeArray()
            ->toHaveKeys(['used', 'remaining']);
    });

    test('getTokenUsage returns info', function () {
        $this->httpMock
            ->shouldReceive('get')
            ->once()
            ->with('/v2/team/token-usage')
            ->andReturn(['used' => 5000]);

        $result = $this->client->getTokenUsage();

        expect($result)
            ->toBeArray()
            ->toHaveKey('used');
    });

    test('getCreditUsageHistorical without API key breakdown', function () {
        $this->httpMock
            ->shouldReceive('get')
            ->once()
            ->with('/v2/team/credit-usage/historical')
            ->andReturn(['history' => []]);

        $result = $this->client->getCreditUsageHistorical(false);

        expect($result)->toBeArray();
    });

    test('getCreditUsageHistorical with API key breakdown', function () {
        $this->httpMock
            ->shouldReceive('get')
            ->once()
            ->with('/v2/team/credit-usage/historical?byApiKey=true')
            ->andReturn(['history' => []]);

        $result = $this->client->getCreditUsageHistorical(true);

        expect($result)->toBeArray();
    });

    test('getTokenUsageHistorical without API key breakdown', function () {
        $this->httpMock
            ->shouldReceive('get')
            ->once()
            ->with('/v2/team/token-usage/historical')
            ->andReturn(['history' => []]);

        $result = $this->client->getTokenUsageHistorical(false);

        expect($result)->toBeArray();
    });

    test('getTokenUsageHistorical with API key breakdown', function () {
        $this->httpMock
            ->shouldReceive('get')
            ->once()
            ->with('/v2/team/token-usage/historical?byApiKey=true')
            ->andReturn(['history' => []]);

        $result = $this->client->getTokenUsageHistorical(true);

        expect($result)->toBeArray();
    });

    test('getQueueStatus returns info', function () {
        $this->httpMock
            ->shouldReceive('get')
            ->once()
            ->with('/v2/team/queue-status')
            ->andReturn(['pending' => 10, 'processing' => 5]);

        $result = $this->client->getQueueStatus();

        expect($result)
            ->toBeArray()
            ->toHaveKey('pending');
    });
});

describe('FirecrawlClient pagination', function () {
    test('auto paginate fetches all pages for crawl', function () {
        $pagination = new PaginationConfig(
            autoPaginate: true,
            maxPages: 2,
        );

        $this->httpMock
            ->shouldReceive('get')
            ->with('/v2/crawl/crawl-123')
            ->andReturn([
                'status' => 'completed',
                'total' => 20,
                'completed' => 20,
                'creditsUsed' => 20,
                'expiresAt' => '2025-12-31T23:59:59Z',
                'data' => [['url' => 'page1']],
                'next' => '/v2/crawl/crawl-123?page=2',
            ]);

        $this->httpMock
            ->shouldReceive('get')
            ->with('/v2/crawl/crawl-123?page=2')
            ->andReturn([
                'status' => 'completed',
                'total' => 20,
                'completed' => 20,
                'creditsUsed' => 20,
                'expiresAt' => '2025-12-31T23:59:59Z',
                'data' => [['url' => 'page2']],
                'next' => null,
            ]);

        $job = $this->client->getCrawlStatus('crawl-123', $pagination);

        expect($job)
            ->toBeCrawlJob()
            ->and($job->data)->toHaveCount(2)
            ->and($job->data[0])->toBeInstanceOf(Document::class)
            ->and($job->data[1])->toBeInstanceOf(Document::class);
    });

    test('auto paginate fetches all pages for batch scrape', function () {
        $pagination = new PaginationConfig(
            autoPaginate: true,
            maxPages: 2,
        );

        $this->httpMock
            ->shouldReceive('get')
            ->with('/v2/batch/scrape/batch-123')
            ->andReturn([
                'status' => 'completed',
                'total' => 20,
                'completed' => 20,
                'creditsUsed' => 20,
                'expiresAt' => '2025-12-31T23:59:59Z',
                'data' => [['url' => 'page1']],
                'next' => '/v2/batch/scrape/batch-123?page=2',
            ]);

        $this->httpMock
            ->shouldReceive('get')
            ->with('/v2/batch/scrape/batch-123?page=2')
            ->andReturn([
                'status' => 'completed',
                'total' => 20,
                'completed' => 20,
                'creditsUsed' => 20,
                'expiresAt' => '2025-12-31T23:59:59Z',
                'data' => [['url' => 'page2']],
                'next' => null,
            ]);

        $job = $this->client->getBatchScrapeStatus('batch-123', $pagination);

        expect($job)
            ->toBeBatchScrapeJob()
            ->and($job->data)->toHaveCount(2);
    });
});
