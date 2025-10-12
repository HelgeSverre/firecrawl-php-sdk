# Changelog

All notable changes to the Firecrawl PHP SDK will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.0.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [1.0.0] - 2025-01-11

### Added

- Initial release of Firecrawl PHP SDK
- Complete implementation of Firecrawl API v2 endpoints
- Full type safety with PHP 8.3+ features
- Comprehensive exception hierarchy
- HTTP client with retry logic and exponential backoff
- Data Transfer Objects (DTOs) for all API structures
- Enums for type-safe constants
- Fluent builder for ScrapeOptions
- Browser automation actions support
- Pagination support for crawl and batch jobs
- Polling/waiter patterns for async operations
- Complete documentation and examples
- PSR-12 compliant code
- PHPStan max level static analysis configuration
- PHP-CS-Fixer configuration

#### API Methods

- Scraping: `scrape()`
- Search: `search()`
- Mapping: `map()`
- Crawling: `startCrawl()`, `getCrawlStatus()`, `cancelCrawl()`, `crawl()`, `getCrawlErrors()`, `getActiveCrawls()`, `crawlParamsPreview()`
- Batch Scraping: `startBatchScrape()`, `getBatchScrapeStatus()`, `getBatchScrapeErrors()`, `cancelBatchScrape()`, `batchScrape()`
- Extract: `startExtract()`, `getExtractStatus()`, `extract()`
- Usage: `getConcurrency()`, `getCreditUsage()`, `getTokenUsage()`, `getCreditUsageHistorical()`, `getTokenUsageHistorical()`, `getQueueStatus()`

#### Features

- Type-safe enums: Format, JobStatus, ProxyType, ScrollDirection, SitemapMode, PdfFormat, WebhookEvent
- Readonly DTOs for immutability
- Named arguments support
- Comprehensive error handling
- Webhook support
- Location-based scraping
- Custom proxy configuration
- Browser automation actions
- Cache control
- Mobile emulation

### Requirements

- PHP 8.3 or higher
- Guzzle HTTP client 7.x
- ext-json

[1.0.0]: https://github.com/firecrawl/firecrawl/releases/tag/php-sdk-v1.0.0
