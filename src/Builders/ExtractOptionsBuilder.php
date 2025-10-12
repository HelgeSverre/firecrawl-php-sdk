<?php

declare(strict_types=1);

namespace HelgeSverre\Firecrawl\Builders;

use HelgeSverre\Firecrawl\DTO\ExtractOptions;
use HelgeSverre\Firecrawl\DTO\ScrapeOptions;

/**
 * Fluent builder for ExtractOptions.
 */
final class ExtractOptionsBuilder
{
    /** @var string[] */
    private array $urls = [];

    private ?string $prompt = null;

    /** @var array<string, mixed>|null */
    private ?array $schema = null;

    private ?bool $enableWebSearch = null;

    private ?bool $ignoreSitemap = null;

    private ?bool $includeSubdomains = null;

    private ?bool $showSources = null;

    private ?ScrapeOptions $scrapeOptions = null;

    private ?bool $ignoreInvalidURLs = null;

    public static function create(): self
    {
        return new self();
    }

    /**
     * Set all URLs at once.
     *
     * @param  string[]  $urls
     */
    public function urls(array $urls): self
    {
        $this->urls = $urls;

        return $this;
    }

    /**
     * Add a single URL.
     */
    public function addUrl(string $url): self
    {
        $this->urls[] = $url;

        return $this;
    }

    /**
     * Set the prompt to guide extraction.
     */
    public function prompt(string $prompt): self
    {
        $this->prompt = $prompt;

        return $this;
    }

    /**
     * Set the JSON Schema for extraction structure.
     *
     * @param  array<string, mixed>  $schema
     */
    public function schema(array $schema): self
    {
        $this->schema = $schema;

        return $this;
    }

    /**
     * Enable web search to find additional data.
     */
    public function enableWebSearch(bool $enable = true): self
    {
        $this->enableWebSearch = $enable;

        return $this;
    }

    /**
     * Ignore sitemap.xml files during scanning.
     */
    public function ignoreSitemap(bool $ignore = true): self
    {
        $this->ignoreSitemap = $ignore;

        return $this;
    }

    /**
     * Scan subdomains of provided URLs.
     */
    public function includeSubdomains(bool $include = true): self
    {
        $this->includeSubdomains = $include;

        return $this;
    }

    /**
     * Include source information in response.
     */
    public function showSources(bool $show = true): self
    {
        $this->showSources = $show;

        return $this;
    }

    /**
     * Set scraping configuration options.
     */
    public function scrapeOptions(ScrapeOptions $options): self
    {
        $this->scrapeOptions = $options;

        return $this;
    }

    /**
     * Skip invalid URLs instead of failing the entire request.
     */
    public function ignoreInvalidURLs(bool $ignore = true): self
    {
        $this->ignoreInvalidURLs = $ignore;

        return $this;
    }

    /**
     * Build the ExtractOptions instance.
     */
    public function build(): ExtractOptions
    {
        return new ExtractOptions(
            urls: $this->urls,
            prompt: $this->prompt,
            schema: $this->schema,
            enableWebSearch: $this->enableWebSearch,
            ignoreSitemap: $this->ignoreSitemap,
            includeSubdomains: $this->includeSubdomains,
            showSources: $this->showSources,
            scrapeOptions: $this->scrapeOptions,
            ignoreInvalidURLs: $this->ignoreInvalidURLs,
        );
    }
}
