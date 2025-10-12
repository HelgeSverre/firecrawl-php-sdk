<?php

declare(strict_types=1);

use HelgeSverre\Firecrawl\DTO\PaginationConfig;

describe('PaginationConfig', function () {
    test('constructor creates config with all fields', function () {
        $config = new PaginationConfig(
            autoPaginate: true,
            maxPages: 10,
            maxResults: 100,
            maxWaitTime: 300,
        );

        expect($config->autoPaginate)->toBeTrue()
            ->and($config->maxPages)->toBe(10)
            ->and($config->maxResults)->toBe(100)
            ->and($config->maxWaitTime)->toBe(300);
    });

    test('constructor uses default auto paginate', function () {
        $config = new PaginationConfig();

        expect($config->autoPaginate)->toBeTrue()
            ->and($config->maxPages)->toBeNull()
            ->and($config->maxResults)->toBeNull()
            ->and($config->maxWaitTime)->toBeNull();
    });

    test('constructor can disable auto paginate', function () {
        $config = new PaginationConfig(autoPaginate: false);

        expect($config->autoPaginate)->toBeFalse();
    });

    test('constructor allows null limits', function () {
        $config = new PaginationConfig(
            autoPaginate: true,
            maxPages: null,
            maxResults: null,
            maxWaitTime: null,
        );

        expect($config->autoPaginate)->toBeTrue()
            ->and($config->maxPages)->toBeNull()
            ->and($config->maxResults)->toBeNull()
            ->and($config->maxWaitTime)->toBeNull();
    });

    test('max pages limits pagination', function () {
        $config = new PaginationConfig(autoPaginate: true, maxPages: 5);

        expect($config->maxPages)->toBe(5);
    });

    test('max results limits total results', function () {
        $config = new PaginationConfig(autoPaginate: true, maxResults: 50);

        expect($config->maxResults)->toBe(50);
    });

    test('max wait time limits wait duration', function () {
        $config = new PaginationConfig(autoPaginate: true, maxWaitTime: 120);

        expect($config->maxWaitTime)->toBe(120);
    });

    it('is readonly', function () {
        $config = new PaginationConfig(autoPaginate: true);

        $config->autoPaginate = false;
    })->throws(Error::class);

    test('all limits can be set together', function () {
        $config = new PaginationConfig(
            autoPaginate: true,
            maxPages: 3,
            maxResults: 25,
            maxWaitTime: 60,
        );

        expect($config->autoPaginate)->toBeTrue()
            ->and($config->maxPages)->toBe(3)
            ->and($config->maxResults)->toBe(25)
            ->and($config->maxWaitTime)->toBe(60);
    });
});
