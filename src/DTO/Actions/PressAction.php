<?php

declare(strict_types=1);

namespace HelgeSverre\Firecrawl\DTO\Actions;

/**
 * Press a keyboard key.
 */
final readonly class PressAction implements Action
{
    public function __construct(
        public string $key,
    ) {
    }

    public function toArray(): array
    {
        return [
            'type' => 'press',
            'key' => $this->key,
        ];
    }
}
