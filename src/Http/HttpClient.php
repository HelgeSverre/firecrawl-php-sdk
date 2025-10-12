<?php

declare(strict_types=1);

namespace HelgeSverre\Firecrawl\Http;

use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;
use GuzzleHttp\Exception\RequestException;
use HelgeSverre\Firecrawl\Exceptions\ApiException;
use HelgeSverre\Firecrawl\Exceptions\FirecrawlException;

/**
 * HTTP client with retry logic and error handling.
 */
final class HttpClient implements HttpClientInterface
{
    private const VERSION = '1.0.0';

    private const DEFAULT_TIMEOUT = 60000;

    private const DEFAULT_MAX_RETRIES = 3;

    private const DEFAULT_BACKOFF_FACTOR = 0.5;

    private readonly Client $client;

    private readonly int $maxRetries;

    private readonly float $backoffFactor;

    public function __construct(
        private readonly string $apiKey,
        private readonly string $apiUrl,
        ?int $timeoutMs = null,
        ?int $maxRetries = null,
        ?float $backoffFactor = null,
    ) {
        $this->maxRetries = $maxRetries ?? self::DEFAULT_MAX_RETRIES;
        $this->backoffFactor = $backoffFactor ?? self::DEFAULT_BACKOFF_FACTOR;

        $timeoutMs ??= self::DEFAULT_TIMEOUT;

        $this->client = new Client([
            'base_uri' => rtrim($this->apiUrl, '/'),
            'timeout' => $timeoutMs / 1000,
            'headers' => [
                'Content-Type' => 'application/json',
                'Authorization' => 'Bearer '.$this->apiKey,
            ],
        ]);
    }

    public function getApiUrl(): string
    {
        return $this->apiUrl;
    }

    public function getApiKey(): string
    {
        return $this->apiKey;
    }

    public function post(string $endpoint, array $body = [], array $headers = []): array
    {
        // Add origin tracking
        $body['origin'] ??= 'php-sdk@'.self::VERSION;

        // Adjust timeout if specified in body
        $requestTimeout = null;
        if (isset($body['timeout']) && is_int($body['timeout'])) {
            $requestTimeout = ($body['timeout'] + 5000) / 1000;
        }

        return $this->request('POST', $endpoint, [
            'json' => $body,
            'headers' => $headers,
            'timeout' => $requestTimeout,
        ]);
    }

    public function get(string $endpoint, array $headers = []): array
    {
        return $this->request('GET', $endpoint, [
            'headers' => $headers,
        ]);
    }

    public function delete(string $endpoint, array $headers = []): array
    {
        return $this->request('DELETE', $endpoint, [
            'headers' => $headers,
        ]);
    }

    /**
     * @param  array<string, mixed>  $options
     * @return array<string, mixed>
     *
     * @throws FirecrawlException
     */
    private function request(string $method, string $endpoint, array $options = []): array
    {
        $lastError = null;

        for ($attempt = 0; $attempt < $this->maxRetries; $attempt++) {
            try {
                $response = $this->client->request($method, $endpoint, $options);
                $statusCode = $response->getStatusCode();

                // Retry on 502
                if ($statusCode === 502 && $attempt < $this->maxRetries - 1) {
                    $this->sleep($attempt);

                    continue;
                }

                $body = (string) $response->getBody();
                $data = json_decode($body, true);

                if (!is_array($data)) {
                    throw new FirecrawlException('Invalid JSON response from API');
                }

                // Check for API-level errors
                if (isset($data['success']) && $data['success'] === false) {
                    throw ApiException::fromResponse($data, $statusCode);
                }

                return $data;
            } catch (RequestException $e) {
                $lastError = $e;
                $statusCode = $e->getResponse()?->getStatusCode();

                // Retry on 502
                if ($statusCode === 502 && $attempt < $this->maxRetries - 1) {
                    $this->sleep($attempt);

                    continue;
                }

                // Extract error details from response
                if ($e->hasResponse()) {
                    $body = (string) $e->getResponse()->getBody();
                    $data = json_decode($body, true);

                    if (is_array($data)) {
                        throw ApiException::fromResponse($data, $statusCode ?? 0);
                    }
                }

                throw new FirecrawlException(
                    message: $e->getMessage(),
                    statusCode: $statusCode,
                    previous: $e,
                );
            } catch (GuzzleException $e) {
                throw new FirecrawlException(
                    message: 'HTTP request failed: '.$e->getMessage(),
                    previous: $e,
                );
            }
        }

        // Should not reach here, but just in case
        if ($lastError !== null) {
            throw new FirecrawlException(
                message: 'Max retries exceeded',
                previous: $lastError,
            );
        }

        throw new FirecrawlException('Unexpected HTTP client error');
    }

    /**
     * Sleep with exponential backoff.
     */
    private function sleep(int $attempt): void
    {
        $seconds = $this->backoffFactor * (2 ** $attempt);
        usleep((int) ($seconds * 1_000_000));
    }
}
