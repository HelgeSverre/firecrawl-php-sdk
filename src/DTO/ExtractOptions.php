<?php

declare(strict_types=1);

namespace HelgeSverre\Firecrawl\DTO;

/**
 * Options for extract operations.
 */
final readonly class ExtractOptions
{
    /**
     * @param  string[]  $urls  URLs to extract data from
     * @param  string|null  $prompt  Guidance for the extraction process
     * @param  array<string, mixed>|null  $schema  JSON Schema defining extraction structure
     * @param  bool|null  $enableWebSearch  Use web search to find additional data
     * @param  bool|null  $ignoreSitemap  Ignore sitemap.xml files during scanning
     * @param  bool|null  $includeSubdomains  Scan subdomains of provided URLs
     * @param  bool|null  $showSources  Include source information in response
     * @param  ScrapeOptions|null  $scrapeOptions  Scraping configuration options
     * @param  bool|null  $ignoreInvalidURLs  Skip invalid URLs instead of failing request
     */
    public function __construct(
        public array $urls,
        public ?string $prompt = null,
        public ?array $schema = null,
        public ?bool $enableWebSearch = null,
        public ?bool $ignoreSitemap = null,
        public ?bool $includeSubdomains = null,
        public ?bool $showSources = null,
        public ?ScrapeOptions $scrapeOptions = null,
        public ?bool $ignoreInvalidURLs = null,
    ) {
    }

    /**
     * Convert to API request array.
     *
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = ['urls' => $this->urls];

        if ($this->prompt !== null) {
            $data['prompt'] = $this->prompt;
        }

        if ($this->schema !== null) {
            $data['schema'] = $this->schema;
        }

        if ($this->enableWebSearch !== null) {
            $data['enableWebSearch'] = $this->enableWebSearch;
        }

        if ($this->ignoreSitemap !== null) {
            $data['ignoreSitemap'] = $this->ignoreSitemap;
        }

        if ($this->includeSubdomains !== null) {
            $data['includeSubdomains'] = $this->includeSubdomains;
        }

        if ($this->showSources !== null) {
            $data['showSources'] = $this->showSources;
        }

        if ($this->scrapeOptions !== null) {
            $data['scrapeOptions'] = $this->scrapeOptions->toArray();
        }

        if ($this->ignoreInvalidURLs !== null) {
            $data['ignoreInvalidURLs'] = $this->ignoreInvalidURLs;
        }

        return $data;
    }
}
