<?php

declare(strict_types=1);

namespace HelgeSverre\Firecrawl\DTO\Actions;

use HelgeSverre\Firecrawl\Enums\ScrollDirection;

/**
 * Scroll the page or an element.
 */
final readonly class ScrollAction implements Action
{
    public function __construct(
        public ScrollDirection $direction,
        public ?string $selector = null,
    ) {
    }

    public function toArray(): array
    {
        return array_filter([
            'type' => 'scroll',
            'direction' => $this->direction->value,
            'selector' => $this->selector,
        ], fn ($value) => $value !== null && $value !== 'type' && $value !== 'direction');
    }
}
