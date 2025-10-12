<?php

declare(strict_types=1);

namespace HelgeSverre\Firecrawl\DTO;

/**
 * Configuration for automatic pagination of job results.
 */
final readonly class PaginationConfig
{
    public function __construct(
        public bool $autoPaginate = true,
        public ?int $maxPages = null,
        public ?int $maxResults = null,
        public ?int $maxWaitTime = null,
    ) {
    }
}
