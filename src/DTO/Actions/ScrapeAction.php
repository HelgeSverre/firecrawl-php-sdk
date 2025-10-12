<?php

declare(strict_types=1);

namespace HelgeSverre\Firecrawl\DTO\Actions;

/**
 * Scrape the current page state.
 */
final readonly class ScrapeAction implements Action
{
    public function toArray(): array
    {
        return ['type' => 'scrape'];
    }
}
