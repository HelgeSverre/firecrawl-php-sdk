<?php

declare(strict_types=1);

namespace HelgeSverre\Firecrawl\DTO;

/**
 * Response from starting a batch scrape job.
 */
final readonly class BatchScrapeResponse
{
    /**
     * @param  string[]  $invalidURLs
     */
    public function __construct(
        public string $id,
        public string $url,
        public array $invalidURLs = [],
    ) {
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            id: $data['id'],
            url: $data['url'],
            invalidURLs: $data['invalidURLs'] ?? [],
        );
    }
}
