<?php

declare(strict_types=1);

namespace HelgeSverre\Firecrawl;

use HelgeSverre\Firecrawl\DTO\BatchScrapeJob;
use HelgeSverre\Firecrawl\DTO\BatchScrapeOptions;
use HelgeSverre\Firecrawl\DTO\BatchScrapeResponse;
use HelgeSverre\Firecrawl\DTO\CrawlJob;
use HelgeSverre\Firecrawl\DTO\CrawlOptions;
use HelgeSverre\Firecrawl\DTO\CrawlResponse;
use HelgeSverre\Firecrawl\DTO\Document;
use HelgeSverre\Firecrawl\DTO\ExtractOptions;
use HelgeSverre\Firecrawl\DTO\MapOptions;
use HelgeSverre\Firecrawl\DTO\PaginationConfig;
use HelgeSverre\Firecrawl\DTO\ScrapeOptions;
use HelgeSverre\Firecrawl\Exceptions\TimeoutException;
use HelgeSverre\Firecrawl\Exceptions\ValidationException;
use HelgeSverre\Firecrawl\Http\HttpClient;
use HelgeSverre\Firecrawl\Http\HttpClientInterface;

/**
 * Firecrawl PHP SDK Client.
 *
 * Provides typed access to all Firecrawl API v2 endpoints.
 */
final class FirecrawlClient
{
    private const int DEFAULT_POLL_INTERVAL = 2;

    private const int DEFAULT_TIMEOUT = 300;

    private readonly HttpClientInterface $http;

    /**
     * Create a Firecrawl client.
     *
     * @param  string|null  $apiKey  API key (defaults to FIRECRAWL_API_KEY env var)
     * @param  string  $apiUrl  API base URL (defaults to FIRECRAWL_API_URL env var or https://api.firecrawl.dev)
     * @param  int|null  $timeoutMs  Request timeout in milliseconds
     * @param  int|null  $maxRetries  Maximum number of retries for transient failures
     * @param  float|null  $backoffFactor  Exponential backoff factor for retries
     * @param  HttpClientInterface|null  $httpClient  Optional HTTP client for testing/custom implementations
     */
    public function __construct(
        ?string $apiKey = null,
        string $apiUrl = 'https://api.firecrawl.dev/',
        ?int $timeoutMs = null,
        ?int $maxRetries = null,
        ?float $backoffFactor = null,
        ?HttpClientInterface $httpClient = null,
    ) {
        if ($httpClient !== null) {
            // Use injected HTTP client (for testing or custom implementations)
            $this->http = $httpClient;
        } else {
            // Create default HTTP client
            if ($apiKey === null || trim($apiKey) === '') {
                throw new ValidationException('API key is required.');
            }

            if (trim($apiUrl) === '') {
                throw new ValidationException('API URL is required.');
            }

            $this->http = new HttpClient(
                apiKey: $apiKey,
                apiUrl: $apiUrl,
                timeoutMs: $timeoutMs,
                maxRetries: $maxRetries,
                backoffFactor: $backoffFactor,
            );
        }
    }

    /**
     * Scrape a single URL.
     *
     * @param  string  $url  Target URL to scrape
     * @param  ScrapeOptions|null  $options  Scraping options
     * @return Document Scraped document with requested formats
     */
    public function scrape(string $url, ?ScrapeOptions $options = null): Document
    {
        $body = ['url' => $url];

        if ($options !== null) {
            $body = array_merge($body, $options->toArray());
        }

        $response = $this->http->post('/v2/scrape', $body);

        return Document::fromArray($response['data'] ?? $response);
    }

    /**
     * Search the web and optionally scrape each result.
     *
     * @param  string  $query  Search query string
     * @param  array<string, mixed>  $request  Additional search options
     * @return array<string, mixed> Search results
     */
    public function search(string $query, array $request = []): array
    {
        $body = array_merge(['query' => $query], $request);

        return $this->http->post('/v2/search', $body);
    }

    /**
     * Map a site to discover URLs.
     *
     * @param  string  $url  Root URL to map
     * @param  MapOptions|null  $options  Mapping options
     * @return array<string, mixed> Discovered links
     */
    public function map(string $url, ?MapOptions $options = null): array
    {
        $body = ['url' => $url];

        if ($options !== null) {
            $body = array_merge($body, $options->toArray());
        }

        return $this->http->post('/v2/map', $body);
    }

    /**
     * Start a crawl job (async).
     *
     * @param  string  $url  Root URL to crawl
     * @param  CrawlOptions|null  $options  Crawl configuration
     * @return CrawlResponse Job ID and URL
     */
    public function startCrawl(string $url, ?CrawlOptions $options = null): CrawlResponse
    {
        $body = ['url' => $url];

        if ($options !== null) {
            $body = array_merge($body, $options->toArray());
        }

        $response = $this->http->post('/v2/crawl', $body);

        return CrawlResponse::fromArray($response);
    }

    /**
     * Get the status and partial data of a crawl job.
     *
     * @param  string  $jobId  Crawl job ID
     * @param  PaginationConfig|null  $pagination  Pagination configuration
     * @return CrawlJob Job status and data
     */
    public function getCrawlStatus(string $jobId, ?PaginationConfig $pagination = null): CrawlJob
    {
        $job = CrawlJob::fromArray($this->http->get("/v2/crawl/{$jobId}"));

        // Handle pagination if enabled
        if ($pagination !== null && $pagination->autoPaginate && $job->next !== null) {
            $job = $this->paginateCrawlResults($job, $pagination);
        }

        return $job;
    }

    /**
     * Cancel a crawl job.
     *
     * @param  string  $jobId  Crawl job ID
     * @return bool True if cancelled successfully
     */
    public function cancelCrawl(string $jobId): bool
    {
        $response = $this->http->delete("/v2/crawl/{$jobId}");

        return $response['success'] ?? false;
    }

    /**
     * Convenience waiter: start a crawl and poll until it finishes.
     *
     * @param  string  $url  Root URL to crawl
     * @param  CrawlOptions|null  $options  Crawl configuration
     * @param  int  $pollInterval  Polling interval in seconds
     * @param  int  $timeout  Maximum wait time in seconds
     * @return CrawlJob Final job snapshot
     */
    public function crawl(
        string $url,
        ?CrawlOptions $options = null,
        int $pollInterval = self::DEFAULT_POLL_INTERVAL,
        int $timeout = self::DEFAULT_TIMEOUT,
    ): CrawlJob {
        $response = $this->startCrawl($url, $options);

        return $this->waitForCrawl($response->id, $pollInterval, $timeout);
    }

    /**
     * Retrieve crawl errors and robots.txt blocks.
     *
     * @param  string  $crawlId  Crawl job ID
     * @return array<string, mixed> Error details
     */
    public function getCrawlErrors(string $crawlId): array
    {
        return $this->http->get("/v2/crawl/{$crawlId}/errors");
    }

    /**
     * List active crawls for the authenticated team.
     *
     * @return array<string, mixed> Active crawls
     */
    public function getActiveCrawls(): array
    {
        return $this->http->get('/v2/crawls');
    }

    /**
     * Preview normalized crawl parameters produced by a natural-language prompt.
     *
     * @param  string  $url  Root URL
     * @param  string  $prompt  Natural-language instruction
     * @return array<string, mixed> Normalized parameters
     */
    public function crawlParamsPreview(string $url, string $prompt): array
    {
        return $this->http->post('/v2/crawl/params/preview', [
            'url' => $url,
            'prompt' => $prompt,
        ]);
    }

    /**
     * Start a batch scrape job for multiple URLs (async).
     *
     * @param  string[]  $urls  URLs to scrape
     * @param  BatchScrapeOptions|null  $options  Batch options
     * @return BatchScrapeResponse Job ID and URL
     */
    public function startBatchScrape(array $urls, ?BatchScrapeOptions $options = null): BatchScrapeResponse
    {
        $body = ['urls' => $urls];

        if ($options !== null) {
            $body = array_merge($body, $options->toArray());
        }

        $headers = [];
        if ($options !== null && $options->idempotencyKey !== null) {
            $headers['x-idempotency-key'] = $options->idempotencyKey;
        }

        $response = $this->http->post('/v2/batch/scrape', $body, $headers);

        return BatchScrapeResponse::fromArray($response);
    }

    /**
     * Get the status and partial data of a batch scrape job.
     *
     * @param  string  $jobId  Batch job ID
     * @param  PaginationConfig|null  $pagination  Pagination configuration
     * @return BatchScrapeJob Job status and data
     */
    public function getBatchScrapeStatus(string $jobId, ?PaginationConfig $pagination = null): BatchScrapeJob
    {
        $job = BatchScrapeJob::fromArray($this->http->get("/v2/batch/scrape/{$jobId}"));

        // Handle pagination if enabled
        if ($pagination !== null && $pagination->autoPaginate && $job->next !== null) {
            $job = $this->paginateBatchResults($job, $pagination);
        }

        return $job;
    }

    /**
     * Retrieve batch scrape errors and robots.txt blocks.
     *
     * @param  string  $jobId  Batch job ID
     * @return array<string, mixed> Error details
     */
    public function getBatchScrapeErrors(string $jobId): array
    {
        return $this->http->get("/v2/batch/scrape/{$jobId}/errors");
    }

    /**
     * Cancel a batch scrape job.
     *
     * @param  string  $jobId  Batch job ID
     * @return bool True if cancelled successfully
     */
    public function cancelBatchScrape(string $jobId): bool
    {
        $response = $this->http->delete("/v2/batch/scrape/{$jobId}");

        return $response['success'] ?? false;
    }

    /**
     * Convenience waiter: start a batch scrape and poll until it finishes.
     *
     * @param  string[]  $urls  URLs to scrape
     * @param  BatchScrapeOptions|null  $options  Batch options
     * @param  int  $pollInterval  Polling interval in seconds
     * @param  int  $timeout  Maximum wait time in seconds
     * @return BatchScrapeJob Final job snapshot
     */
    public function batchScrape(
        array $urls,
        ?BatchScrapeOptions $options = null,
        int $pollInterval = self::DEFAULT_POLL_INTERVAL,
        int $timeout = self::DEFAULT_TIMEOUT,
    ): BatchScrapeJob {
        $response = $this->startBatchScrape($urls, $options);

        return $this->waitForBatchScrape($response->id, $pollInterval, $timeout);
    }

    /**
     * Start an extract job (async).
     *
     * @param  ExtractOptions|array<string, mixed>  $options  Extraction options or raw array
     * @return array<string, mixed> Job ID or processing state
     */
    public function startExtract(ExtractOptions|array $options): array
    {
        $body = $options instanceof ExtractOptions ? $options->toArray() : $options;

        return $this->http->post('/v2/extract', $body);
    }

    /**
     * Get extract job status/data.
     *
     * @param  string  $jobId  Extract job ID
     * @return array<string, mixed> Extract response
     */
    public function getExtractStatus(string $jobId): array
    {
        return $this->http->get("/v2/extract/{$jobId}");
    }

    /**
     * Convenience waiter: start an extract and poll until it finishes.
     *
     * @param  ExtractOptions|array<string, mixed>  $options  Extraction options or raw array
     * @param  int  $pollInterval  Polling interval in seconds
     * @param  int  $timeout  Maximum wait time in seconds
     * @return array<string, mixed> Final extract response
     */
    public function extract(
        ExtractOptions|array $options,
        int $pollInterval = self::DEFAULT_POLL_INTERVAL,
        int $timeout = self::DEFAULT_TIMEOUT,
    ): array {
        $response = $this->startExtract($options);

        if (!isset($response['id'])) {
            return $response;
        }

        return $this->waitForExtract($response['id'], $pollInterval, $timeout);
    }

    /**
     * Get current concurrency usage.
     *
     * @deprecated Use getQueueStatus() instead
     *
     * @return array<string, mixed> Concurrency info
     */
    public function getConcurrency(): array
    {
        return $this->getQueueStatus();
    }

    /**
     * Get current credit usage.
     *
     * @return array<string, mixed> Credit usage info
     */
    public function getCreditUsage(): array
    {
        return $this->http->get('/v2/team/credit-usage');
    }

    /**
     * Get recent token usage.
     *
     * @return array<string, mixed> Token usage info
     */
    public function getTokenUsage(): array
    {
        return $this->http->get('/v2/team/token-usage');
    }

    /**
     * Get historical credit usage by month.
     *
     * @param  bool  $byApiKey  Break down by API key
     * @return array<string, mixed> Historical credit usage
     */
    public function getCreditUsageHistorical(bool $byApiKey = false): array
    {
        $endpoint = $byApiKey ? '/v2/team/credit-usage/historical?byApiKey=true' : '/v2/team/credit-usage/historical';

        return $this->http->get($endpoint);
    }

    /**
     * Get historical token usage by month.
     *
     * @param  bool  $byApiKey  Break down by API key
     * @return array<string, mixed> Historical token usage
     */
    public function getTokenUsageHistorical(bool $byApiKey = false): array
    {
        $endpoint = $byApiKey ? '/v2/team/token-usage/historical?byApiKey=true' : '/v2/team/token-usage/historical';

        return $this->http->get($endpoint);
    }

    /**
     * Get metrics about the team's scrape queue.
     *
     * @return array<string, mixed> Queue status
     */
    public function getQueueStatus(): array
    {
        return $this->http->get('/v2/team/queue-status');
    }

    /**
     * Wait for a crawl job to complete.
     *
     * @throws TimeoutException
     */
    private function waitForCrawl(string $jobId, int $pollInterval, int $timeout): CrawlJob
    {
        $startTime = time();

        while (true) {
            $job = $this->getCrawlStatus($jobId);

            if ($job->status->isTerminal()) {
                return $job;
            }

            if (time() - $startTime >= $timeout) {
                throw new TimeoutException("Crawl job {$jobId} timed out after {$timeout} seconds");
            }

            sleep($pollInterval);
        }
    }

    /**
     * Wait for a batch scrape job to complete.
     *
     * @throws TimeoutException
     */
    private function waitForBatchScrape(string $jobId, int $pollInterval, int $timeout): BatchScrapeJob
    {
        $startTime = time();

        while (true) {
            $job = $this->getBatchScrapeStatus($jobId);

            if ($job->status->isTerminal()) {
                return $job;
            }

            if (time() - $startTime >= $timeout) {
                throw new TimeoutException("Batch scrape job {$jobId} timed out after {$timeout} seconds");
            }

            sleep($pollInterval);
        }
    }

    /**
     * Wait for an extract job to complete.
     *
     * @return array<string, mixed>
     *
     * @throws TimeoutException
     */
    private function waitForExtract(string $jobId, int $pollInterval, int $timeout): array
    {
        $startTime = time();

        while (true) {
            $response = $this->getExtractStatus($jobId);
            $status = $response['status'] ?? null;

            if (in_array($status, ['completed', 'failed', 'cancelled'], true)) {
                return $response;
            }

            if (time() - $startTime >= $timeout) {
                throw new TimeoutException("Extract job {$jobId} timed out after {$timeout} seconds");
            }

            sleep($pollInterval);
        }
    }

    /**
     * Paginate crawl results automatically.
     */
    private function paginateCrawlResults(CrawlJob $job, PaginationConfig $pagination): CrawlJob
    {
        $allData = $job->data;
        $pages = 0;
        $startTime = time();
        $nextUrl = $job->next;

        while ($nextUrl !== null) {
            // Check pagination limits
            if ($pagination->maxPages !== null && $pages >= $pagination->maxPages) {
                break;
            }

            if ($pagination->maxResults !== null && count($allData) >= $pagination->maxResults) {
                $allData = array_slice($allData, 0, $pagination->maxResults);

                break;
            }

            if ($pagination->maxWaitTime !== null && time() - $startTime >= $pagination->maxWaitTime) {
                break;
            }

            // Fetch next page
            $response = $this->http->get($nextUrl);
            $nextJob = CrawlJob::fromArray($response);

            $allData = array_merge($allData, $nextJob->data);
            $nextUrl = $nextJob->next;
            $pages++;
        }

        return new CrawlJob(
            status: $job->status,
            total: $job->total,
            completed: $job->completed,
            data: $allData,
            creditsUsed: $job->creditsUsed,
            expiresAt: $job->expiresAt,
            next: $nextUrl,
        );
    }

    /**
     * Paginate batch scrape results automatically.
     */
    private function paginateBatchResults(BatchScrapeJob $job, PaginationConfig $pagination): BatchScrapeJob
    {
        $allData = $job->data;
        $pages = 0;
        $startTime = time();
        $nextUrl = $job->next;

        while ($nextUrl !== null) {
            // Check pagination limits
            if ($pagination->maxPages !== null && $pages >= $pagination->maxPages) {
                break;
            }

            if ($pagination->maxResults !== null && count($allData) >= $pagination->maxResults) {
                $allData = array_slice($allData, 0, $pagination->maxResults);

                break;
            }

            if ($pagination->maxWaitTime !== null && time() - $startTime >= $pagination->maxWaitTime) {
                break;
            }

            // Fetch next page
            $response = $this->http->get($nextUrl);
            $nextJob = BatchScrapeJob::fromArray($response);

            $allData = array_merge($allData, $nextJob->data);
            $nextUrl = $nextJob->next;
            $pages++;
        }

        return new BatchScrapeJob(
            status: $job->status,
            total: $job->total,
            completed: $job->completed,
            data: $allData,
            creditsUsed: $job->creditsUsed,
            expiresAt: $job->expiresAt,
            next: $nextUrl,
        );
    }
}
