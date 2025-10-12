<?php

declare(strict_types=1);

namespace HelgeSverre\Firecrawl\DTO;

/**
 * Options for batch scraping multiple URLs.
 */
final readonly class BatchScrapeOptions
{
    /**
     * @param  ScrapeOptions|null  $options  Options applied to all URLs
     * @param  string|WebhookConfig|null  $webhook  Webhook URL or configuration
     * @param  string|null  $appendToId  Append results to existing batch job
     * @param  bool|null  $ignoreInvalidURLs  Skip invalid URLs instead of failing
     * @param  int|null  $maxConcurrency  Maximum concurrent scrapes
     * @param  bool|null  $zeroDataRetention  Don't store data
     * @param  string|null  $idempotencyKey  Idempotency key for request deduplication
     * @param  string|null  $integration  Integration identifier
     */
    public function __construct(
        public ?ScrapeOptions $options = null,
        public string|WebhookConfig|null $webhook = null,
        public ?string $appendToId = null,
        public ?bool $ignoreInvalidURLs = null,
        public ?int $maxConcurrency = null,
        public ?bool $zeroDataRetention = null,
        public ?string $idempotencyKey = null,
        public ?string $integration = null,
    ) {
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];

        if ($this->options !== null) {
            $data['options'] = $this->options->toArray();
        }

        if ($this->webhook !== null) {
            $data['webhook'] = $this->webhook instanceof WebhookConfig
                ? $this->webhook->toArray()
                : $this->webhook;
        }

        if ($this->appendToId !== null) {
            $data['appendToId'] = $this->appendToId;
        }

        if ($this->ignoreInvalidURLs !== null) {
            $data['ignoreInvalidURLs'] = $this->ignoreInvalidURLs;
        }

        if ($this->maxConcurrency !== null) {
            $data['maxConcurrency'] = $this->maxConcurrency;
        }

        if ($this->zeroDataRetention !== null) {
            $data['zeroDataRetention'] = $this->zeroDataRetention;
        }

        if ($this->idempotencyKey !== null) {
            $data['idempotencyKey'] = $this->idempotencyKey;
        }

        if ($this->integration !== null) {
            $data['integration'] = $this->integration;
        }

        return $data;
    }
}
