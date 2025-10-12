<?php

declare(strict_types=1);

namespace HelgeSverre\Firecrawl\DTO\Actions;

/**
 * Base interface for browser automation actions.
 */
interface Action
{
    /**
     * Convert action to array representation for API.
     *
     * @return array<string, mixed>
     */
    public function toArray(): array;
}
