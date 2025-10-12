<?php

declare(strict_types=1);

namespace HelgeSverre\Firecrawl\Builders;

use HelgeSverre\Firecrawl\DTO\Actions\Action;
use HelgeSverre\Firecrawl\DTO\LocationConfig;
use HelgeSverre\Firecrawl\DTO\ScrapeOptions;
use HelgeSverre\Firecrawl\Enums\Format;
use HelgeSverre\Firecrawl\Enums\ProxyType;

/**
 * Fluent builder for ScrapeOptions.
 */
final class ScrapeOptionsBuilder
{
    /** @var Format[] */
    private array $formats = [];

    /** @var array<string, string> */
    private array $headers = [];

    /** @var string[] */
    private array $includeTags = [];

    /** @var string[] */
    private array $excludeTags = [];

    private ?bool $onlyMainContent = null;

    private ?int $timeout = null;

    private ?int $waitFor = null;

    private ?bool $mobile = null;

    /** @var array<string|array{type: string, maxPages?: int}> */
    private array $parsers = [];

    /** @var Action[] */
    private array $actions = [];

    private ?LocationConfig $location = null;

    private ?bool $skipTlsVerification = null;

    private ?bool $removeBase64Images = null;

    private ?bool $fastMode = null;

    private ?string $useMock = null;

    private ?bool $blockAds = null;

    private ProxyType|string|null $proxy = null;

    private ?int $maxAge = null;

    private ?bool $storeInCache = null;

    private ?string $integration = null;

    public static function create(): self
    {
        return new self();
    }

    /**
     * @param  Format[]  $formats
     */
    public function formats(array $formats): self
    {
        $this->formats = $formats;

        return $this;
    }

    public function addFormat(Format $format): self
    {
        $this->formats[] = $format;

        return $this;
    }

    /**
     * @param  array<string, string>  $headers
     */
    public function headers(array $headers): self
    {
        $this->headers = $headers;

        return $this;
    }

    public function addHeader(string $name, string $value): self
    {
        $this->headers[$name] = $value;

        return $this;
    }

    /**
     * @param  string[]  $tags
     */
    public function includeTags(array $tags): self
    {
        $this->includeTags = $tags;

        return $this;
    }

    /**
     * @param  string[]  $tags
     */
    public function excludeTags(array $tags): self
    {
        $this->excludeTags = $tags;

        return $this;
    }

    public function onlyMainContent(bool $onlyMainContent = true): self
    {
        $this->onlyMainContent = $onlyMainContent;

        return $this;
    }

    public function timeout(int $milliseconds): self
    {
        $this->timeout = $milliseconds;

        return $this;
    }

    public function waitFor(int $milliseconds): self
    {
        $this->waitFor = $milliseconds;

        return $this;
    }

    public function mobile(bool $mobile = true): self
    {
        $this->mobile = $mobile;

        return $this;
    }

    /**
     * @param  Action[]  $actions
     */
    public function actions(array $actions): self
    {
        $this->actions = $actions;

        return $this;
    }

    public function addAction(Action $action): self
    {
        $this->actions[] = $action;

        return $this;
    }

    public function location(LocationConfig $location): self
    {
        $this->location = $location;

        return $this;
    }

    public function skipTlsVerification(bool $skip = true): self
    {
        $this->skipTlsVerification = $skip;

        return $this;
    }

    public function removeBase64Images(bool $remove = true): self
    {
        $this->removeBase64Images = $remove;

        return $this;
    }

    public function fastMode(bool $fastMode = true): self
    {
        $this->fastMode = $fastMode;

        return $this;
    }

    public function useMock(string $mockName): self
    {
        $this->useMock = $mockName;

        return $this;
    }

    public function blockAds(bool $block = true): self
    {
        $this->blockAds = $block;

        return $this;
    }

    public function proxy(ProxyType|string $proxy): self
    {
        $this->proxy = $proxy;

        return $this;
    }

    public function maxAge(int $seconds): self
    {
        $this->maxAge = $seconds;

        return $this;
    }

    public function storeInCache(bool $store = true): self
    {
        $this->storeInCache = $store;

        return $this;
    }

    public function integration(string $integration): self
    {
        $this->integration = $integration;

        return $this;
    }

    public function build(): ScrapeOptions
    {
        return new ScrapeOptions(
            formats: $this->formats ?: null,
            headers: $this->headers ?: null,
            includeTags: $this->includeTags ?: null,
            excludeTags: $this->excludeTags ?: null,
            onlyMainContent: $this->onlyMainContent,
            timeout: $this->timeout,
            waitFor: $this->waitFor,
            mobile: $this->mobile,
            parsers: $this->parsers ?: null,
            actions: $this->actions ?: null,
            location: $this->location,
            skipTlsVerification: $this->skipTlsVerification,
            removeBase64Images: $this->removeBase64Images,
            fastMode: $this->fastMode,
            useMock: $this->useMock,
            blockAds: $this->blockAds,
            proxy: $this->proxy,
            maxAge: $this->maxAge,
            storeInCache: $this->storeInCache,
            integration: $this->integration,
        );
    }
}
