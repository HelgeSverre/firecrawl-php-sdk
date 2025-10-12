<?php

declare(strict_types=1);

namespace HelgeSverre\Firecrawl\DTO\Actions;

/**
 * Type text into the focused input.
 */
final readonly class WriteAction implements Action
{
    public function __construct(
        public string $text,
    ) {
    }

    public function toArray(): array
    {
        return [
            'type' => 'write',
            'text' => $this->text,
        ];
    }
}
