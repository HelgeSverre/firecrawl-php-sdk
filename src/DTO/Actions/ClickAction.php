<?php

declare(strict_types=1);

namespace HelgeSverre\Firecrawl\DTO\Actions;

/**
 * Click on an element matching a selector.
 */
final readonly class ClickAction implements Action
{
    public function __construct(
        public string $selector,
    ) {
    }

    public function toArray(): array
    {
        return [
            'type' => 'click',
            'selector' => $this->selector,
        ];
    }
}
