<?php

declare(strict_types=1);

namespace HelgeSverre\Firecrawl\DTO\Actions;

use HelgeSverre\Firecrawl\Enums\PdfFormat;

/**
 * Generate a PDF of the page.
 */
final readonly class PdfAction implements Action
{
    public function __construct(
        public ?PdfFormat $format = null,
        public ?bool $landscape = null,
        public ?float $scale = null,
    ) {
    }

    public function toArray(): array
    {
        $data = ['type' => 'pdf'];

        if ($this->format !== null) {
            $data['format'] = $this->format->value;
        }

        if ($this->landscape !== null) {
            $data['landscape'] = $this->landscape;
        }

        if ($this->scale !== null) {
            $data['scale'] = $this->scale;
        }

        return $data;
    }
}
