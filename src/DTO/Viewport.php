<?php

declare(strict_types=1);

namespace HelgeSverre\Firecrawl\DTO;

/**
 * Browser viewport configuration.
 */
final readonly class Viewport
{
    public function __construct(
        public int $width,
        public int $height,
    ) {
    }

    /**
     * @return array{width: int, height: int}
     */
    public function toArray(): array
    {
        return [
            'width' => $this->width,
            'height' => $this->height,
        ];
    }
}
