<?php

declare(strict_types=1);

namespace HelgeSverre\Firecrawl\DTO;

use HelgeSverre\Firecrawl\Enums\JobStatus;

/**
 * Status and data for a batch scrape job.
 */
final readonly class BatchScrapeJob
{
    /**
     * @param  Document[]  $data
     */
    public function __construct(
        public JobStatus $status,
        public int $total,
        public int $completed,
        public array $data,
        public ?int $creditsUsed = null,
        public ?string $expiresAt = null,
        public ?string $next = null,
    ) {
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        $documents = array_map(
            fn (array $doc) => Document::fromArray($doc),
            $data['data'] ?? [],
        );

        return new self(
            status: JobStatus::from($data['status']),
            total: $data['total'],
            completed: $data['completed'],
            data: $documents,
            creditsUsed: $data['creditsUsed'] ?? null,
            expiresAt: $data['expiresAt'] ?? null,
            next: $data['next'] ?? null,
        );
    }
}
