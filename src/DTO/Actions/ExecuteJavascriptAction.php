<?php

declare(strict_types=1);

namespace HelgeSverre\Firecrawl\DTO\Actions;

/**
 * Execute JavaScript code in the page context.
 */
final readonly class ExecuteJavascriptAction implements Action
{
    public function __construct(
        public string $script,
    ) {
    }

    public function toArray(): array
    {
        return [
            'type' => 'executeJavascript',
            'script' => $this->script,
        ];
    }
}
