<?php

declare(strict_types=1);

use HelgeSverre\Firecrawl\Exceptions\ApiException;
use HelgeSverre\Firecrawl\Exceptions\FirecrawlException;
use HelgeSverre\Firecrawl\Exceptions\TimeoutException;
use HelgeSverre\Firecrawl\Exceptions\ValidationException;

describe('FirecrawlException', function () {
    it('extends Exception', function () {
        $exception = new FirecrawlException('Test error');

        expect($exception)->toBeInstanceOf(Exception::class)
            ->and($exception->getMessage())->toBe('Test error');
    });

    test('accepts all parameters', function () {
        $previous = new Exception('Previous error');

        $exception = new FirecrawlException(
            message: 'Test error',
            code: 100,
            statusCode: 404,
            errorCode: 'NOT_FOUND',
            details: ['url' => 'https://example.com'],
            previous: $previous,
        );

        expect($exception->getMessage())->toBe('Test error')
            ->and($exception->getCode())->toBe(100)
            ->and($exception->statusCode)->toBe(404)
            ->and($exception->errorCode)->toBe('NOT_FOUND')
            ->and($exception->details)->toBe(['url' => 'https://example.com'])
            ->and($exception->getPrevious())->toBe($previous);
    });

    test('fromResponse with error field', function () {
        $response = [
            'error' => 'Invalid request',
            'code' => 'VALIDATION_ERROR',
            'details' => ['field' => 'url'],
        ];

        $exception = FirecrawlException::fromResponse($response, 400);

        expect($exception->getMessage())->toBe('Invalid request')
            ->and($exception->statusCode)->toBe(400)
            ->and($exception->errorCode)->toBe('VALIDATION_ERROR')
            ->and($exception->details)->toBe(['field' => 'url']);
    });

    test('fromResponse with message field', function () {
        $response = [
            'message' => 'Server error occurred',
            'code' => 'SERVER_ERROR',
        ];

        $exception = FirecrawlException::fromResponse($response, 500);

        expect($exception->getMessage())->toBe('Server error occurred')
            ->and($exception->statusCode)->toBe(500)
            ->and($exception->errorCode)->toBe('SERVER_ERROR');
    });

    test('fromResponse with no error message', function () {
        $response = ['some' => 'data'];

        $exception = FirecrawlException::fromResponse($response, 500);

        expect($exception->getMessage())->toBe('Unknown API error')
            ->and($exception->statusCode)->toBe(500);
    });

    test('fromResponse handles null optional fields', function () {
        $response = ['error' => 'Test error'];

        $exception = FirecrawlException::fromResponse($response, 400);

        expect($exception->getMessage())->toBe('Test error')
            ->and($exception->errorCode)->toBeNull()
            ->and($exception->details)->toBeNull();
    });

    test('details can be mixed type', function (mixed $details) {
        $exception = new FirecrawlException(message: 'Error', details: $details);

        expect($exception->details)->toBe($details);
    })->with([
        [['field' => 'url', 'value' => 'invalid']],
        ['Simple error details'],
        [(object) ['key' => 'value']],
    ]);
});

describe('ApiException', function () {
    it('extends FirecrawlException', function () {
        $exception = new ApiException('API error');

        expect($exception)->toBeInstanceOf(FirecrawlException::class)
            ->and($exception)->toBeInstanceOf(Exception::class);
    });

    test('inherits FirecrawlException properties', function () {
        $exception = new ApiException(
            message: 'API error',
            statusCode: 401,
            errorCode: 'UNAUTHORIZED',
        );

        expect($exception->getMessage())->toBe('API error')
            ->and($exception->statusCode)->toBe(401)
            ->and($exception->errorCode)->toBe('UNAUTHORIZED');
    });

    test('fromResponse uses parent method', function () {
        $response = [
            'error' => 'Invalid API key',
            'code' => 'AUTH_ERROR',
        ];

        // ApiException inherits fromResponse from FirecrawlException
        // So it returns a FirecrawlException, not ApiException
        $exception = FirecrawlException::fromResponse($response, 401);

        expect($exception)->toBeInstanceOf(FirecrawlException::class)
            ->and($exception->getMessage())->toBe('Invalid API key')
            ->and($exception->statusCode)->toBe(401)
            ->and($exception->errorCode)->toBe('AUTH_ERROR');
    });
});

describe('TimeoutException', function () {
    it('extends FirecrawlException', function () {
        $exception = new TimeoutException('Operation timed out');

        expect($exception)->toBeInstanceOf(FirecrawlException::class)
            ->and($exception)->toBeInstanceOf(Exception::class);
    });

    test('with message', function () {
        $exception = new TimeoutException('Crawl job abc-123 timed out after 300 seconds');

        expect($exception->getMessage())->toBe('Crawl job abc-123 timed out after 300 seconds');
    });
});

describe('ValidationException', function () {
    it('extends FirecrawlException', function () {
        $exception = new ValidationException('Validation failed');

        expect($exception)->toBeInstanceOf(FirecrawlException::class)
            ->and($exception)->toBeInstanceOf(Exception::class);
    });

    test('with message', function () {
        $exception = new ValidationException('API key is required');

        expect($exception->getMessage())->toBe('API key is required');
    });
});

describe('Exception hierarchy', function () {
    test('all exceptions inherit from FirecrawlException', function () {
        $firecrawl = new FirecrawlException('Base error');
        $api = new ApiException('API error');
        $timeout = new TimeoutException('Timeout error');
        $validation = new ValidationException('Validation error');

        expect($firecrawl)->toBeInstanceOf(FirecrawlException::class)
            ->and($api)->toBeInstanceOf(FirecrawlException::class)
            ->and($timeout)->toBeInstanceOf(FirecrawlException::class)
            ->and($validation)->toBeInstanceOf(FirecrawlException::class);
    });

    test('all exceptions inherit from base Exception', function () {
        $firecrawl = new FirecrawlException('Base error');
        $api = new ApiException('API error');
        $timeout = new TimeoutException('Timeout error');
        $validation = new ValidationException('Validation error');

        expect($firecrawl)->toBeInstanceOf(Exception::class)
            ->and($api)->toBeInstanceOf(Exception::class)
            ->and($timeout)->toBeInstanceOf(Exception::class)
            ->and($validation)->toBeInstanceOf(Exception::class);
    });

    test('but they are different types', function () {
        $timeout = new TimeoutException('Timeout');
        $validation = new ValidationException('Validation');
        $api = new ApiException('API');

        expect($timeout)->not->toBeInstanceOf(ApiException::class)
            ->and($validation)->not->toBeInstanceOf(TimeoutException::class)
            ->and($api)->not->toBeInstanceOf(ValidationException::class);
    });
});

test('exception can be caught as FirecrawlException', function () {
    try {
        throw new ApiException('API error');
    } catch (FirecrawlException $e) {
        expect($e->getMessage())->toBe('API error');
    }
});

test('exception can be caught specifically', function () {
    $caught = false;

    try {
        throw new ValidationException('Validation failed');
    } catch (ValidationException $e) {
        $caught = true;
        expect($e->getMessage())->toBe('Validation failed');
    }

    expect($caught)->toBeTrue();
});
