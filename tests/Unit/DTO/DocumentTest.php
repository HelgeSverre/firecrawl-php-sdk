<?php

declare(strict_types=1);

use HelgeSverre\Firecrawl\DTO\Document;
use HelgeSverre\Firecrawl\DTO\DocumentMetadata;

describe('Document construction', function () {
    test('constructor creates document with all fields', function () {
        $metadata = new DocumentMetadata(
            title: 'Test Page',
            description: 'A test page',
            language: 'en',
            sourceURL: 'https://example.com',
        );

        $document = new Document(
            markdown: '# Test',
            html: '<h1>Test</h1>',
            rawHtml: '<!DOCTYPE html><html><body><h1>Test</h1></body></html>',
            json: ['title' => 'Test'],
            summary: 'Test summary',
            metadata: $metadata,
            links: ['https://example.com/link1'],
            images: ['https://example.com/image1.jpg'],
            screenshot: 'base64-screenshot-data',
            attributes: [['selector' => 'h1', 'attribute' => 'class', 'values' => ['title']]],
            actions: ['click' => ['selector' => 'button']],
            warning: 'Some warning',
            changeTracking: ['changed' => true],
        );

        expect($document->markdown)->toBe('# Test')
            ->and($document->html)->toBe('<h1>Test</h1>')
            ->and($document->rawHtml)->toBe('<!DOCTYPE html><html><body><h1>Test</h1></body></html>')
            ->and($document->json)->toBe(['title' => 'Test'])
            ->and($document->summary)->toBe('Test summary')
            ->and($document->metadata)->toBeInstanceOf(DocumentMetadata::class)
            ->and($document->metadata->title)->toBe('Test Page')
            ->and($document->links)->toHaveCount(1)
            ->and($document->images)->toHaveCount(1)
            ->and($document->screenshot)->toBe('base64-screenshot-data')
            ->and($document->attributes)->toHaveCount(1)
            ->and($document->actions)->toBeArray()
            ->and($document->warning)->toBe('Some warning')
            ->and($document->changeTracking)->toBeArray();
    });

    test('constructor creates document with minimal fields', function () {
        $document = new Document(markdown: '# Minimal');

        expect($document->markdown)->toBe('# Minimal')
            ->and($document->html)->toBeNull()
            ->and($document->rawHtml)->toBeNull()
            ->and($document->json)->toBeNull()
            ->and($document->summary)->toBeNull()
            ->and($document->metadata)->toBeNull()
            ->and($document->links)->toBeNull()
            ->and($document->images)->toBeNull()
            ->and($document->screenshot)->toBeNull()
            ->and($document->attributes)->toBeNull()
            ->and($document->actions)->toBeNull()
            ->and($document->warning)->toBeNull()
            ->and($document->changeTracking)->toBeNull();
    });
});

describe('Document fromArray factory', function () {
    test('creates document from API response', function () {
        $data = [
            'markdown' => '# Test',
            'html' => '<h1>Test</h1>',
            'metadata' => [
                'title' => 'Test Page',
                'description' => 'Description',
            ],
            'links' => ['https://example.com/link1', 'https://example.com/link2'],
            'screenshot' => 'base64-data',
        ];

        $document = Document::fromArray($data);

        expect($document->markdown)->toBe('# Test')
            ->and($document->html)->toBe('<h1>Test</h1>')
            ->and($document->metadata)->toBeInstanceOf(DocumentMetadata::class)
            ->and($document->metadata->title)->toBe('Test Page')
            ->and($document->links)->toHaveCount(2)
            ->and($document->screenshot)->toBe('base64-data');
    });

    test('handles missing optional fields', function () {
        $data = ['markdown' => '# Only Markdown'];

        $document = Document::fromArray($data);

        expect($document->markdown)->toBe('# Only Markdown')
            ->and($document->html)->toBeNull()
            ->and($document->metadata)->toBeNull()
            ->and($document->links)->toBeNull();
    });

    test('handles nested metadata', function () {
        $data = [
            'markdown' => '# Test',
            'metadata' => [
                'title' => 'Nested Title',
                'description' => 'Nested Description',
                'language' => 'en',
                'sourceURL' => 'https://example.com',
                'statusCode' => 200,
            ],
        ];

        $document = Document::fromArray($data);

        expect($document->metadata)->toBeInstanceOf(DocumentMetadata::class)
            ->and($document->metadata->title)->toBe('Nested Title')
            ->and($document->metadata->language)->toBe('en')
            ->and($document->metadata->statusCode)->toBe(200);
    });
});

describe('Document properties', function () {
    test('json field can be any type', function (mixed $jsonData) {
        $document = new Document(json: $jsonData);

        expect($document->json)->toBe($jsonData);
    })->with([
        [['key' => 'value']],
        ['string value'],
        [42],
    ]);

    it('is readonly', function () {
        $document = new Document(markdown: '# Test');

        $document->markdown = '# Modified';
    })->throws(Error::class);
});
