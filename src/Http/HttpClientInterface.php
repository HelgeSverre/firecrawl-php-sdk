<?php

declare(strict_types=1);

namespace HelgeSverre\Firecrawl\Http;

/**
 * Interface for HTTP client implementations.
 */
interface HttpClientInterface
{
    /**
     * Send a POST request.
     *
     * @param  array<string, mixed>  $body
     * @param  array<string, string>  $headers
     * @return array<string, mixed>
     */
    public function post(string $endpoint, array $body = [], array $headers = []): array;

    /**
     * Send a GET request.
     *
     * @param  array<string, string>  $headers
     * @return array<string, mixed>
     */
    public function get(string $endpoint, array $headers = []): array;

    /**
     * Send a DELETE request.
     *
     * @param  array<string, string>  $headers
     * @return array<string, mixed>
     */
    public function delete(string $endpoint, array $headers = []): array;

    /**
     * Get the API base URL.
     */
    public function getApiUrl(): string;

    /**
     * Get the API key.
     */
    public function getApiKey(): string;
}
