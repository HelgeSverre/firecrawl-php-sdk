<?php

declare(strict_types=1);

namespace HelgeSverre\Firecrawl\DTO;

/**
 * A scraped document with various output formats.
 */
final readonly class Document
{
    /**
     * @param  string[]|null  $links
     * @param  string[]|null  $images
     * @param  array<array{selector: string, attribute: string, values: string[]}>|null  $attributes
     * @param  array<string, mixed>|null  $actions
     * @param  array<string, mixed>|null  $changeTracking
     */
    public function __construct(
        public ?string $markdown = null,
        public ?string $html = null,
        public ?string $rawHtml = null,
        public mixed $json = null,
        public ?string $summary = null,
        public ?DocumentMetadata $metadata = null,
        public ?array $links = null,
        public ?array $images = null,
        public ?string $screenshot = null,
        public ?array $attributes = null,
        public ?array $actions = null,
        public ?string $warning = null,
        public ?array $changeTracking = null,
    ) {
    }

    /**
     * Create from API response array.
     *
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            markdown: $data['markdown'] ?? null,
            html: $data['html'] ?? null,
            rawHtml: $data['rawHtml'] ?? null,
            json: $data['json'] ?? null,
            summary: $data['summary'] ?? null,
            metadata: isset($data['metadata']) ? DocumentMetadata::fromArray($data['metadata']) : null,
            links: $data['links'] ?? null,
            images: $data['images'] ?? null,
            screenshot: $data['screenshot'] ?? null,
            attributes: $data['attributes'] ?? null,
            actions: $data['actions'] ?? null,
            warning: $data['warning'] ?? null,
            changeTracking: $data['changeTracking'] ?? null,
        );
    }
}
