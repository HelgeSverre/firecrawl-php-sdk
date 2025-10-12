<?php

declare(strict_types=1);

namespace HelgeSverre\Firecrawl\DTO;

use HelgeSverre\Firecrawl\Enums\ProxyType;

/**
 * Metadata associated with a scraped document.
 */
final readonly class DocumentMetadata
{
    /**
     * @param  array<string, mixed>  $extra  Additional metadata fields
     */
    public function __construct(
        public ?string $title = null,
        public ?string $description = null,
        public ?string $url = null,
        public ?string $language = null,
        /** @var string|array<string>|null */
        public string|array|null $keywords = null,
        public ?string $robots = null,
        public ?string $ogTitle = null,
        public ?string $ogDescription = null,
        public ?string $ogUrl = null,
        public ?string $ogImage = null,
        public ?string $ogAudio = null,
        public ?string $ogDeterminer = null,
        public ?string $ogLocale = null,
        /** @var array<string>|null */
        public ?array $ogLocaleAlternate = null,
        public ?string $ogSiteName = null,
        public ?string $ogVideo = null,
        public ?string $favicon = null,
        public ?string $dcTermsCreated = null,
        public ?string $dcDateCreated = null,
        public ?string $dcDate = null,
        public ?string $dcTermsType = null,
        public ?string $dcType = null,
        public ?string $dcTermsAudience = null,
        public ?string $dcTermsSubject = null,
        public ?string $dcSubject = null,
        public ?string $dcDescription = null,
        public ?string $dcTermsKeywords = null,
        public ?string $modifiedTime = null,
        public ?string $publishedTime = null,
        public ?string $articleTag = null,
        public ?string $articleSection = null,
        public ?string $sourceURL = null,
        public ?int $statusCode = null,
        public ?string $scrapeId = null,
        public ?int $numPages = null,
        public ?string $contentType = null,
        public ?ProxyType $proxyUsed = null,
        public ?string $cacheState = null,
        public ?string $cachedAt = null,
        public ?int $creditsUsed = null,
        public ?string $error = null,
        public array $extra = [],
    ) {
    }

    /**
     * Create from API response array.
     *
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        $knownKeys = [
            'title', 'description', 'url', 'language', 'keywords', 'robots',
            'ogTitle', 'ogDescription', 'ogUrl', 'ogImage', 'ogAudio',
            'ogDeterminer', 'ogLocale', 'ogLocaleAlternate', 'ogSiteName', 'ogVideo',
            'favicon', 'dcTermsCreated', 'dcDateCreated', 'dcDate', 'dcTermsType',
            'dcType', 'dcTermsAudience', 'dcTermsSubject', 'dcSubject',
            'dcDescription', 'dcTermsKeywords', 'modifiedTime', 'publishedTime',
            'articleTag', 'articleSection', 'sourceURL', 'statusCode', 'scrapeId',
            'numPages', 'contentType', 'proxyUsed', 'cacheState', 'cachedAt',
            'creditsUsed', 'error',
        ];

        $extra = array_diff_key($data, array_flip($knownKeys));

        return new self(
            title: $data['title'] ?? null,
            description: $data['description'] ?? null,
            url: $data['url'] ?? null,
            language: $data['language'] ?? null,
            keywords: $data['keywords'] ?? null,
            robots: $data['robots'] ?? null,
            ogTitle: $data['ogTitle'] ?? null,
            ogDescription: $data['ogDescription'] ?? null,
            ogUrl: $data['ogUrl'] ?? null,
            ogImage: $data['ogImage'] ?? null,
            ogAudio: $data['ogAudio'] ?? null,
            ogDeterminer: $data['ogDeterminer'] ?? null,
            ogLocale: $data['ogLocale'] ?? null,
            ogLocaleAlternate: $data['ogLocaleAlternate'] ?? null,
            ogSiteName: $data['ogSiteName'] ?? null,
            ogVideo: $data['ogVideo'] ?? null,
            favicon: $data['favicon'] ?? null,
            dcTermsCreated: $data['dcTermsCreated'] ?? null,
            dcDateCreated: $data['dcDateCreated'] ?? null,
            dcDate: $data['dcDate'] ?? null,
            dcTermsType: $data['dcTermsType'] ?? null,
            dcType: $data['dcType'] ?? null,
            dcTermsAudience: $data['dcTermsAudience'] ?? null,
            dcTermsSubject: $data['dcTermsSubject'] ?? null,
            dcSubject: $data['dcSubject'] ?? null,
            dcDescription: $data['dcDescription'] ?? null,
            dcTermsKeywords: $data['dcTermsKeywords'] ?? null,
            modifiedTime: $data['modifiedTime'] ?? null,
            publishedTime: $data['publishedTime'] ?? null,
            articleTag: $data['articleTag'] ?? null,
            articleSection: $data['articleSection'] ?? null,
            sourceURL: $data['sourceURL'] ?? null,
            statusCode: $data['statusCode'] ?? null,
            scrapeId: $data['scrapeId'] ?? null,
            numPages: $data['numPages'] ?? null,
            contentType: $data['contentType'] ?? null,
            proxyUsed: isset($data['proxyUsed']) ? ProxyType::from($data['proxyUsed']) : null,
            cacheState: $data['cacheState'] ?? null,
            cachedAt: $data['cachedAt'] ?? null,
            creditsUsed: $data['creditsUsed'] ?? null,
            error: $data['error'] ?? null,
            extra: $extra,
        );
    }
}
