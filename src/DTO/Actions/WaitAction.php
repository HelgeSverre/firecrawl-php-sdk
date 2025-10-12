<?php

declare(strict_types=1);

namespace HelgeSverre\Firecrawl\DTO\Actions;

/**
 * Wait for a duration or element to appear.
 */
final readonly class WaitAction implements Action
{
    public function __construct(
        public ?int $milliseconds = null,
        public ?string $selector = null,
    ) {
    }

    public function toArray(): array
    {
        return array_filter([
            'type' => 'wait',
            'milliseconds' => $this->milliseconds,
            'selector' => $this->selector,
        ], fn ($value) => $value !== null && $value !== 'type');
    }
}
