<?php

declare(strict_types=1);

namespace HelgeSverre\Firecrawl\DTO\Actions;

use HelgeSverre\Firecrawl\DTO\Viewport;

/**
 * Take a screenshot of the page.
 */
final readonly class ScreenshotAction implements Action
{
    public function __construct(
        public ?bool $fullPage = null,
        public ?int $quality = null,
        public ?Viewport $viewport = null,
    ) {
    }

    public function toArray(): array
    {
        $data = ['type' => 'screenshot'];

        if ($this->fullPage !== null) {
            $data['fullPage'] = $this->fullPage;
        }

        if ($this->quality !== null) {
            $data['quality'] = $this->quality;
        }

        if ($this->viewport !== null) {
            $data['viewport'] = $this->viewport->toArray();
        }

        return $data;
    }
}
