<?php

declare(strict_types=1);

namespace HelgeSverre\Firecrawl\DTO;

/**
 * Response from starting a crawl job.
 */
final readonly class CrawlResponse
{
    public function __construct(
        public string $id,
        public string $url,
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
        );
    }
}
