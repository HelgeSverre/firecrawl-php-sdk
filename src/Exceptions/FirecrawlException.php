<?php

declare(strict_types=1);

namespace HelgeSverre\Firecrawl\Exceptions;

use Exception;
use Throwable;

/**
 * Base exception for all Firecrawl SDK errors.
 */
class FirecrawlException extends Exception
{
    public function __construct(
        string $message = '',
        int $code = 0,
        public readonly ?int $statusCode = null,
        public readonly ?string $errorCode = null,
        public readonly mixed $details = null,
        ?Throwable $previous = null,
    ) {
        parent::__construct($message, $code, $previous);
    }

    /**
     * Create exception from API error response.
     *
     * @param  array<string, mixed>  $response
     */
    public static function fromResponse(array $response, int $statusCode): self
    {
        /** @var string $message */
        $message = $response['error'] ?? $response['message'] ?? 'Unknown API error';
        $errorCode = $response['code'] ?? null;
        $details = $response['details'] ?? null;

        return new self(
            message: $message,
            statusCode: $statusCode,
            errorCode: $errorCode,
            details: $details,
        );
    }
}
