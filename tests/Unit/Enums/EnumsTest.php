<?php

declare(strict_types=1);

use HelgeSverre\Firecrawl\Enums\Format;
use HelgeSverre\Firecrawl\Enums\JobStatus;
use HelgeSverre\Firecrawl\Enums\PdfFormat;
use HelgeSverre\Firecrawl\Enums\ProxyType;
use HelgeSverre\Firecrawl\Enums\ScrollDirection;
use HelgeSverre\Firecrawl\Enums\SitemapMode;
use HelgeSverre\Firecrawl\Enums\WebhookEvent;

describe('Format enum', function () {
    test('has all cases', function () {
        $cases = Format::cases();

        expect($cases)->toHaveCount(10)
            ->toContain(Format::Markdown)
            ->toContain(Format::Html)
            ->toContain(Format::RawHtml)
            ->toContain(Format::Links)
            ->toContain(Format::Images)
            ->toContain(Format::Screenshot)
            ->toContain(Format::Summary)
            ->toContain(Format::ChangeTracking)
            ->toContain(Format::Json)
            ->toContain(Format::Attributes);
    });

    test('has correct values', function (Format $format, string $expectedValue) {
        expect($format->value)->toBe($expectedValue);
    })->with([
        [Format::Markdown, 'markdown'],
        [Format::Html, 'html'],
        [Format::RawHtml, 'rawHtml'],
        [Format::Links, 'links'],
        [Format::Images, 'images'],
        [Format::Screenshot, 'screenshot'],
        [Format::Summary, 'summary'],
        [Format::ChangeTracking, 'changeTracking'],
        [Format::Json, 'json'],
        [Format::Attributes, 'attributes'],
    ]);

    test('from string works', function (string $value, Format $expected) {
        expect(Format::from($value))->toBe($expected);
    })->with([
        ['markdown', Format::Markdown],
        ['html', Format::Html],
        ['rawHtml', Format::RawHtml],
    ]);
});

describe('JobStatus enum', function () {
    test('has all cases', function () {
        $cases = JobStatus::cases();

        expect($cases)->toHaveCount(5)
            ->toContain(JobStatus::Scraping)
            ->toContain(JobStatus::Completed)
            ->toContain(JobStatus::Failed)
            ->toContain(JobStatus::Cancelled)
            ->toContain(JobStatus::Processing);
    });

    test('has correct values', function (JobStatus $status, string $expectedValue) {
        expect($status->value)->toBe($expectedValue);
    })->with([
        [JobStatus::Scraping, 'scraping'],
        [JobStatus::Completed, 'completed'],
        [JobStatus::Failed, 'failed'],
        [JobStatus::Cancelled, 'cancelled'],
        [JobStatus::Processing, 'processing'],
    ]);

    test('isTerminal returns true for terminal states', function (JobStatus $status) {
        expect($status->isTerminal())->toBeTrue();
    })->with([
        JobStatus::Completed,
        JobStatus::Failed,
        JobStatus::Cancelled,
    ]);

    test('isTerminal returns false for non-terminal states', function (JobStatus $status) {
        expect($status->isTerminal())->toBeFalse();
    })->with([
        JobStatus::Scraping,
        JobStatus::Processing,
    ]);

    test('from string works', function (string $value, JobStatus $expected) {
        expect(JobStatus::from($value))->toBe($expected);
    })->with([
        ['scraping', JobStatus::Scraping],
        ['completed', JobStatus::Completed],
        ['failed', JobStatus::Failed],
        ['cancelled', JobStatus::Cancelled],
        ['processing', JobStatus::Processing],
    ]);
});

describe('ProxyType enum', function () {
    test('has all cases', function () {
        $cases = ProxyType::cases();

        expect($cases)->toHaveCount(3)
            ->toContain(ProxyType::Basic)
            ->toContain(ProxyType::Stealth)
            ->toContain(ProxyType::Auto);
    });

    test('has correct values', function (ProxyType $type, string $expectedValue) {
        expect($type->value)->toBe($expectedValue);
    })->with([
        [ProxyType::Basic, 'basic'],
        [ProxyType::Stealth, 'stealth'],
        [ProxyType::Auto, 'auto'],
    ]);

    test('from string works', function (string $value, ProxyType $expected) {
        expect(ProxyType::from($value))->toBe($expected);
    })->with([
        ['basic', ProxyType::Basic],
        ['stealth', ProxyType::Stealth],
        ['auto', ProxyType::Auto],
    ]);
});

describe('Other enums', function () {
    test('PdfFormat enum has cases', function () {
        $cases = PdfFormat::cases();

        expect($cases)->toBeGreaterThanOrEqual(1);
    });

    test('ScrollDirection enum has cases', function () {
        $cases = ScrollDirection::cases();

        expect($cases)->toBeGreaterThanOrEqual(2);
    });

    test('SitemapMode enum has cases', function () {
        $cases = SitemapMode::cases();

        expect($cases)->toBeGreaterThanOrEqual(1);
    });

    test('WebhookEvent enum has cases', function () {
        $cases = WebhookEvent::cases();

        expect($cases)->toBeGreaterThanOrEqual(1);
    });
});

test('enum type safety throws ValueError for invalid format', function () {
    Format::from('invalid-format');
})->throws(ValueError::class);
