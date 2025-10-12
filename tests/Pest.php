<?php

declare(strict_types=1);

use HelgeSverre\Firecrawl\Http\HttpClientInterface;

/*
|--------------------------------------------------------------------------
| Load Environment Variables
|--------------------------------------------------------------------------
|
| Load environment variables from .env file for integration tests.
| This allows you to run tests with real API credentials.
|
*/
$dotenvPath = dirname(__DIR__);
if (file_exists($dotenvPath.'/.env')) {
    $dotenv = Dotenv\Dotenv::createImmutable($dotenvPath);
    $dotenv->load();
}

/*
|--------------------------------------------------------------------------
| Test Case
|--------------------------------------------------------------------------
|
| The closure you provide to your test functions is always bound to a specific PHPUnit test
| case class. By default, that class is "PHPUnit\Framework\TestCase". Of course, you may
| need to change it using the "uses()" function to bind a different classes or traits.
|
*/

uses()->beforeEach(function () {
    // Cleanup Mockery after each test
})->afterEach(function () {
    Mockery::close();
})->in('Unit');

/*
|--------------------------------------------------------------------------
| Expectations
|--------------------------------------------------------------------------
|
| When you're writing tests, you often need to check that values meet certain conditions. The
| "expect()" function gives you access to a set of "expectations" methods that you can use
| to assert different things. Of course, you may extend the Expectation API at any time.
|
*/

expect()->extend('toBeDocument', function () {
    return $this->toBeInstanceOf(HelgeSverre\Firecrawl\DTO\Document::class);
});

expect()->extend('toBeCrawlJob', function () {
    return $this->toBeInstanceOf(HelgeSverre\Firecrawl\DTO\CrawlJob::class);
});

expect()->extend('toBeBatchScrapeJob', function () {
    return $this->toBeInstanceOf(HelgeSverre\Firecrawl\DTO\BatchScrapeJob::class);
});

expect()->extend('toBeCrawlResponse', function () {
    return $this->toBeInstanceOf(HelgeSverre\Firecrawl\DTO\CrawlResponse::class);
});

expect()->extend('toBeBatchScrapeResponse', function () {
    return $this->toBeInstanceOf(HelgeSverre\Firecrawl\DTO\BatchScrapeResponse::class);
});

expect()->extend('toHaveKeys', function (array $keys) {
    foreach ($keys as $key) {
        expect($this->value)->toHaveKey($key);
    }

    return $this;
});

expect()->extend('toContainString', function (string $needle) {
    expect($this->value)->toContain($needle);

    return $this;
});

/*
|--------------------------------------------------------------------------
| Functions
|--------------------------------------------------------------------------
|
| While Pest is very powerful out-of-the-box, you may have some testing code specific to your
| project that you don't want to repeat in every file. Here you can also expose helpers as
| global functions to help you to reduce the number of lines of code in your test files.
|
*/

function createMockHttpClient(): HttpClientInterface
{
    return Mockery::mock(HttpClientInterface::class);
}

function injectHttpMock(object $client, HttpClientInterface $httpMock): void
{
    // For PHP 8.3+ with readonly properties, we need to use reflection
    // to bypass the readonly restriction during testing
    $reflection = new ReflectionClass($client);
    $property = $reflection->getProperty('http');

    // Use reflection to modify the readonly property
    // This works because we're in a test environment
    $property->setValue($client, $httpMock);
}
