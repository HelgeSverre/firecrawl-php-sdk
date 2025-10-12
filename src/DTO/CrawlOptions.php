<?php

declare(strict_types=1);

namespace HelgeSverre\Firecrawl\DTO;

use HelgeSverre\Firecrawl\Enums\SitemapMode;

/**
 * Options for crawling a website.
 */
final readonly class CrawlOptions
{
    /**
     * @param  string|null  $prompt  Natural language crawl instructions
     * @param  string[]|null  $excludePaths  URL patterns to exclude
     * @param  string[]|null  $includePaths  URL patterns to include
     * @param  int|null  $maxDiscoveryDepth  Maximum depth for link discovery
     * @param  SitemapMode|null  $sitemap  Sitemap handling mode
     * @param  bool|null  $ignoreQueryParameters  Ignore query parameters in URLs
     * @param  int|null  $limit  Maximum number of pages to crawl
     * @param  bool|null  $crawlEntireDomain  Crawl entire domain
     * @param  bool|null  $allowExternalLinks  Allow external links
     * @param  bool|null  $allowSubdomains  Allow subdomains
     * @param  int|null  $delay  Delay between requests in milliseconds
     * @param  int|null  $maxConcurrency  Maximum concurrent requests
     * @param  string|WebhookConfig|null  $webhook  Webhook URL or configuration
     * @param  ScrapeOptions|null  $scrapeOptions  Options for scraping each page
     * @param  bool|null  $zeroDataRetention  Don't store data
     * @param  string|null  $integration  Integration identifier
     */
    public function __construct(
        public ?string $prompt = null,
        public ?array $excludePaths = null,
        public ?array $includePaths = null,
        public ?int $maxDiscoveryDepth = null,
        public ?SitemapMode $sitemap = null,
        public ?bool $ignoreQueryParameters = null,
        public ?int $limit = null,
        public ?bool $crawlEntireDomain = null,
        public ?bool $allowExternalLinks = null,
        public ?bool $allowSubdomains = null,
        public ?int $delay = null,
        public ?int $maxConcurrency = null,
        public string|WebhookConfig|null $webhook = null,
        public ?ScrapeOptions $scrapeOptions = null,
        public ?bool $zeroDataRetention = null,
        public ?string $integration = null,
    ) {
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];

        if ($this->prompt !== null) {
            $data['prompt'] = $this->prompt;
        }

        if ($this->excludePaths !== null) {
            $data['excludePaths'] = $this->excludePaths;
        }

        if ($this->includePaths !== null) {
            $data['includePaths'] = $this->includePaths;
        }

        if ($this->maxDiscoveryDepth !== null) {
            $data['maxDiscoveryDepth'] = $this->maxDiscoveryDepth;
        }

        if ($this->sitemap !== null) {
            $data['sitemap'] = $this->sitemap->value;
        }

        if ($this->ignoreQueryParameters !== null) {
            $data['ignoreQueryParameters'] = $this->ignoreQueryParameters;
        }

        if ($this->limit !== null) {
            $data['limit'] = $this->limit;
        }

        if ($this->crawlEntireDomain !== null) {
            $data['crawlEntireDomain'] = $this->crawlEntireDomain;
        }

        if ($this->allowExternalLinks !== null) {
            $data['allowExternalLinks'] = $this->allowExternalLinks;
        }

        if ($this->allowSubdomains !== null) {
            $data['allowSubdomains'] = $this->allowSubdomains;
        }

        if ($this->delay !== null) {
            $data['delay'] = $this->delay;
        }

        if ($this->maxConcurrency !== null) {
            $data['maxConcurrency'] = $this->maxConcurrency;
        }

        if ($this->webhook !== null) {
            $data['webhook'] = $this->webhook instanceof WebhookConfig
                ? $this->webhook->toArray()
                : $this->webhook;
        }

        if ($this->scrapeOptions !== null) {
            $data['scrapeOptions'] = $this->scrapeOptions->toArray();
        }

        if ($this->zeroDataRetention !== null) {
            $data['zeroDataRetention'] = $this->zeroDataRetention;
        }

        if ($this->integration !== null) {
            $data['integration'] = $this->integration;
        }

        return $data;
    }
}
