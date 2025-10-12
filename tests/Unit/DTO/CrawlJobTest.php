<?php

declare(strict_types=1);

use HelgeSverre\Firecrawl\DTO\CrawlJob;
use HelgeSverre\Firecrawl\DTO\Document;
use HelgeSverre\Firecrawl\Enums\JobStatus;

describe('CrawlJob construction', function () {
    test('constructor creates crawl job with all fields', function () {
        $document1 = new Document(markdown: '# Page 1');
        $document2 = new Document(markdown: '# Page 2');

        $job = new CrawlJob(
            status: JobStatus::Completed,
            total: 10,
            completed: 10,
            data: [$document1, $document2],
            creditsUsed: 10,
            expiresAt: '2025-12-31T23:59:59Z',
            next: null,
        );

        expect($job->status)->toBe(JobStatus::Completed)
            ->and($job->total)->toBe(10)
            ->and($job->completed)->toBe(10)
            ->and($job->data)->toHaveCount(2)
            ->and($job->data[0])->toBeInstanceOf(Document::class)
            ->and($job->creditsUsed)->toBe(10)
            ->and($job->expiresAt)->toBe('2025-12-31T23:59:59Z')
            ->and($job->next)->toBeNull();
    });

    test('constructor creates crawl job with minimal fields', function () {
        $job = new CrawlJob(
            status: JobStatus::Scraping,
            total: 100,
            completed: 25,
            data: [],
        );

        expect($job->status)->toBe(JobStatus::Scraping)
            ->and($job->total)->toBe(100)
            ->and($job->completed)->toBe(25)
            ->and($job->data)->toBeEmpty()
            ->and($job->creditsUsed)->toBeNull()
            ->and($job->expiresAt)->toBeNull()
            ->and($job->next)->toBeNull();
    });
});

describe('CrawlJob fromArray factory', function () {
    test('creates crawl job from API response', function () {
        $data = [
            'status' => 'completed',
            'total' => 5,
            'completed' => 5,
            'creditsUsed' => 5,
            'expiresAt' => '2025-12-31T23:59:59Z',
            'data' => [
                ['markdown' => '# Page 1', 'metadata' => ['title' => 'Page 1']],
                ['markdown' => '# Page 2', 'metadata' => ['title' => 'Page 2']],
            ],
            'next' => null,
        ];

        $job = CrawlJob::fromArray($data);

        expect($job->status)->toBe(JobStatus::Completed)
            ->and($job->total)->toBe(5)
            ->and($job->completed)->toBe(5)
            ->and($job->data)->toHaveCount(2)
            ->and($job->data[0])->toBeInstanceOf(Document::class)
            ->and($job->data[0]->markdown)->toBe('# Page 1')
            ->and($job->data[0]->metadata->title)->toBe('Page 1')
            ->and($job->creditsUsed)->toBe(5)
            ->and($job->expiresAt)->toBe('2025-12-31T23:59:59Z');
    });

    test('handles pagination next URL', function () {
        $data = [
            'status' => 'scraping',
            'total' => 100,
            'completed' => 50,
            'data' => [['markdown' => '# Page 1']],
            'next' => '/v2/crawl/abc-123?page=2',
        ];

        $job = CrawlJob::fromArray($data);

        expect($job->next)->toBe('/v2/crawl/abc-123?page=2');
    });

    test('handles empty data', function () {
        $data = [
            'status' => 'scraping',
            'total' => 10,
            'completed' => 0,
            'data' => [],
        ];

        $job = CrawlJob::fromArray($data);

        expect($job->data)->toBeEmpty();
    });

    test('handles all job statuses', function (string $statusValue, JobStatus $expectedStatus) {
        $data = [
            'status' => $statusValue,
            'total' => 10,
            'completed' => 5,
            'data' => [],
        ];

        $job = CrawlJob::fromArray($data);

        expect($job->status)->toBe($expectedStatus);
    })->with([
        ['scraping', JobStatus::Scraping],
        ['completed', JobStatus::Completed],
        ['failed', JobStatus::Failed],
        ['cancelled', JobStatus::Cancelled],
        ['processing', JobStatus::Processing],
    ]);

    test('handles missing optional fields', function () {
        $data = [
            'status' => 'scraping',
            'total' => 10,
            'completed' => 5,
            'data' => [],
        ];

        $job = CrawlJob::fromArray($data);

        expect($job->creditsUsed)->toBeNull()
            ->and($job->expiresAt)->toBeNull()
            ->and($job->next)->toBeNull();
    });
});

it('is readonly', function () {
    $job = new CrawlJob(
        status: JobStatus::Scraping,
        total: 10,
        completed: 5,
        data: [],
    );

    $job->total = 20;
})->throws(Error::class);
