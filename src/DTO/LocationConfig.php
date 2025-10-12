<?php

declare(strict_types=1);

namespace HelgeSverre\Firecrawl\DTO;

/**
 * Location configuration for geolocation-based scraping.
 */
final readonly class LocationConfig
{
    /**
     * @param  string|null  $country  ISO country code
     * @param  string[]|null  $languages  List of language codes
     */
    public function __construct(
        public ?string $country = null,
        public ?array $languages = null,
    ) {
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return array_filter([
            'country' => $this->country,
            'languages' => $this->languages,
        ], fn ($value) => $value !== null);
    }
}
