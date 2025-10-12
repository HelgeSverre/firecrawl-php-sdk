<?php

declare(strict_types=1);

namespace HelgeSverre\Firecrawl\DTO;

use HelgeSverre\Firecrawl\DTO\Actions\Action;
use HelgeSverre\Firecrawl\Enums\Format;
use HelgeSverre\Firecrawl\Enums\ProxyType;

/**
 * Options for scraping a single URL.
 */
final readonly class ScrapeOptions
{
    /**
     * @param  Format[]|null  $formats  Output formats to generate
     * @param  array<string, string>|null  $headers  Custom HTTP headers
     * @param  string[]|null  $includeTags  HTML tags to include
     * @param  string[]|null  $excludeTags  HTML tags to exclude
     * @param  bool|null  $onlyMainContent  Extract only main content
     * @param  int|null  $timeout  Request timeout in milliseconds
     * @param  int|null  $waitFor  Wait time before scraping in milliseconds
     * @param  bool|null  $mobile  Use mobile user agent
     * @param  array<string|array{type: string, maxPages?: int}>|null  $parsers  Content parsers to use
     * @param  Action[]|null  $actions  Browser automation actions
     * @param  LocationConfig|null  $location  Geolocation configuration
     * @param  bool|null  $skipTlsVerification  Skip TLS certificate verification
     * @param  bool|null  $removeBase64Images  Remove base64-encoded images
     * @param  bool|null  $fastMode  Use fast mode (reduced accuracy)
     * @param  string|null  $useMock  Use mock response for testing
     * @param  bool|null  $blockAds  Block advertisements
     * @param  ProxyType|string|null  $proxy  Proxy type or custom proxy URL
     * @param  int|null  $maxAge  Cache max age in seconds
     * @param  bool|null  $storeInCache  Store result in cache
     * @param  string|null  $integration  Integration identifier
     */
    public function __construct(
        public ?array $formats = null,
        public ?array $headers = null,
        public ?array $includeTags = null,
        public ?array $excludeTags = null,
        public ?bool $onlyMainContent = null,
        public ?int $timeout = null,
        public ?int $waitFor = null,
        public ?bool $mobile = null,
        public ?array $parsers = null,
        public ?array $actions = null,
        public ?LocationConfig $location = null,
        public ?bool $skipTlsVerification = null,
        public ?bool $removeBase64Images = null,
        public ?bool $fastMode = null,
        public ?string $useMock = null,
        public ?bool $blockAds = null,
        public ProxyType|string|null $proxy = null,
        public ?int $maxAge = null,
        public ?bool $storeInCache = null,
        public ?string $integration = null,
    ) {
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];

        if ($this->formats !== null) {
            $data['formats'] = array_map(fn (Format $f) => $f->value, $this->formats);
        }

        if ($this->headers !== null) {
            $data['headers'] = $this->headers;
        }

        if ($this->includeTags !== null) {
            $data['includeTags'] = $this->includeTags;
        }

        if ($this->excludeTags !== null) {
            $data['excludeTags'] = $this->excludeTags;
        }

        if ($this->onlyMainContent !== null) {
            $data['onlyMainContent'] = $this->onlyMainContent;
        }

        if ($this->timeout !== null) {
            $data['timeout'] = $this->timeout;
        }

        if ($this->waitFor !== null) {
            $data['waitFor'] = $this->waitFor;
        }

        if ($this->mobile !== null) {
            $data['mobile'] = $this->mobile;
        }

        if ($this->parsers !== null) {
            $data['parsers'] = $this->parsers;
        }

        if ($this->actions !== null) {
            $data['actions'] = array_map(fn (Action $a) => $a->toArray(), $this->actions);
        }

        if ($this->location !== null) {
            $data['location'] = $this->location->toArray();
        }

        if ($this->skipTlsVerification !== null) {
            $data['skipTlsVerification'] = $this->skipTlsVerification;
        }

        if ($this->removeBase64Images !== null) {
            $data['removeBase64Images'] = $this->removeBase64Images;
        }

        if ($this->fastMode !== null) {
            $data['fastMode'] = $this->fastMode;
        }

        if ($this->useMock !== null) {
            $data['useMock'] = $this->useMock;
        }

        if ($this->blockAds !== null) {
            $data['blockAds'] = $this->blockAds;
        }

        if ($this->proxy !== null) {
            $data['proxy'] = $this->proxy instanceof ProxyType ? $this->proxy->value : $this->proxy;
        }

        if ($this->maxAge !== null) {
            $data['maxAge'] = $this->maxAge;
        }

        if ($this->storeInCache !== null) {
            $data['storeInCache'] = $this->storeInCache;
        }

        if ($this->integration !== null) {
            $data['integration'] = $this->integration;
        }

        return $data;
    }
}
