<?php

declare(strict_types=1);

namespace HelgeSverre\Firecrawl\DTO;

use HelgeSverre\Firecrawl\Enums\WebhookEvent;

/**
 * Webhook configuration for job notifications.
 */
final readonly class WebhookConfig
{
    /**
     * @param  string  $url  Webhook endpoint URL
     * @param  array<string, string>|null  $headers  Custom headers for webhook requests
     * @param  array<string, string>|null  $metadata  Metadata to include in webhook payload
     * @param  WebhookEvent[]|null  $events  Events to trigger webhook (null = all events)
     */
    public function __construct(
        public string $url,
        public ?array $headers = null,
        public ?array $metadata = null,
        public ?array $events = null,
    ) {
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = ['url' => $this->url];

        if ($this->headers !== null) {
            $data['headers'] = $this->headers;
        }

        if ($this->metadata !== null) {
            $data['metadata'] = $this->metadata;
        }

        if ($this->events !== null) {
            $data['events'] = array_map(fn (WebhookEvent $e) => $e->value, $this->events);
        }

        return $data;
    }
}
