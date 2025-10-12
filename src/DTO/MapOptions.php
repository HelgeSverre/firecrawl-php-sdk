<?php

declare(strict_types=1);

namespace HelgeSverre\Firecrawl\DTO;

use HelgeSverre\Firecrawl\Enums\SitemapMode;

/**
 * Options for mapping a website.
 */
final readonly class MapOptions
{
    public function __construct(
        public ?string $search = null,
        public ?SitemapMode $sitemap = null,
        public ?bool $includeSubdomains = null,
        public ?int $limit = null,
        public ?int $timeout = null,
        public ?string $integration = null,
        public ?LocationConfig $location = null,
    ) {
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];

        if ($this->search !== null) {
            $data['search'] = $this->search;
        }

        if ($this->sitemap !== null) {
            $data['sitemap'] = $this->sitemap->value;
        }

        if ($this->includeSubdomains !== null) {
            $data['includeSubdomains'] = $this->includeSubdomains;
        }

        if ($this->limit !== null) {
            $data['limit'] = $this->limit;
        }

        if ($this->timeout !== null) {
            $data['timeout'] = $this->timeout;
        }

        if ($this->integration !== null) {
            $data['integration'] = $this->integration;
        }

        if ($this->location !== null) {
            $data['location'] = $this->location->toArray();
        }

        return $data;
    }
}
